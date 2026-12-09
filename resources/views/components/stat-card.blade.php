@props(['icon', 'label', 'value', 'tone' => 'sky', 'hint' => null])

@php
    $tones = [
        'sky' => 'bg-sky-100 text-sky-700',
        'emerald' => 'bg-emerald-100 text-emerald-700',
        'amber' => 'bg-amber-100 text-amber-700',
        'violet' => 'bg-violet-100 text-violet-700',
        'rose' => 'bg-rose-100 text-rose-700',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</p>
            <p class="mt-1.5 text-2xl font-extrabold text-slate-900 sm:text-3xl">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-slate-400">{{ $hint }}</p>
            @endif
        </div>
        <span class="grid size-11 shrink-0 place-items-center rounded-2xl {{ $tones[$tone] ?? $tones['sky'] }}">
            <x-dynamic-component :component="'heroicon-o-'.$icon" class="size-6" aria-hidden="true" />
        </span>
    </div>
</div>
