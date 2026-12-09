@extends('layouts.app')

@section('title', $schoolClass ? 'Edit Kelas' : 'Tambah Kelas')

@section('content')
    <x-page-header :title="$schoolClass ? 'Edit Kelas' : 'Tambah Kelas'"
                   description="Kelas dipakai untuk mengelompokkan klien dan menargetkan jadwal, tugas, serta kegiatan." />

    <form method="POST"
          action="{{ $schoolClass ? route('admin.classes.update', $schoolClass) : route('admin.classes.store') }}"
          class="max-w-2xl space-y-5">
        @csrf
        @if ($schoolClass)
            @method('PATCH')
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input name="name" label="Nama kelas" :value="$schoolClass?->name" required
                              placeholder="Contoh: 7A" hint="Contoh: 7A, 8B, atau X IPA 1." />
                <x-form.select name="level" label="Tingkat" :value="$schoolClass?->level" required
                               :options="collect(\App\Models\SchoolClass::LEVELS)->mapWithKeys(fn ($level) => [$level => $level])->all()"
                               placeholder="Pilih tingkat" />
                <x-form.input name="academic_year" label="Tahun ajaran" :value="$schoolClass?->academic_year"
                              placeholder="2025/2026" class="sm:col-span-2" />
            </div>
        </section>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.classes.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm hover:bg-sky-700">
                <x-heroicon-o-check class="size-5" aria-hidden="true" />
                {{ $schoolClass ? 'Simpan perubahan' : 'Simpan kelas' }}
            </button>
        </div>
    </form>
@endsection
