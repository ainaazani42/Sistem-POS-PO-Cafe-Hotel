@props(['featured' => collect()])

@php
    $displayMenus = [
        [
            'id' => 1,
            'nama' => 'Roti Bakar',
            'harga' => 7000,
            'stok_text' => 'Sisa 8 Porsi',
            'sisa' => 8,
            'desc' => 'Nasi gurih rempah dibungkus daun pisang bakar dengan cumi balado segar dan kemangi',
            'img' => asset('images/menu-roti-bakar.jpg'),
            'rating' => null,
        ],
        [
            'id' => 2,
            'nama' => 'Baso Aci',
            'harga' => 15000,
            'stok_text' => 'Sisa 12 Pcs',
            'sisa' => 12,
            'desc' => 'Kulit berlapis renyah dengan isian krim almond lembut dan taburan kacang almond panggang',
            'img' => asset('images/menu-baso-aci.jpg'),
            'rating' => null,
        ],
        [
            'id' => 3,
            'nama' => 'Es Kopi',
            'harga' => 15000,
            'stok_text' => 'Sedia Dingin',
            'sisa' => 20,
            'desc' => 'Kopi arabika robusta pilihan diseduh espresso segar, susu murni, dan sirup gula aren organik...',
            'img' => asset('images/menu-es-kopi.jpg'),
            'rating' => null,
        ],
        [
            'id' => 4,
            'nama' => 'Dimsum',
            'harga' => 16000,
            'stok_text' => 'Sisa 5 Porsi',
            'sisa' => 5,
            'desc' => 'Dimsum daging ayam udang padat dengan saus mentai gurih pedas manis yang di-torch...',
            'img' => asset('images/menu-dimsum.jpg'),
            'rating' => '4.9',
        ],
    ];

    if (isset($featured) && $featured->isNotEmpty()) {
        foreach ($displayMenus as &$dm) {
            $dbMenu = $featured->first(fn($m) => strtolower($m->nama_menu) === strtolower($dm['nama']));
            if ($dbMenu) {
                $dm['id'] = $dbMenu->id;
                $dm['harga'] = $dbMenu->harga;
                $sisaCalc = max(0, $dbMenu->kuota_po - $dbMenu->terjual_po);
                $dm['sisa'] = $sisaCalc;
                if ($dm['nama'] === 'Baso Aci') {
                    $dm['stok_text'] = $sisaCalc < 1 ? 'Habis' : 'Sisa ' . $sisaCalc . ' Pcs';
                } elseif ($dm['nama'] === 'Es Kopi') {
                    $dm['stok_text'] = $sisaCalc < 1 ? 'Habis' : 'Sedia Dingin';
                } else {
                    $dm['stok_text'] = $sisaCalc < 1 ? 'Habis' : 'Sisa ' . $sisaCalc . ' Porsi';
                }
            }
        }
    }
@endphp

<!-- MENU UNGGULAN -->
<section id="menu" class="bg-[#F8F9FB] border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-pink-100 text-[#6B0020]">Produk Populer</span>
                    <span class="text-xs text-slate-500">Minggu Ini di Wikrama Cafe</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Menu Unggulan</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Dibuat langsung oleh siswa praktek perhotelan dengan bahan higienis terkurasi.</p>
            </div>
            <p class="text-xs text-slate-500 shrink-0 text-left md:text-right">Pemesanan PO ditutup saat kuota harian habis</p>
        </div>

        <!-- 4 Kartu Produk (Grid 4 Kolom) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($displayMenus as $m)
                <article class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group">
                    <!-- Foto Produk -->
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $m['img'] }}" alt="{{ $m['nama'] }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <!-- Badge Stok Pojok Kanan Bawah -->
                        <span id="badge-stok-{{ $m['id'] }}" class="absolute bottom-2.5 right-2.5 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-md shadow-xs {{ $m['sisa'] < 1 ? 'bg-slate-500' : 'bg-[#B84A00]' }}">
                            {{ $m['stok_text'] }}
                        </span>
                    </div>

                    <!-- Konten Kartu -->
                    <div class="p-4 flex flex-col flex-1">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <h3 class="font-bold text-base text-[#B84A00] tracking-tight">{{ $m['nama'] }}</h3>
                            @if ($m['rating'])
                                <div class="flex items-center gap-1 text-xs font-bold text-slate-700">
                                    <span class="text-amber-500">★</span>
                                    <span>{{ $m['rating'] }}</span>
                                </div>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed min-h-[34px]">{{ $m['desc'] }}</p>

                        <!-- Garis Pemisah -->
                        <div class="border-t border-slate-100 my-3"></div>

                        <!-- Baris Bawah: Harga & Tombol Keranjang -->
                        <div class="flex items-end justify-between mt-auto">
                            <div>
                                <p class="text-[10px] text-slate-400 font-medium">Harga Siswa/PO</p>
                                <p class="font-extrabold text-slate-900 text-base">Rp {{ number_format($m['harga'], 0, ',', '.') }}</p>
                            </div>
                            <button type="button"
                                    data-add="{{ $m['id'] }}"
                                    data-nama="{{ $m['nama'] }}"
                                    data-harga="{{ $m['harga'] }}"
                                    data-sisa="{{ $m['sisa'] }}"
                                    data-stok-format="{{ $m['nama'] === 'Baso Aci' ? 'Pcs' : ($m['nama'] === 'Es Kopi' ? 'Dingin' : 'Porsi') }}"
                                    {{ $m['sisa'] < 1 ? 'disabled' : '' }}
                                    aria-label="Tambah {{ $m['nama'] }} ke keranjang"
                                    class="cart-add-btn w-9 h-9 rounded-xl bg-slate-100 hover:bg-[#6B0020] hover:text-white text-slate-600 flex items-center justify-center transition active:scale-95 disabled:opacity-40 disabled:pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3c-.6.6-.2 1.7.7 1.7H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
