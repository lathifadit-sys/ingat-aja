@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    @php
        $unread = auth()->user()->unreadNotifications()->count()
    @endphp

    <x-page-header title="Notifikasi" description="Pengingat tugas, jadwal harian, dan pengumuman terbaru untukmu.">
        @if ($unread > 0)
            <x-slot:actions>
                <form method="POST" action="{{ route('student.notifications.read-all') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-extrabold text-slate-700 hover:bg-slate-50">
                        <x-heroicon-o-check-circle class="size-5" aria-hidden="true" />
                        Tandai semua dibaca
                    </button>
                </form>
            </x-slot:actions>
        @endif
    </x-page-header>

    @include('student.partials.push-banner')

    @if ($notifications->isEmpty())
        <x-empty-state icon="bell" title="Belum ada notifikasi"
                       message="Aktifkan notifikasi HP agar pengingat tugas dan jadwal harian sampai tepat waktu." />
    @else
        <div class="space-y-2.5">
            @foreach ($notifications as $notification)
                @php
                    $type = $notification->data['type'] ?? 'info';
                    $icon = match ($type) {
                        'announcement' => 'megaphone',
                        'task' => 'clipboard-document-check',
                        'activity' => 'sparkles',
                        'routine' => 'clock',
                        default => 'bell',
                    };
                    $tone = match ($type) {
                        'announcement' => 'bg-amber-50 text-amber-700',
                        'task' => 'bg-sky-50 text-sky-700',
                        'activity' => 'bg-emerald-50 text-emerald-700',
                        'routine' => 'bg-indigo-50 text-indigo-700',
                        default => 'bg-violet-50 text-violet-700',
                    };
                    $isUnread = $notification->read_at === null;
                    $url = $notification->data['url'] ?? null;
                @endphp

                <article @class([
                    'rounded-2xl border p-4 shadow-sm transition',
                    'border-sky-200 bg-sky-50/70' => $isUnread,
                    'border-slate-200 bg-white' => ! $isUnread,
                ])>
                    <div class="flex gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl {{ $tone }}">
                            <x-dynamic-component :component="'heroicon-o-'.$icon" class="size-5" aria-hidden="true" />
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-sm font-extrabold text-slate-900">{{ $notification->data['title'] ?? 'Notifikasi' }}</h3>
                                @if ($isUnread)
                                    <span class="rounded-full bg-sky-600 px-2 py-0.5 text-[10px] font-extrabold text-white">Baru</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-slate-600">{{ $notification->data['message'] ?? '' }}</p>
                            <p class="mt-1.5 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>

                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                @if ($isUnread)
                                    <form method="POST" action="{{ route('student.notifications.read', $notification) }}">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-sky-700">
                                            <x-heroicon-o-arrow-top-right-on-square class="size-4" aria-hidden="true" />
                                            Buka
                                        </button>
                                    </form>
                                @elseif ($url)
                                    <a href="{{ $url }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-200">
                                        <x-heroicon-o-arrow-top-right-on-square class="size-4" aria-hidden="true" />
                                        Buka
                                    </a>
                                @endif
                                @if (! $isUnread)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400">
                                        <x-heroicon-o-check class="size-3.5" aria-hidden="true" />
                                        Dibaca {{ $notification->read_at->diffForHumans() }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $notifications->links() }}</div>
    @endif
@endsection
