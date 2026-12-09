@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition
         class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <x-heroicon-o-check-circle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
        <p class="flex-1">{{ session('success') }}</p>
        <button type="button" @click="show = false" class="rounded-lg p-1 hover:bg-emerald-100" aria-label="Tutup pesan">
            <x-heroicon-o-x-mark class="size-4" aria-hidden="true" />
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition
         class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <x-heroicon-o-exclamation-triangle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
        <p class="flex-1">{{ session('error') }}</p>
        <button type="button" @click="show = false" class="rounded-lg p-1 hover:bg-rose-100" aria-label="Tutup pesan">
            <x-heroicon-o-x-mark class="size-4" aria-hidden="true" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        <div class="flex items-start gap-3">
            <x-heroicon-o-exclamation-triangle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
            <div>
                <p class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
