@props(['icon' => 'inbox', 'title', 'message' => null])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white/60 px-6 py-10 text-center">
    <span class="grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
        <x-dynamic-component :component="'heroicon-o-'.$icon" class="size-6" aria-hidden="true" />
    </span>
    <p class="mt-3 text-sm font-bold text-slate-700">{{ $title }}</p>
    @if ($message)
        <p class="mt-1 max-w-sm text-sm text-slate-500">{{ $message }}</p>
    @endif
    @isset($slot)
        <div class="mt-4">{{ $slot }}</div>
    @endisset
</div>
