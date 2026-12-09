@extends('layouts.app')

@section('title', $student ? 'Edit Klien' : 'Tambah Klien')

@section('content')
    <x-page-header :title="$student ? 'Edit Klien' : 'Tambah Klien'"
                   :description="$student ? 'Perbarui data akun '.$student->name.'.' : 'Buat akun klien baru. Klien masuk menggunakan username/NIS atau email.'" />

    @php
        $classOptions = $classes->mapWithKeys(fn ($class) => [$class->id => $class->label])->all()
    @endphp

    <form method="POST"
          action="{{ $student ? route('admin.students.update', $student) : route('admin.students.store') }}"
          class="max-w-3xl space-y-5">
        @csrf
        @if ($student)
            @method('PATCH')
        @endif

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="text-base font-extrabold text-slate-900">Identitas klien</h3>
            <p class="mt-1 text-sm text-slate-500">Username bisa menggunakan NIS agar mudah diingat klien.</p>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-form.input name="name" label="Nama lengkap" :value="$student?->name" required
                              autocomplete="off" placeholder="Contoh: Aisyah Putri" />
                <x-form.input name="username" label="Username / NIS" :value="$student?->username" required
                              autocomplete="off" placeholder="Contoh: siswa01" hint="Hanya huruf, angka, tanda hubung, dan garis bawah." />
                <x-form.input name="email" type="email" label="Email (opsional)" :value="$student?->email"
                              autocomplete="off" placeholder="klien@sekolah.sch.id" hint="Boleh dikosongkan. Bisa dipakai untuk masuk." />
                <x-form.select name="school_class_id" label="Kelas" :options="$classOptions" :value="$student?->school_class_id"
                               placeholder="Pilih kelas" required />
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="text-base font-extrabold text-slate-900">{{ $student ? 'Ganti password' : 'Password awal' }}</h3>
            <p class="mt-1 text-sm text-slate-500">
                {{ $student ? 'Kosongkan kedua kolom jika password tidak diubah.' : 'Minimal 8 karakter. Bagikan password ini kepada klien.' }}
            </p>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-form.input name="password" type="password" label="Password" :required="! $student"
                              autocomplete="new-password" />
                <x-form.input name="password_confirmation" type="password" label="Ulangi password"
                              :required="! $student" autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-form.checkbox name="is_active" label="Akun aktif"
                                 hint="Akun nonaktif tidak bisa masuk ke aplikasi."
                                 :checked="$student?->is_active ?? true" />
            </div>
        </section>

        <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.students.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-sky-600 px-5 py-2.5 text-sm font-extrabold text-white shadow-sm hover:bg-sky-700">
                <x-heroicon-o-check class="size-5" aria-hidden="true" />
                {{ $student ? 'Simpan perubahan' : 'Buat akun klien' }}
            </button>
        </div>
    </form>
@endsection
