@props(['menus'])

@php
    $aktif = collect($menus)->where('is_active', true);

    $menuHabis = $aktif->filter(
        fn ($m): bool => max(0, (int) $m->kuota_po - (int) $m->terjual_po) <= 0
    )->values();

    $menuHampirHabis = $aktif->filter(function ($m): bool {
        $sisa = max(0, (int) $m->kuota_po - (int) $m->terjual_po);
        $batas = min(3, max(1, (int) floor((int) $m->kuota_po * 0.25)));

        return $sisa > 0 && $sisa <= $batas;
    })->values();
@endphp

@if ($menuHabis->isNotEmpty() || $menuHampirHabis->isNotEmpty())
    <div class="space-y-2.5" data-stock-alert-wrap>
        @if ($menuHabis->isNotEmpty())
            <div role="alert" class="rounded-2xl border border-red-200 bg-red-50/90 px-4 py-3 text-red-900 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-2.5 min-w-0">
                        <span class="mt-0.5 shrink-0 text-base">🚨</span>
                        <div class="min-w-0 text-xs">
                            <p class="font-extrabold text-red-800">
                                Notifikasi Stok: {{ $menuHabis->count() }} Menu Habis (Sold Out)
                            </p>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                @foreach ($menuHabis as $m)
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-white/90 border border-red-200 px-2 py-0.5 text-[11px] font-bold text-red-700">
                                        {{ $m->nama_menu }}
                                        <span class="text-red-500 font-semibold">(0/{{ $m->kuota_po }})</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="this.closest('[role=alert]').remove()" aria-label="Tutup notifikasi"
                        class="shrink-0 rounded-lg px-1.5 py-0.5 text-xs font-bold text-red-500 hover:bg-red-100 transition">✕</button>
                </div>
            </div>
        @endif

        @if ($menuHampirHabis->isNotEmpty())
            <div role="alert" class="rounded-2xl border border-amber-200 bg-amber-50/90 px-4 py-3 text-amber-900 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-2.5 min-w-0">
                        <span class="mt-0.5 shrink-0 text-base">⚠️</span>
                        <div class="min-w-0 text-xs">
                            <p class="font-extrabold text-amber-900">
                                Peringatan Kuota: {{ $menuHampirHabis->count() }} Menu Hampir Habis
                            </p>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                @foreach ($menuHampirHabis as $m)
                                    @php $sisa = max(0, (int) $m->kuota_po - (int) $m->terjual_po); @endphp
                                    <span class="inline-flex items-center gap-1 rounded-lg bg-white/90 border border-amber-200 px-2 py-0.5 text-[11px] font-bold text-amber-800">
                                        {{ $m->nama_menu }}
                                        <span class="text-amber-600 font-semibold">(sisa {{ $sisa }} porsi)</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="this.closest('[role=alert]').remove()" aria-label="Tutup notifikasi"
                        class="shrink-0 rounded-lg px-1.5 py-0.5 text-xs font-bold text-amber-600 hover:bg-amber-100 transition">✕</button>
                </div>
            </div>
        @endif
    </div>
@endif

