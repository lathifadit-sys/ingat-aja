@extends('layouts.app')

@section('title', 'Kalender')

@section('content')
    @php
        $dotColors = [
            'sky' => 'bg-sky-500',
            'emerald' => 'bg-emerald-500',
            'amber' => 'bg-amber-500',
            'violet' => 'bg-violet-500',
            'rose' => 'bg-rose-500',
            'cyan' => 'bg-cyan-500',
        ];
        $typeTones = [
            'jadwal' => 'sky',
            'kegiatan' => 'emerald',
            'tugas' => 'amber',
            'pengumuman' => 'violet',
        ];
        $typeLabels = [
            'jadwal' => 'Jadwal',
            'kegiatan' => 'Kegiatan',
            'tugas' => 'Tugas',
            'pengumuman' => 'Pengumuman',
        ];
        $weekdays = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    @endphp

    <x-page-header :title="'Kalender '.$month->translatedFormat('F Y')"
                   description="Jadwal, tugas, kegiatan, dan pengumuman dalam satu tampilan.">
        <x-slot:actions>
            <div class="flex items-center gap-1 rounded-xl border border-slate-200 bg-white p-1 shadow-sm">
                <a href="{{ route('student.calendar', ['month' => $previousMonth->format('Y-m')]) }}"
                   aria-label="Bulan sebelumnya"
                   class="rounded-lg p-2 text-slate-600 hover:bg-slate-100">
                    <x-heroicon-o-chevron-left class="size-5" aria-hidden="true" />
                </a>
                <a href="{{ route('student.calendar') }}"
                   class="rounded-lg px-3 py-2 text-sm font-extrabold text-slate-700 hover:bg-slate-100">
                    Bulan ini
                </a>
                <a href="{{ route('student.calendar', ['month' => $nextMonth->format('Y-m')]) }}"
                   aria-label="Bulan berikutnya"
                   class="rounded-lg p-2 text-slate-600 hover:bg-slate-100">
                    <x-heroicon-o-chevron-right class="size-5" aria-hidden="true" />
                </a>
            </div>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs font-semibold text-slate-500">
        <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-sky-500" aria-hidden="true"></span> Jadwal</span>
        <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-emerald-500" aria-hidden="true"></span> Kegiatan</span>
        <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-amber-500" aria-hidden="true"></span> Tugas</span>
        <span class="inline-flex items-center gap-1.5"><span class="size-2.5 rounded-full bg-violet-500" aria-hidden="true"></span> Pengumuman</span>
    </div>

    <div x-data="{ selected: '{{ $defaultDay }}' }">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="grid grid-cols-7 border-b border-slate-100 bg-slate-50">
                @foreach ($weekdays as $weekday)
                    <div class="px-1 py-2 text-center text-[11px] font-extrabold uppercase tracking-wide text-slate-500 sm:text-xs">
                        {{ $weekday }}
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-7">
                @foreach ($days as $day)
                    @if (! $day['in_month'])
                        <div class="min-h-16 border-b border-r border-slate-100 bg-slate-50/60 p-1.5 last:border-r-0 sm:min-h-24 sm:p-2">
                            <span class="text-xs font-bold text-slate-300">{{ $day['day'] }}</span>
                        </div>
                    @else
                        @php
                            $eventCount = count($day['events']);
                            $dotColorsForDay = array_slice($day['events'], 0, 3);
                        @endphp
                        <button type="button" @click="selected = '{{ $day['date'] }}'"
                                :class="selected === '{{ $day['date'] }}' ? 'ring-2 ring-inset ring-sky-500 bg-sky-50/50' : ''"
                                @class([
                                    'relative min-h-16 border-b border-r border-slate-100 p-1.5 text-left transition hover:bg-sky-50/40 sm:min-h-24 sm:p-2',
                                    'bg-sky-50/40' => $day['is_today'],
                                ])
                                aria-label="Agenda {{ \Carbon\Carbon::parse($day['date'])->translatedFormat('l, d F Y') }}">
                            <span @class([
                                'text-xs font-extrabold',
                                'text-sky-700' => $day['is_today'],
                                'text-slate-700' => ! $day['is_today'],
                            ])>{{ $day['day'] }}</span>

                            <span class="mt-1 flex flex-wrap gap-0.5 sm:hidden">
                                @foreach ($dotColorsForDay as $event)
                                    <span class="size-1.5 rounded-full {{ $dotColors[$event['color']] ?? 'bg-slate-400' }}" aria-hidden="true"></span>
                                @endforeach
                            </span>

                            @if ($eventCount > 0)
                                <span class="mt-1 hidden flex-col gap-0.5 sm:flex">
                                    <span class="truncate text-[11px] font-semibold leading-tight text-slate-600">{{ $day['events'][0]['title'] }}</span>
                                    @if ($eventCount > 1)
                                        <span class="text-[10px] font-bold text-sky-600">+{{ $eventCount - 1 }} lainnya</span>
                                    @endif
                                </span>
                            @endif
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        @foreach ($days as $day)
            @continue(! $day['in_month'])
            <section x-show="selected === '{{ $day['date'] }}'" x-cloak
                     class="mt-4 rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-2 border-b border-slate-100 px-4 py-3 sm:px-5">
                    <h3 class="text-sm font-extrabold text-slate-900 sm:text-base">
                        {{ \Carbon\Carbon::parse($day['date'])->translatedFormat('l, d F Y') }}
                    </h3>
                    <span class="text-xs font-bold text-slate-400">{{ count($events[$day['date']] ?? []) }} agenda</span>
                </div>

                <div class="p-3 sm:p-4">
                    @forelse ($events[$day['date']] ?? [] as $event)
                        <div class="flex gap-3 rounded-xl border border-slate-100 p-3">
                            <span class="mt-1 size-2.5 shrink-0 rounded-full {{ $dotColors[$event['color']] ?? 'bg-slate-400' }}" aria-hidden="true"></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-badge :tone="$typeTones[$event['type']] ?? 'slate'">{{ $typeLabels[$event['type']] ?? 'Agenda' }}</x-badge>
                                    <span class="text-xs font-bold text-slate-500">{{ $event['time'] }}</span>
                                    @if ($event['done'])
                                        <x-badge tone="emerald">Selesai</x-badge>
                                    @endif
                                </div>
                                <p class="mt-1 font-bold text-slate-800">{{ $event['title'] }}</p>
                                @if ($event['subtitle'] !== '')
                                    <p class="text-xs text-slate-500">{{ $event['subtitle'] }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="rounded-xl border border-dashed border-slate-200 px-4 py-6 text-center text-sm text-slate-500">
                            Tidak ada agenda pada hari ini.
                        </p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
@endsection
