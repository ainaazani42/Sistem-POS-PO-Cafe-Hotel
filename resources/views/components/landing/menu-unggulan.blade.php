@props(['menus' => collect(), 'featured' => collect()])

@php
    $daftarMenu = $menus->isNotEmpty() ? $menus : $featured;
@endphp

<!-- MENU UNGGULAN -->
<section id="menu" class="bg-[#F8F9FB] border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-10">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-pink-100 text-[#6B0020]">Produk Populer</span>
                    <span class="text-xs text-slate-500">Minggu Ini di Wikrama Cafe</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Menu Unggulan Cafe</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Dibuat langsung oleh siswa praktek perhotelan dengan bahan higienis terkurasi.</p>
            </div>
            <p class="text-xs text-slate-500 shrink-0 text-left md:text-right">*Kuota Pre-Order diupdate setiap hari secara otomatis</p>
        </div>

        <!-- Grid Menu -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse ($daftarMenu as $m)
                @php
                    $sisa = max(0, (int) $m->kuota_po - (int) $m->terjual_po);
                    $stokText = $sisa < 1 ? 'Habis' : 'Sisa ' . $sisa . ' Porsi';
                    $ikon = $m->kategori === 'minuman' ? '🥤' : ($m->kategori === 'snack' ? '🍟' : '🍛');
                @endphp
                <article class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col group">
                    <!-- Foto Produk -->
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100 flex items-center justify-center">
                        @if ($m->gambar_url)
                            <img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <span class="text-5xl">{{ $ikon }}</span>
                        @endif
                        <span class="absolute top-2.5 left-2.5 bg-[#700028] text-white text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase">
                            {{ $m->kategori }}
                        </span>
                        <span id="badge-stok-{{ $m->id }}" class="absolute bottom-2.5 right-2.5 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-md shadow-xs {{ $sisa < 1 ? 'bg-slate-500' : 'bg-[#B84A00]' }}">
                            {{ $stokText }}
                        </span>
                    </div>

                    <!-- Konten Kartu -->
                    <div class="p-4 flex flex-col flex-1">
                        <h3 class="font-bold text-base text-slate-900 leading-snug">{{ $m->nama_menu }}</h3>
                        <p class="text-xs text-slate-500 line-clamp-2 mt-1 leading-relaxed">Menu lezat khas Wikrama Cafe disajikan dengan bahan berkualitas.</p>

                        <div class="border-t border-slate-100 my-3"></div>

                        <div class="flex items-end justify-between mt-auto">
                            <div>
                                <p class="text-[10px] text-slate-400 font-medium">Sisa Kuota: <strong class="text-slate-700">{{ $sisa }}</strong></p>
                                <p class="font-extrabold text-[#6B0020] text-base">Rp {{ number_format($m->harga, 0, ',', '.') }}</p>
                            </div>
                            <button type="button"
                                    data-add="{{ $m->id }}"
                                    data-nama="{{ $m->nama_menu }}"
                                    data-harga="{{ $m->harga }}"
                                    data-sisa="{{ $sisa }}"
                                    data-stok-format="Porsi"
                                    {{ $sisa < 1 ? 'disabled' : '' }}
                                    aria-label="Tambah {{ $m->nama_menu }} ke keranjang"
                                    class="cart-add-btn w-9 h-9 rounded-xl bg-slate-100 hover:bg-[#6B0020] hover:text-white text-slate-600 flex items-center justify-center transition active:scale-95 disabled:opacity-40 disabled:pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3c-.6.6-.2 1.7.7 1.7H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-12 text-sm text-slate-500">Belum ada menu tersedia.</div>
            @endforelse
        </div>
    </div>
</section>
