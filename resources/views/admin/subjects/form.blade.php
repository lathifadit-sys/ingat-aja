@extends('layouts.app')

@section('title', $subject ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran')

@section('content')
    <x-page-header :title="$subject ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran'"
                   description="Warna penanda membantu klien mengenali jadwal dan tugas dengan cepat." />

    @php
        $colorLabels = [
            'sky' => 'Biru langit',
            'emerald' => 'Hijau',
            'amber' => 'Kuning',
            'violet' => 'Ungu',
            'rose' => 'Merah muda',
            'cyan' => 'Cyan',
        ];
        $colorOptions = collect($colors)->mapWithKeys(fn ($color) => [$color => $colorLabels[$color] ?? ucfirst($color)])->all();
    @endphp

    <form method="POST"
          action="{{ $subject ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}"
          class="max-w-2xl space-y-5">
        @csrf
        @if ($subject)
            @method('PATCH')
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input name="name" label="Nama mata pelajaran" :value="$subject?->name" required
                              placeholder="Contoh: Matematika" />
                <x-form.input name="code" label="Kode" :value="$subject?->code" required
                              placeholder="Contoh: MTK" hint="Kode singkat, unik untuk setiap mapel." />
                <x-form.select name="color" label="Warna penanda" :options="$colorOptions"
                               :value="$subject?->color ?? 'sky'" required class="sm:col-span-2" />
            </div>
        </section>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.subjects.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm hover:bg-sky-700">
                <x-heroicon-o-check class="size-5" aria-hidden="true" />
                {{ $subject ? 'Simpan perubahan' : 'Simpan mapel' }}
            </button>
        </div>
    </form>
@endsection
