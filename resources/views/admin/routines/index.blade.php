@extends('layouts.app')

@section('title', 'Jadwal Harian')

@section('content')
    <x-page-header title="Jadwal Harian"
                   description="Kelola rutinitas harian klien dan pengingat otomatisnya.">
        <x-slot:actions>
            <a href="{{ route('admin.routines.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah jadwal
            </a>
        </x-slot:actions>
    </x-page-header>

    @php
        $clientOptions = $clients->all();
    @endphp

    <form method="GET" action="{{ route('admin.routines.index') }}"
          class="mb-4 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-[1fr_18rem_auto]">
        <x-form.input name="q" :value="$search" placeholder="Cari nama kegiatan..." aria-label="Cari jadwal" />
        <x-form.select name="user" :options="$clientOptions" :value="$userId" placeholder="Semua klien" aria-label="Filter klien" />
        <div class="flex items-center gap-2">
            <button type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-extrabold text-white transition hover:bg-slate-900">
                <x-heroicon-o-funnel class="size-5" aria-hidden="true" />
                Filter
            </button>
            @if ($search !== '' || $userId)
                <a href="{{ route('admin.routines.index') }}"
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    @if ($routines->isEmpty())
        <x-empty-state icon="clock" title="Belum ada jadwal harian"
                       message="Tambahkan jadwal agar klien menerima pengingat kegiatan setiap hari.">
            <a href="{{ route('admin.routines.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah jadwal
            </a>
        </x-empty-state>
    @else
        <div class="space-y-3">
            @foreach ($routines as $routine)
                @php
                    $tone = match ($routine->category) {
                        'kesehatan' => 'emerald',
                        'akademik' => 'sky',
                        'sosial' => 'violet',
                        default => 'slate',
                    };
                @endphp
                <article class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:p-5">
                    <div class="flex w-24 shrink-0 flex-col items-center rounded-xl bg-sky-50 py-2 text-sky-700">
                        <span class="text-sm font-extrabold">{{ substr($routine->start_time, 0, 5) }}</span>
                        <span class="mt-0.5 text-[11px] font-bold text-sky-500">
                            {{ $routine->end_time ? substr($routine->end_time, 0, 5) : 'selesai' }}
                        </span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :tone="$tone">{{ $routine->category_label }}</x-badge>
                            <span class="text-xs font-bold text-slate-500">{{ $routine->user?->name ?? 'Klien terhapus' }}</span>
                            @if (! $routine->is_active)
                                <x-badge tone="rose">Nonaktif</x-badge>
                            @endif
                        </div>
                        <h3 class="mt-1.5 font-extrabold text-slate-900">{{ $routine->title }}</h3>
                        <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1">
                                <x-heroicon-o-bell class="size-4" aria-hidden="true" />
                                Pengingat {{ $routine->reminder_minutes_before }} menit sebelum
                            </span>
                            <span class="inline-flex items-center gap-1">
                                <x-heroicon-o-calendar-days class="size-4" aria-hidden="true" />
                                Setiap hari
                            </span>
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('admin.routines.toggle', $routine) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">
                                {{ $routine->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <a href="{{ route('admin.routines.edit', $routine) }}"
                           class="inline-flex items-center gap-1.5 rounded-xl bg-slate-100 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-200">
                            <x-heroicon-o-pencil-square class="size-4" aria-hidden="true" /> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.routines.destroy', $routine) }}"
                              onsubmit="return confirm('Hapus jadwal {{ $routine->title }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus jadwal {{ $routine->title }}"
                                    class="rounded-xl bg-rose-50 p-2 text-rose-700 hover:bg-rose-100">
                                <x-heroicon-o-trash class="size-4" aria-hidden="true" />
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $routines->links() }}</div>
    @endif
@endsection
