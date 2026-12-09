@php
    $user = auth()->user()
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
        <button type="button" @click="sidebarOpen = true"
                class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 md:hidden" aria-label="Buka menu">
            <x-heroicon-o-bars-3 class="size-6" aria-hidden="true" />
        </button>

        <h1 class="min-w-0 truncate text-base font-extrabold text-slate-800 sm:text-lg">@yield('title', 'Dasbor')</h1>

        <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
            @if ($user->isStudent())
                <a href="{{ route('student.notifications.index') }}"
                   x-data="notificationBell({{ $user->unreadNotifications()->count() }})"
                   class="relative rounded-xl p-2.5 text-slate-600 hover:bg-slate-100"
                   aria-label="Notifikasi">
                    <x-heroicon-o-bell class="size-6" aria-hidden="true" />
                    <span x-show="count > 0" x-text="count > 99 ? '99+' : count"
                          x-cloak
                          class="absolute -right-0.5 -top-0.5 grid min-w-5 place-items-center rounded-full bg-rose-500 px-1 text-[10px] font-bold leading-5 text-white"></span>
                </a>
            @endif

            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" @click="open = !open"
                        class="flex items-center gap-2 rounded-xl p-1.5 pr-2 hover:bg-slate-100"
                        :aria-expanded="open" aria-haspopup="true" aria-label="Menu profil">
                    <span class="grid size-9 place-items-center rounded-full bg-sky-100 text-sm font-extrabold text-sky-700">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                    <span class="hidden max-w-36 truncate text-sm font-bold text-slate-700 sm:inline">{{ $user->name }}</span>
                    <x-heroicon-o-chevron-down class="hidden size-4 text-slate-400 sm:block" aria-hidden="true" />
                </button>

                <div x-show="open" x-cloak x-transition.origin.top.right
                     class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xl">
                    <div class="border-b border-slate-100 px-3 py-2">
                        <p class="truncate text-sm font-bold text-slate-800">{{ $user->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ $user->username ?? $user->email }}</p>
                        <p class="mt-1 inline-flex rounded-full bg-sky-50 px-2 py-0.5 text-[11px] font-bold text-sky-700">
                            {{ $user->isAdmin() ? 'Admin' : 'Klien' }}
                        </p>
                    </div>
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        <x-heroicon-o-user-circle class="size-5" aria-hidden="true" />
                        Profil saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                            <x-heroicon-o-arrow-right-start-on-rectangle class="size-5" aria-hidden="true" />
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
