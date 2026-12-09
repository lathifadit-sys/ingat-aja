<?php

namespace App\Services;

use App\Models\DailyRoutine;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use ZipArchive;

class DocxRoutineImporter
{
    /**
     * @return array{processed: int, created: int, updated: int}
     */
    public function import(string $path, User $user): array
    {
        if (! is_file($path)) {
            throw new RuntimeException("File jadwal tidak ditemukan: {$path}");
        }

        $rows = $this->readRows($path);

        if ($rows === []) {
            throw new RuntimeException('Tabel jadwal tidak ditemukan di dalam file Word.');
        }

        $processed = 0;
        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($rows, $user, $path, &$processed, &$created, &$updated) {
            foreach ($rows as $index => $row) {
                [$start, $end, $title] = $row;

                $routine = DailyRoutine::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'start_time' => $start,
                        'title' => $title,
                    ],
                    [
                        'end_time' => $end,
                        'category' => $this->categoryFor($title),
                        'days_of_week' => null,
                        'reminder_minutes_before' => 10,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                        'source_file' => basename($path),
                    ]
                );

                $processed++;

                if ($routine->wasRecentlyCreated) {
                    $created++;
                } else {
                    $updated++;
                }
            }
        });

        return compact('processed', 'created', 'updated');
    }

    /**
     * @return array<int, array{0: string, 1: ?string, 2: string}>
     */
    private function readRows(string $path): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            throw new RuntimeException('File Word tidak dapat dibuka. Pastikan file tidak sedang dikunci aplikasi lain.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if ($xml === false) {
            throw new RuntimeException('Struktur file Word tidak valid.');
        }

        $document = new DOMDocument;
        $document->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS);

        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $rows = [];

        foreach ($xpath->query('//w:tbl/w:tr') as $row) {
            $cells = [];

            foreach ($xpath->query('./w:tc', $row) as $cell) {
                $text = '';

                foreach ($xpath->query('.//w:t', $cell) as $node) {
                    $text .= $node->textContent;
                }

                $cells[] = trim(preg_replace('/\s+/u', ' ', $text));
            }

            if (count($cells) < 2) {
                continue;
            }

            if (! preg_match('/(\d{1,2})[.:](\d{2})\s*[-\x{2013}\x{2014}]\s*(\d{1,2})[.:](\d{2})/u', $cells[0], $matches)) {
                continue;
            }

            $startHour = (int) $matches[1];
            $startMinute = (int) $matches[2];
            $endHour = (int) $matches[3];
            $endMinute = (int) $matches[4];

            if ($startHour > 23 || $startMinute > 59 || $endHour > 23 || $endMinute > 59) {
                continue;
            }

            $title = $cells[1];

            if ($title === '') {
                continue;
            }

            $rows[] = [
                sprintf('%02d:%02d', $startHour, $startMinute),
                sprintf('%02d:%02d', $endHour, $endMinute),
                $title,
            ];
        }

        return $rows;
    }

    private function categoryFor(string $title): string
    {
        $title = mb_strtolower($title);

        if (str_contains($title, 'ibadah') || str_contains($title, 'keluarga') || str_contains($title, 'membantu')) {
            return 'sosial';
        }

        if (
            str_contains($title, 'olahraga')
            || str_contains($title, 'peregangan')
            || str_contains($title, 'bersepeda')
            || str_contains($title, 'jalan cepat')
            || str_contains($title, 'bermain')
            || str_contains($title, 'mandi')
            || str_contains($title, 'makan')
            || str_contains($title, 'tidur')
            || str_contains($title, 'istirahat')
            || str_contains($title, 'bersantai')
            || str_contains($title, 'bangun')
        ) {
            return 'kesehatan';
        }

        if (str_contains($title, 'sekolah') || str_contains($title, 'belajar') || str_contains($title, 'pelajaran') || str_contains($title, 'tugas') || str_contains($title, 'pr')) {
            return 'akademik';
        }

        return 'lainnya';
    }
}
