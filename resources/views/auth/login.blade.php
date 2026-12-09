@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="login" class="mb-1.5 block text-sm font-bold text-slate-700">Username / NIS atau Email</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-slate-400">
                    <x-heroicon-o-user-circle class="size-5" aria-hidden="true" />
                </span>
                <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                       autocomplete="username" placeholder="Masukkan username, NIS, atau email"
                       class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-11 pr-3 text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-200">
            </div>
            @error('login')
                <p class="mt-1.5 text-sm font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-bold text-slate-700">Password</label>
            <div class="relative" x-data="{ show: false }">
                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-slate-400">
                    <x-heroicon-o-lock-closed class="size-5" aria-hidden="true" />
                </span>
                <input id="password" name="password" :type="show ? 'text' : 'password'" required
                       autocomplete="current-password" placeholder="Masukkan password"
                       class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-11 pr-11 text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-200">
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-xl text-slate-400 hover:text-slate-600"
                        :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                    <x-heroicon-o-eye x-show="!show" class="size-5" aria-hidden="true" />
                    <x-heroicon-o-eye-slash x-show="show" x-cloak class="size-5" aria-hidden="true" />
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-sm font-semibold text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2.5 text-sm font-semibold text-slate-600">
            <input type="checkbox" name="remember" value="1"
                   class="size-4 rounded border-slate-300 text-sky-600 focus:ring-sky-300">
            Ingat saya di perangkat ini
        </label>

        <button type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-sky-600 px-4 py-3 text-sm font-extrabold text-white shadow-lg shadow-sky-200 transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2">
            <x-heroicon-o-arrow-right-start-on-rectangle class="size-5" aria-hidden="true" />
            Masuk
        </button>
    </form>

    @if (config('app.show_demo_account') && config('app.demo_password'))
        <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-500">
                <x-heroicon-o-information-circle class="size-4" aria-hidden="true" />
                Akun demo
            </p>
            <p class="mt-2 text-sm text-slate-600">Gunakan akun ini untuk mencoba aplikasi. Seluruh data di dalamnya fiktif.</p>
            <dl class="mt-3 rounded-xl bg-white px-3 py-2 text-sm text-slate-600">
                <div class="flex justify-between gap-3">
                    <dt class="font-semibold">Username</dt>
                    <dd class="font-mono text-xs">{{ config('app.demo_username') }}</dd>
                </div>
                <div class="mt-1 flex justify-between gap-3">
                    <dt class="font-semibold">Password</dt>
                    <dd class="font-mono text-xs">{{ config('app.demo_password') }}</dd>
                </div>
            </dl>
        </div>
    @endif
@endsection
