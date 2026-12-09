@extends('layouts.guest')

@section('title', 'Kebijakan Privasi')

@section('content')
    <div class="space-y-5 text-sm leading-6 text-slate-600">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Kebijakan Privasi</h1>
            <p class="mt-1 text-xs text-slate-400">Terakhir diperbarui: {{ date('d/m/Y') }}</p>
        </div>

        <p>
            {{ config('app.name') }} membantu klien melihat jadwal, tugas, kegiatan, pengumuman, dan pengingat harian.
            Halaman ini menjelaskan data yang digunakan aplikasi.
        </p>

        <section>
            <h2 class="font-extrabold text-slate-800">Data yang disimpan</h2>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                <li>Nama, username/NIS, email opsional, dan kelas.</li>
                <li>Tugas, kegiatan, pengumuman, jadwal, serta routine milik akun.</li>
                <li>Langganan notifikasi browser jika Anda mengaktifkan Web Push.</li>
            </ul>
        </section>

        <section>
            <h2 class="font-extrabold text-slate-800">Tujuan penggunaan</h2>
            <p class="mt-2">
                Data dipakai untuk menampilkan jadwal dan tugas, mengirim pengingat, serta mengelola akun.
                Data tidak dijual atau dibagikan untuk iklan.
            </p>
        </section>

        <section>
            <h2 class="font-extrabold text-slate-800">Akses dan keamanan</h2>
            <p class="mt-2">
                Akun dibuat oleh admin, bukan melalui pendaftaran terbuka. Admin dapat melihat data untuk mengelola
                aplikasi. Klien hanya dapat melihat data miliknya dan kelasnya. Akun demo berisi data fiktif dan
                terpisah dari data klien utama.
            </p>
        </section>

        <section>
            <h2 class="font-extrabold text-slate-800">Penyimpanan dan penghapusan</h2>
            <p class="mt-2">
                Data disimpan selama akun aktif. Admin dapat menonaktifkan atau menghapus akun jika layanan tidak
                lagi digunakan. Notifikasi dapat dimatikan kapan saja dari pengaturan browser.
            </p>
        </section>

        <section>
            <h2 class="font-extrabold text-slate-800">Klien di bawah umur</h2>
            <p class="mt-2">
                Untuk klien yang masih di bawah umur, pembuatan akun dan penggunaan data dilakukan dengan
                persetujuan orang tua atau wali.
            </p>
        </section>

        <section>
            <h2 class="font-extrabold text-slate-800">Kontak</h2>
            <p class="mt-2">
                Pertanyaan tentang data dapat disampaikan ke
                <a href="mailto:{{ config('mail.from.address') }}" class="font-semibold text-sky-600 hover:text-sky-700">
                    {{ config('mail.from.address') }}
                </a>.
            </p>
        </section>

        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-700">
            Kembali ke halaman masuk
        </a>
    </div>
@endsection
