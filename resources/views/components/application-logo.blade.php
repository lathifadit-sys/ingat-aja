@props(['compact' => false])

<div {{ $attributes->merge(['class' => 'flex items-center gap-2.5']) }}>
    <span class="grid size-10 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-500 text-white shadow-sm shadow-sky-200">
        <x-heroicon-o-bell-alert class="size-6" aria-hidden="true" />
    </span>
    @unless ($compact)
        <span class="text-lg font-extrabold tracking-tight text-slate-800">Ingat<span class="text-sky-600">Aja</span></span>
    @endunless
</div>
