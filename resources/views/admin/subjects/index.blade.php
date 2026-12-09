@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
    <x-page-header title="Mata Pelajaran" description="Daftar mata pelajaran beserta warna penanda pada jadwal dan tugas.">
        <x-slot:actions>
            <a href="{{ route('admin.subjects.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah mapel
            </a>
        </x-slot:actions>
    </x-page-header>

    @if ($subjects->isEmpty())
        <x-empty-state icon="book-open" title="Belum ada mata pelajaran"
                       message="Tambahkan mata pelajaran agar jadwal dan tugas lebih mudah dikenali klien.">
            <a href="{{ route('admin.subjects.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah mapel
            </a>
        </x-empty-state>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-bold">Mata pelajaran</th>
                            <th scope="col" class="px-4 py-3 font-bold">Kode</th>
                            <th scope="col" class="px-4 py-3 font-bold">Dipakai</th>
                            <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($subjects as $subject)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <x-subject-dot :color="$subject->color" />
                                        <span class="font-bold text-slate-800">{{ $subject->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-lg bg-slate-100 px-2 py-1 text-xs font-extrabold text-slate-600">{{ $subject->code }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">
                                    {{ $subject->schedules_count }} jadwal, {{ $subject->tasks_count }} tugas
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.subjects.edit', $subject) }}" title="Edit mapel"
                                           class="rounded-lg p-2 text-slate-500 hover:bg-sky-50 hover:text-sky-700">
                                            <x-heroicon-o-pencil-square class="size-5" aria-hidden="true" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}"
                                              onsubmit="return confirm('Hapus mata pelajaran {{ $subject->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus mapel"
                                                    class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-700">
                                                <x-heroicon-o-trash class="size-5" aria-hidden="true" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $subjects->links() }}</div>
    @endif
@endsection
