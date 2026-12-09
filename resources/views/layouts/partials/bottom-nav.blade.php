@php
    $items = [
        ['label' => 'Beranda', 'icon' => 'home', 'pattern' => 'student.dashboard', 'route' => 'student.dashboard'],
        ['label' => 'Jadwal', 'icon' => 'calendar-days', 'pattern' => 'student.schedule*', 'route' => 'student.schedule'],
        ['label' => 'Harian', 'icon' => 'clock', 'pattern' => 'student.routines.*', 'route' => 'student.routines.index'],
        ['label' => 'Tugas', 'icon' => 'clipboard-document-check', 'pattern' => 'student.tasks.*', 'route' => 'student.tasks.index'],
        ['label' => 'Notifikasi', 'icon' => 'bell', 'pattern' => 'student.notifications.*', 'route' => 'student.notifications.index'],
    ];
@endphp

<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] backdrop-blur md:hidden"
     aria-label="Navigasi bawah">
    <div class="grid grid-cols-5">
        @foreach ($items as $item)
            @php
                $active = request()->routeIs($item['pattern'])
            @endphp
            <a href="{{ route($item['route']) }}"
               @class([
                   'flex flex-col items-center gap-1 px-2 py-2.5 text-[11px] font-bold transition',
                   'text-sky-700' => $active,
                   'text-slate-500' => ! $active,
               ])
               @if ($active) aria-current="page" @endif>
                <x-dynamic-component :component="'heroicon-'.($active ? 's' : 'o').'-'.$item['icon']" class="size-6" aria-hidden="true" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>
</nav>
