@extends('siswa.layout')

@section('title', 'Katalog PO Siswa')
@section('wrapper', 'lg:ml-[260px] lg:mr-[380px]')

@push('styles')
    <style>
        /* Desktop: keranjang tampil sebagai panel tetap di kanan (bukan popup) */
        @media (min-width: 1024px) {
            #cartRoot { display: block !important; position: fixed; inset: 0 0 0 auto; width: 380px; z-index: 30; }
            #cartRoot .backdrop { display: none; }
            #cartRoot .sheet { position: static; transform: none !important; width: 100%; height: 100vh; max-height: none; border-radius: 0; border-left: 1px solid #e2e8f0; box-shadow: none; }
            #cartRoot [data-close-cart], #cartBar { display: none !important; }
        }
    </style>
@endpush

@section('topbar')
    <div class="flex items-center gap-3 px-4 lg:px-8 pb-3 lg:py-4">
        <div class="relative flex-1 min-w-0">
            <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.3-4.3M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input id="searchInput" type="search" placeholder="Cari menu PO (mis: nasi, kopi, snack)…" class="w-full pl-10 pr-4 py-3 rounded-xl bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/30 focus:border-[#700028]">
        </div>

        <a id="activeOrderChip" href="#" class="hidden shrink-0 items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 px-3 py-2.5 text-xs font-bold hover:bg-emerald-100 transition">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span class="hidden sm:inline">Pesanan aktif</span> <span id="activeOrderChipNo"></span>
        </a>
    </div>
@endsection

@section('content')
    <main class="px-4 lg:px-8 py-5 space-y-5 pb-28 lg:pb-10">
        <x-siswa.banner />
        <x-siswa.jadwal />
        <x-siswa.filters />

        <div id="menuGrid" class="grid grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-5">
            @foreach ($menus as $m)
                @php
                    $sisa = max(0, (int) $m->kuota_po - (int) $m->terjual_po);
                    $ikon = $m->kategori === 'minuman' ? '🥤' : ($m->kategori === 'snack' ? '🍟' : '🍛');
                @endphp
                <article data-menu-card data-kat="{{ $m->kategori }}" data-nama="{{ strtolower($m->nama_menu) }}"
                    class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                    <div class="relative aspect-[16/10] bg-slate-100 flex items-center justify-center overflow-hidden">
                        @if ($m->gambar_url)
                            <img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <span class="text-4xl">{{ $ikon }}</span>
                        @endif
                        <span class="absolute top-2.5 left-2.5 bg-[#700028] text-white text-[10px] font-bold px-2 py-0.5 rounded-lg uppercase">{{ $m->kategori }}</span>
                        <span id="badge-stok-{{ $m->id }}" class="absolute bottom-2 right-2 text-[10px] font-bold px-2 py-0.5 rounded-md text-white {{ $sisa < 1 ? 'bg-slate-500' : 'bg-[#B84A00]' }}">
                            {{ $sisa < 1 ? 'Habis' : 'Sisa ' . $sisa . ' Porsi' }}
                        </span>
                    </div>
                    <div class="p-3.5 sm:p-4 flex flex-col flex-1">
                        <h3 class="font-bold text-sm sm:text-base text-slate-900 leading-snug line-clamp-1">{{ $m->nama_menu }}</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Maks {{ $m->maks_per_order }} porsi / order</p>
                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                            <span class="font-extrabold text-sm sm:text-base text-[#700028]">Rp {{ number_format($m->harga, 0, ',', '.') }}</span>
                            <button type="button"
                                data-add="{{ $m->id }}"
                                data-nama="{{ $m->nama_menu }}"
                                data-harga="{{ $m->harga }}"
                                data-sisa="{{ $sisa }}"
                                data-stok-format="Porsi"
                                {{ $sisa < 1 ? 'disabled' : '' }}
                                aria-label="Tambah {{ $m->nama_menu }} ke keranjang"
                                class="cart-add-btn w-9 h-9 rounded-xl bg-[#700028] hover:bg-[#52001d] text-white font-bold flex items-center justify-center transition active:scale-95 disabled:bg-slate-200 disabled:text-slate-400">
                                +
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="emptyMenu" class="hidden text-center py-16">
            <div class="text-5xl mb-3">🍽️</div>
            <p class="font-bold text-slate-900">Menu tidak ditemukan</p>
            <p class="text-sm text-slate-500 mt-1">Coba kata kunci atau kategori lain.</p>
        </div>
    </main>

    <x-menu.cart-bar />
    <x-cart.drawer :student="$student" />
    <x-cart.scripts :menus="$menus" />
