@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
    <x-page-header title="Pengumuman" description="Bagikan informasi penting. Pengumuman yang diterbitkan langsung dikirim ke notifikasi klien.">
        <x-slot:actions>
            <a href="{{ route('admin.announcements.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Buat pengumuman
            </a>
        </x-slot:actions>
    </x-page-header>

    @php
        $classOptions = $classes->mapWithKeys(fn ($class) => [$class->id => $class->label])->all()
    @endphp

    <form method="GET" action="{{ route('admin.announcements.index') }}"
          class="mb-4 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[14rem_auto]">
        <x-form.select name="class" :options="$classOptions" :value="$classId" placeholder="Semua kelas" aria-label="Filter kelas" />
        <div class="flex items-center gap-2">
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-extrabold text-white transition hover:bg-slate-900">
                <x-heroicon-o-funnel class="size-5" aria-hidden="true" />
                Filter
            </button>
            @if ($classId)
                <a href="{{ route('admin.announcements.index') }}"
                   class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>

    @if ($announcements->isEmpty())
        <x-empty-state icon="megaphone" title="Belum ada pengumuman"
                       message="Buat pengumuman untuk menyampaikan informasi penting kepada klien.">
            <a href="{{ route('admin.announcements.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-extrabold text-white hover:bg-sky-700">
                <x-heroicon-o-plus class="size-5" aria-hidden="true" />
                Buat pengumuman
            </a>
        </x-empty-state>
    @else
        <div class="space-y-3">
            @foreach ($announcements as $announcement)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-slate-900">{{ $announcement->title }}</h3>
                                @if ($announcement->published_at)
                                    <x-badge tone="emerald">Terbit</x-badge>
                                @else
                                    <x-badge tone="amber">Draft</x-badge>
                                @endif
                                <span class="text-xs font-bold text-slate-500">{{ $announcement->schoolClass?->label ?? 'Semua kelas' }}</span>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-600">{{ $announcement->body }}</p>
                            <p class="mt-3 text-xs text-slate-400">
                                @if ($announcement->published_at)
                                    Terbit {{ $announcement->published_at->translatedFormat('d M Y, H:i') }}
                                @else
                                    Belum diterbitkan
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center gap-2 border-t border-slate-100 pt-3">
                        <a href="{{ route('admin.announcements.edit', $announcement) }}"
                           class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-200">
                            <x-heroicon-o-pencil-square class="size-4" aria-hidden="true" /> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                              onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100">
                                <x-heroicon-o-trash class="size-4" aria-hidden="true" /> Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-4">{{ $announcements->links() }}</div>
    @endif
@endsection
