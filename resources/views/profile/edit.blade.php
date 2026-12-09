@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <x-page-header title="Profil Saya" description="Kelola informasi akun dan keamanan." />

    <div class="grid gap-5 md:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-2xl bg-sky-100 text-lg font-extrabold text-sky-700">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <h3 class="truncate text-lg font-extrabold text-slate-900">{{ $user->name }}</h3>
                    <p class="text-sm text-slate-500">
                        {{ $user->isAdmin() ? 'Admin sekolah' : 'Klien'.($user->schoolClass ? ' - '.$user->schoolClass->label : '') }}
                    </p>
                </div>
            </div>

            <dl class="mt-5 space-y-2 border-t border-slate-100 pt-5 text-sm">
                <div class="flex items-center justify-between gap-3">
                    <dt class="font-semibold text-slate-500">Username / NIS</dt>
                    <dd class="font-mono text-slate-800">{{ $user->username ?? '-' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="font-semibold text-slate-500">Peran</dt>
                    <dd class="text-slate-800">{{ $user->isAdmin() ? 'Admin' : 'Klien' }}</dd>
                </div>
                @if ($user->schoolClass)
                    <div class="flex items-center justify-between gap-3">
                        <dt class="font-semibold text-slate-500">Kelas</dt>
                        <dd class="text-slate-800">{{ $user->schoolClass->label }}</dd>
                    </div>
                @endif
            </dl>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4 border-t border-slate-100 pt-5">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-bold text-slate-700">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-slate-800 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-200">
                    @error('name')
                        <p class="mt-1.5 text-sm font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-slate-700">Email (opsional)</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-slate-800 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-200">
                    @error('email')
                        <p class="mt-1.5 text-sm font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-700">
                    <x-heroicon-o-check class="size-5" aria-hidden="true" />
                    Simpan profil
                </button>
            </form>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center gap-2">
                <x-heroicon-o-lock-closed class="size-5 text-slate-500" aria-hidden="true" />
                <h3 class="text-lg font-extrabold text-slate-900">Ganti Password</h3>
            </div>
            <p class="mt-1 text-sm text-slate-500">Gunakan minimal 8 karakter dan jangan bagikan password Anda.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('put')

                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-bold text-slate-700">Password saat ini</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-slate-800 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-200">
                    @error('current_password')
                        <p class="mt-1.5 text-sm font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700">Password baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-slate-800 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-200">
                    @error('password')
                        <p class="mt-1.5 text-sm font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-slate-700">Konfirmasi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-slate-800 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-200">
                </div>

                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-slate-900">
                    <x-heroicon-o-check class="size-5" aria-hidden="true" />
                    Perbarui password
                </button>
            </form>
        </section>
    </div>

    <p class="mt-6 text-center text-xs text-slate-400">
        <a href="{{ route('privacy') }}" class="font-semibold text-slate-500 transition hover:text-sky-600">Kebijakan privasi</a>
    </p>
@endsection
