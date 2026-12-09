@extends('layouts.app')

@section('title', 'Data Klien')

@section('content')
    <x-page-header title="Data Klien" description="Kelola akun klien, kelas, dan status aktifnya.">
        <x-slot:actions>
            <a href="{{ route('admin.students.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah klien
            </a>
        </x-slot:actions>
    </x-page-header>

    @php
        $classOptions = $classes->mapWithKeys(fn ($class) => [$class->id => $class->label])->all()
    @endphp

    <form method="GET" action="{{ route('admin.students.index') }}"
          class="mb-4 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-[1fr_14rem_auto]">
        <x-form.input name="search" :value="$search" placeholder="Cari nama atau username..." aria-label="Cari klien" />
        <x-form.select name="class" :options="$classOptions" :value="$classId" placeholder="Semua kelas" aria-label="Filter kelas" />
        <div class="flex items-center gap-2">
            <button type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-extrabold text-white transition hover:bg-slate-900">
                <x-heroicon-o-magnifying-glass class="size-5" aria-hidden="true" />
                Cari
            </button>
            @if ($search !== '' || $classId)
                <a href="{{ route('admin.students.index') }}"
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @if ($students->isEmpty())
        <x-empty-state icon="users" title="Belum ada klien"
                       message="Tambahkan akun klien agar mereka bisa masuk dan melihat jadwal serta tugas.">
            <a href="{{ route('admin.students.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Tambah klien
            </a>
        </x-empty-state>
    @else
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:block">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-bold">Klien</th>
                            <th scope="col" class="px-4 py-3 font-bold">Kelas</th>
                            <th scope="col" class="px-4 py-3 font-bold">Status</th>
                            <th scope="col" class="px-4 py-3 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($students as $student)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-sky-100 text-sm font-extrabold text-sky-700">
                                            {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate font-bold text-slate-800">{{ $student->name }}</p>
                                            <p class="truncate text-xs text-slate-500">{{ $student->username }}{{ $student->email ? ' - '.$student->email : '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $student->schoolClass?->label ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <x-badge :tone="$student->is_active ? 'emerald' : 'rose'">
                                        {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.students.edit', $student) }}" title="Edit klien"
                                           class="rounded-lg p-2 text-slate-500 hover:bg-sky-50 hover:text-sky-700">
                                            <x-heroicon-o-pencil-square class="size-5" aria-hidden="true" />
                                        </a>

                                        <form method="POST" action="{{ route('admin.students.toggle', $student) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="{{ $student->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                    class="rounded-lg p-2 text-slate-500 hover:bg-amber-50 hover:text-amber-700">
                                                <x-heroicon-o-power class="size-5" aria-hidden="true" />
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.students.password', $student) }}"
                                              onsubmit="return confirm('Reset password {{ $student->username }}? Password baru akan ditampilkan setelah reset.')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Reset password"
                                                    class="rounded-lg p-2 text-slate-500 hover:bg-violet-50 hover:text-violet-700">
                                                <x-heroicon-o-key class="size-5" aria-hidden="true" />
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.students.destroy', $student) }}"
                                              onsubmit="return confirm('Hapus akun {{ $student->name }}? Data tugas yang sudah dicatat ikut terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus klien"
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

        <div class="space-y-3 md:hidden">
            @foreach ($students as $student)
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full bg-sky-100 font-extrabold text-sky-700">
                            {{ strtoupper(mb_substr($student->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-extrabold text-slate-800">{{ $student->name }}</p>
                            <p class="text-xs text-slate-500">{{ $student->username }} - {{ $student->schoolClass?->label ?? 'Belum ada kelas' }}</p>
                        </div>
                        <x-badge :tone="$student->is_active ? 'emerald' : 'rose'">
                            {{ $student->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-badge>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-3">
                        <a href="{{ route('admin.students.edit', $student) }}"
                           class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700">
                            <x-heroicon-o-pencil-square class="size-4" aria-hidden="true" /> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.students.toggle', $student) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                <x-heroicon-o-power class="size-4" aria-hidden="true" />
                                {{ $student->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.students.password', $student) }}"
                              onsubmit="return confirm('Reset password {{ $student->username }}? Password baru akan ditampilkan setelah reset.')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-violet-50 px-3 py-1.5 text-xs font-bold text-violet-700">
                                <x-heroicon-o-key class="size-4" aria-hidden="true" /> Reset
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.students.destroy', $student) }}"
                              onsubmit="return confirm('Hapus akun {{ $student->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700">
                                <x-heroicon-o-trash class="size-4" aria-hidden="true" /> Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $students->links() }}</div>
    @endif
@endsection
