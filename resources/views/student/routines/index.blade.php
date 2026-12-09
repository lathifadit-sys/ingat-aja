@extends('layouts.app')

@section('title', 'Jadwal Harian')

@section('content')
    <x-page-header title="Jadwal Harian"
                   description="Rutinitas harianmu berlaku setiap hari. Pengingat dikirim 10 menit sebelum kegiatan.">
        <x-slot:actions>
            <a href="{{ route('student.schedule') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-50">
                <x-heroicon-o-calendar-days class="size-5" aria-hidden="true" />
                Jadwal pelajaran
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($routines->isEmpty())
        <x-empty-state icon="clock" title="Belum ada jadwal harian"
                       message="Admin belum menambahkan rutinitas harian untuk akunmu." />
    @else
        <div class="grid gap-3 sm:grid-cols-3">
            <x-stat-card icon="clock" label="Total kegiatan" :value="$routines->count()" tone="sky" />
            <x-stat-card icon="play-circle" label="Sedang berlangsung"
                         :value="$current ? substr($current->start_time, 0, 5) : '-'"
                         :hint="$current?->title ?? 'Tidak ada kegiatan'" tone="emerald" />
            <x-stat-card icon="forward" label="Berikutnya"
                         :value="$next ? substr($next->start_time, 0, 5) : '-'"
                         :hint="$next?->title ?? 'Selesai untuk hari ini'" tone="violet" />
        </div>

        <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Timeline hari ini</h3>
                    <p class="text-sm text-slate-500">{{ $now->translatedFormat('l, d F Y') }}</p>
                </div>
                <x-badge tone="sky">Sekarang {{ $now->format('H:i') }}</x-badge>
            </div>

            <ol class="mt-4 space-y-3">
                @foreach ($routines as $routine)
                    @php
                        $tone = match ($routine->category) {
                            'kesehatan' => 'emerald',
                            'akademik' => 'sky',
                            'sosial' => 'violet',
                            default => 'slate',
                        };
                        $isCurrent = $current?->id === $routine->id;
                        $isNext = $next?->id === $routine->id;
                    @endphp
                    <li @class([
                        'flex gap-3 rounded-2xl border p-3.5 transition sm:gap-4 sm:p-4',
                        'border-emerald-300 bg-emerald-50/60 ring-1 ring-emerald-200' => $isCurrent,
                        'border-sky-200 bg-sky-50/40' => ! $isCurrent && $isNext,
                        'border-slate-200 bg-white' => ! $isCurrent && ! $isNext,
                    ])>
                        <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-white/80 py-2 text-slate-700 shadow-sm">
                            <span class="text-sm font-extrabold">{{ substr($routine->start_time, 0, 5) }}</span>
                            <span class="mt-0.5 text-[11px] font-bold text-slate-400">
                                {{ $routine->end_time ? substr($routine->end_time, 0, 5) : 'selesai' }}
                            </span>
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge :tone="$tone">{{ $routine->category_label }}</x-badge>
                                @if ($isCurrent)
                                    <x-badge tone="emerald">Sedang berlangsung</x-badge>
                                @elseif ($isNext)
                                    <x-badge tone="sky">Berikutnya</x-badge>
                                @endif
                            </div>
                            <p class="mt-1.5 font-extrabold text-slate-900">{{ $routine->title }}</p>
                            <p class="mt-1 inline-flex items-center gap-1 text-xs text-slate-500">
                                <x-heroicon-o-bell class="size-4" aria-hidden="true" />
                                Pengingat {{ $routine->reminder_minutes_before }} menit sebelum kegiatan
                            </p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif
@endsection
