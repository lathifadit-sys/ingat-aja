@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
    <x-page-header title="Data Kelas" description="Atur kelas dan tingkat untuk mengelompokkan klien, jadwal, dan tugas.">
        <x-slot:actions>
            <a href="{{ route('admin.classes.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah kelas
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($classes->isEmpty())
        <x-empty-state icon="academic-cap" title="Belum ada kelas"
                       message="Buat kelas terlebih dahulu sebelum menambahkan klien dan jadwal.">
            <a href="{{ route('admin.classes.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah kelas
            </a>
        </x-empty-state>
    @else
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($classes as $schoolClass)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-lg font-extrabold text-slate-900">{{ $schoolClass->name }}</p>
                            <p class="text-xs font-bold uppercase tracking-wide text-sky-600">{{ $schoolClass->level }}</p>
                        </div>
                        <span class="grid size-11 place-items-center rounded-2xl bg-sky-50 text-sky-700">
                            <x-heroicon-o-academic-cap class="size-6" aria-hidden="true" />
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Tahun ajaran {{ $schoolClass->academic_year ?: 'belum diatur' }}
                    </p>

                    <dl class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-3 text-center">
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Klien</dt>
                            <dd class="text-base font-extrabold text-slate-800">{{ $schoolClass->students_count }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Jadwal</dt>
                            <dd class="text-base font-extrabold text-slate-800">{{ $schoolClass->schedules_count }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Tugas</dt>
                            <dd class="text-base font-extrabold text-slate-800">{{ $schoolClass->tasks_count }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex items-center gap-2">
                        <a href="{{ route('admin.classes.edit', $schoolClass) }}"
                           class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-slate-100 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-200">
                            <x-heroicon-o-pencil-square class="size-4" aria-hidden="true" />
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.classes.destroy', $schoolClass) }}"
                              onsubmit="return confirm('Hapus kelas {{ $schoolClass->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Hapus kelas {{ $schoolClass->name }}"
                                    class="rounded-xl bg-rose-50 p-2.5 text-rose-700 hover:bg-rose-100">
                                <x-heroicon-o-trash class="size-4" aria-hidden="true" />
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $classes->links() }}</div>
    @endif
@endsection
