@extends('layouts.app')

@section('title', $announcement ? 'Edit Pengumuman' : 'Buat Pengumuman')

@section('content')
    <x-page-header :title="$announcement ? 'Edit Pengumuman' : 'Buat Pengumuman'"
                   description="Saat diterbitkan, pengumuman akan masuk ke notifikasi klien sesuai kelas tujuan." />

    @php
        $classOptions = $classes->mapWithKeys(fn ($class) => [$class->id => $class->label])->all()
    @endphp

    <form method="POST"
          action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}"
          class="max-w-3xl space-y-5">
        @csrf
        @if ($announcement)
            @method('PATCH')
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="grid gap-4">
                <x-form.input name="title" label="Judul pengumuman" :value="$announcement?->title" required
                              placeholder="Contoh: Jadwal ujian tengah semester" />
                <x-form.select name="school_class_id" label="Kelas tujuan" :options="$classOptions"
                               :value="$announcement?->school_class_id" placeholder="Semua kelas" />
                <x-form.textarea name="body" label="Isi pengumuman" :value="$announcement?->body" rows="6" required
                                 placeholder="Tuliskan informasi lengkap yang perlu diketahui klien." />
                <x-form.checkbox name="publish_now" label="Terbitkan sekarang"
                                 hint="Notifikasi akan dikirim ke klien saat pengumuman diterbitkan."
                                 :checked="$announcement?->published_at !== null" />
            </div>
        </section>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.announcements.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm hover:bg-sky-700">
                <x-heroicon-o-check class="size-5" aria-hidden="true" />
                {{ $announcement ? 'Simpan perubahan' : 'Simpan pengumuman' }}
            </button>
        </div>
    </form>
@endsection