@endsection

@push('scripts')
    <script>
        // Sinkron pilihan jadwal antara kartu di halaman dan radio di keranjang
        const cards = [...document.querySelectorAll('.sesi-card')];
        const radios = [...document.querySelectorAll('input[name="jam_pengambilan"]')];
        function pickSesi(value) {
            cards.forEach(c => {
                const on = c.dataset.sesi === value, dot = c.querySelector('.sesi-dot');
                ['border-[#700028]', 'bg-pink-50'].forEach(k => c.classList.toggle(k, on));
                ['border-slate-200', 'bg-white'].forEach(k => c.classList.toggle(k, !on));
                ['border-[#700028]', 'bg-[#700028]', 'ring-2', 'ring-inset', 'ring-white'].forEach(k => dot.classList.toggle(k, on));
                dot.classList.toggle('border-slate-300', !on);
            });
            radios.forEach(r => r.checked = r.value === value);
        }
        cards.forEach(c => c.addEventListener('click', () => pickSesi(c.dataset.sesi)));
        radios.forEach(r => r.addEventListener('change', () => pickSesi(r.value)));
        pickSesi(cards[0].dataset.sesi);

        // Filter kategori & pencarian menu siswa
        let katAktif = 'semua', kataKunci = '';
        const menuCards = [...document.querySelectorAll('[data-menu-card]')];
        const menuCountEl = document.getElementById('menuCount');
        const emptyMenuEl = document.getElementById('emptyMenu');
        function filterSiswaMenu() {
            let tampil = 0;
            menuCards.forEach(c => {
                const ok = (katAktif === 'semua' || c.dataset.kat === katAktif) && c.dataset.nama.includes(kataKunci);
                c.classList.toggle('hidden', !ok);
                if (ok) tampil++;
            });
            if (menuCountEl) menuCountEl.textContent = tampil + ' menu tersedia';
            if (emptyMenuEl) emptyMenuEl.classList.toggle('hidden', tampil > 0);
        }
        document.getElementById('searchInput')?.addEventListener('input', e => {
            kataKunci = e.target.value.trim().toLowerCase();
            filterSiswaMenu();
        });
        document.querySelectorAll('[data-cat]').forEach(b => b.addEventListener('click', () => {
            katAktif = b.dataset.cat;
            document.querySelectorAll('[data-cat]').forEach(x => {
                const on = x === b;
                ['bg-[#700028]', 'text-white', 'border-[#700028]'].forEach(k => x.classList.toggle(k, on));
                ['bg-white', 'text-slate-700', 'border-slate-200'].forEach(k => x.classList.toggle(k, !on));
            });
            filterSiswaMenu();
        }));
        filterSiswaMenu();

        // Pesanan aktif (disimpan halaman status di localStorage)
        try {
            const o = JSON.parse(localStorage.getItem('wc_last_order') || 'null');
            if (o && o.day === new Date().toDateString()) {
                const chip = document.getElementById('activeOrderChip');
                chip.href = o.url; chip.classList.remove('hidden'); chip.classList.add('flex');
                document.getElementById('activeOrderChipNo').textContent = o.antrian;
            }
        } catch {}
    </script>
@endpush
