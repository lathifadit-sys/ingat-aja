@props(['color' => 'sky'])

@php
    $colors = [
        'sky' => 'bg-sky-500',
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
        'violet' => 'bg-violet-500',
        'rose' => 'bg-rose-500',
        'cyan' => 'bg-cyan-500',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'size-2.5 shrink-0 rounded-full '.($colors[$color] ?? 'bg-slate-400')]) }} aria-hidden="true"></span>
