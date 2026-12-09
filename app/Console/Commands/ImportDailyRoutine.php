<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\DocxRoutineImporter;
use Illuminate\Console\Command;
use Throwable;

class ImportDailyRoutine extends Command
{
    protected $signature = 'ingataja:import-daily-routine {file? : Path file Word} {--user=anisa : Username pemilik jadwal}';

    protected $description = 'Impor jadwal kegiatan harian dari file Word ke akun klien';

    public function handle(DocxRoutineImporter $importer): int
    {
        $file = $this->argument('file') ?: storage_path('app/imports/jadwal-kegiatan-sehari.docx');
        $username = (string) $this->option('user');

        $user = User::where('username', $username)->first();

        if (! $user) {
            $this->error("Akun dengan username {$username} tidak ditemukan.");

            return self::FAILURE;
        }

        try {
            $result = $importer->import($file, $user);
        } catch (Throwable $exception) {
            report($exception);
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Import selesai untuk {$user->name}: {$result['processed']} baris diproses, {$result['created']} dibuat, {$result['updated']} diperbarui.");

        return self::SUCCESS;
    }
}
