<div x-data="pushBanner()" x-show="visible" x-cloak
     class="mb-5 flex flex-col gap-3 rounded-2xl border border-sky-200 bg-sky-50 p-4 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-start gap-3">
        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-sky-100 text-sky-700">
            <x-heroicon-o-device-phone-mobile class="size-5" aria-hidden="true" />
        </span>
        <div>
            <p class="text-sm font-extrabold text-slate-800">Aktifkan notifikasi di HP</p>
            <p class="mt-0.5 text-xs text-slate-600" x-text="message"></p>
        </div>
    </div>
    <div class="flex items-center gap-2 sm:pl-0">
        <button type="button" @click="enable()" :disabled="loading"
                class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-3.5 py-2 text-sm font-extrabold text-white transition hover:bg-sky-700 disabled:opacity-60">
            <x-heroicon-o-bell-alert class="size-5" aria-hidden="true" />
            <span x-text="loading ? 'Memproses...' : 'Aktifkan'"></span>
        </button>
        <button type="button" @click="dismiss()" aria-label="Tutup pengingat notifikasi"
                class="rounded-xl p-2 text-slate-500 hover:bg-sky-100">
            <x-heroicon-o-x-mark class="size-4" aria-hidden="true" />
        </button>
    </div>
</div>
