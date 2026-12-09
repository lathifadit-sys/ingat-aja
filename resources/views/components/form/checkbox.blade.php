@props([
    'name',
    'label',
    'checked' => false,
    'hint' => null,
])

<label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-white p-3.5 transition hover:border-sky-200">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))
           class="mt-0.5 size-5 shrink-0 rounded border-slate-300 text-sky-600 focus:ring-4 focus:ring-sky-100">
    <span>
        <span class="block text-sm font-bold text-slate-700">{{ $label }}</span>
        @if ($hint)
            <span class="mt-0.5 block text-xs text-slate-500">{{ $hint }}</span>
        @endif
    </span>
</label>
