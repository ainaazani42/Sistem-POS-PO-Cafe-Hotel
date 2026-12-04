@extends('admin.layout')

@section('title', 'Manajemen Menu')
@section('heading', '')
@section('subheading', '')

@section('actions')
    <div class="flex items-center gap-2 sm:gap-2.5">
        <div class="relative w-36 sm:w-48 md:w-56">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.3-4.3M17 10a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input id="menuSearch" type="search" placeholder="Cari menu..." class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-100 border border-slate-200/80 text-xs focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">
        </div>

        @if ($activeShift)
            <span class="hidden xl:inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-3 py-1.5 whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ \App\Models\Shift::LABEL[$activeShift->nama_shift] ?? $activeShift->nama_shift }} Aktif ({{ \App\Models\Shift::JAM[$activeShift->nama_shift] ?? '-' }})
            </span>
        @else
            <span class="hidden xl:inline-flex items-center gap-1.5 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-xs font-bold px-3 py-1.5 whitespace-nowrap">
                Belum ada shift aktif
            </span>
        @endif

        <a href="#katalog" class="hidden sm:inline-flex items-center gap-2 rounded-xl bg-slate-100 hover:bg-slate-200/70 text-slate-700 px-3 py-1.5 text-left transition">
            <span class="text-sm">📋</span>
            <span class="text-[11px] font-bold leading-tight">Cek Kuota<br>PO</span>
        </a>
        <a href="{{ route('kasir.shift') }}" class="hidden md:inline-flex items-center gap-2 rounded-xl bg-slate-100 hover:bg-slate-200/70 text-slate-700 px-3 py-1.5 text-left transition">
            <span class="text-sm">💵</span>
            <span class="text-[11px] font-bold leading-tight">Buka Laci<br>Kas</span>
        </a>
        <button type="button" data-open-add class="bg-[#700028] hover:bg-[#52001d] text-white text-xs font-bold px-3.5 py-2.5 rounded-xl shadow-lg shadow-pink-900/20 flex items-center gap-1.5 whitespace-nowrap transition active:scale-95">
            <span>+ Tambah Menu Baru (+)</span>
        </button>

        @php
            $adminProfil = session('admin_profil');
            $adminNama = $adminProfil['nama'] ?? auth()->user()?->name ?? 'Admin';
            $adminKelas = $adminProfil['kelas'] ?? $adminProfil['jabatan'] ?? '-';
            $adminInisial = strtoupper(mb_substr(preg_replace('/\s+/', '', $adminNama), 0, 2) ?: 'AD');
        @endphp
        <div class="hidden lg:flex items-center gap-2 pl-2 border-l border-slate-200">
            <span class="w-8 h-8 rounded-full bg-slate-900 text-white text-[11px] font-extrabold flex items-center justify-center">{{ $adminInisial }}</span>
            <div class="leading-tight">
                <p class="text-xs font-bold text-slate-900">{{ $adminNama }}</p>
                <p class="text-[10px] text-slate-500">Kelas: {{ $adminKelas }}</p>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" class="ml-1">
                @csrf
                <button type="submit" title="Keluar Akun"
                    class="rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold px-2.5 py-1.5 transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>
@endsection

@section('content')
    @php
        $rp = fn ($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
        $kategoriBadge = [
            'makanan' => ['Makanan Berat', 'bg-orange-50 text-orange-700 border-orange-200', '🍛', 'bg-orange-100'],
            'snack' => ['Pastry & Bakery', 'bg-pink-50 text-pink-700 border-pink-200', '🥐', 'bg-pink-100'],
            'minuman' => ['Minuman Barista', 'bg-emerald-50 text-emerald-700 border-emerald-200', '🥤', 'bg-sky-100'],
        ];
    @endphp

    <main class="px-4 lg:px-8 py-5 pb-12 space-y-5">

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm font-semibold px-4 py-3">✓ {{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm font-semibold px-4 py-3">{{ $errors->first() }}</div>
        @endif

        <x-menu-stock-alert :menus="$menus" />

        <!-- Baris Judul & Sync -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Dashboard Admin & Manajemen Menu</h2>
                <p class="text-xs text-slate-500">Monitoring kuota PO harian siswa, status kasir kas, dan antrian live kitchen hotel.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 text-emerald-700 text-[11px] font-bold px-3 py-1.5">
                    📶 POS Cloud Sync: Live
                </span>
                <button type="button" onclick="location.reload()" title="Muat ulang data"
                    class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 flex items-center justify-center text-sm transition">
                    ↻
                </button>
            </div>
        </div>

        <!-- 4 Kartu KPI -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full bg-emerald-50"></div>
                <div class="relative flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Total Kas Tunai Hari Ini</p>
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-base">💵</span>
                </div>
                <p class="relative mt-2 text-2xl font-extrabold text-slate-900 tracking-tight">{{ $rp($kasHariIni) }}</p>
                <div class="relative mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span>Shift 1: <b class="text-slate-800">{{ $rp($kasShift['shift_1']) }}</b></span>
                    <span>Shift 2: <b class="text-slate-800">{{ $rp($kasShift['shift_2']) }}</b></span>
                </div>
            </div>

            <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full bg-amber-50"></div>
                <div class="relative flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Pesanan PO Siswa</p>
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-base">🧾</span>
                </div>
                <p class="relative mt-2 text-2xl font-extrabold text-[#700028]">{{ $po['total'] }} <span class="text-sm font-semibold text-slate-500">Pesanan</span></p>
                <div class="relative mt-3 flex flex-wrap items-center gap-1.5 text-[10px] font-bold">
                    <span class="rounded-md bg-emerald-50 text-emerald-700 px-2 py-0.5">{{ $po['selesai'] }} Selesai</span>
                    <span class="rounded-md bg-sky-50 text-sky-700 px-2 py-0.5">{{ $po['siap'] }} Siap Diambil</span>
                    <span class="rounded-md bg-amber-50 text-amber-700 px-2 py-0.5">{{ $po['pending'] }} Pending</span>
                </div>
            </div>

            <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full bg-rose-50"></div>
                <div class="relative flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Menu Aktif Dijual</p>
                    <span class="w-9 h-9 rounded-xl bg-rose-100 text-[#700028] flex items-center justify-center text-base">🍽️</span>
                </div>
                <p class="relative mt-2 text-2xl font-extrabold text-slate-900">{{ $stats['aktif'] }} <span class="text-sm font-semibold text-slate-400">/ {{ $stats['total'] }} Menu</span></p>
                <div class="relative mt-3 flex items-center justify-between gap-2 text-[11px]">
                    <span class="text-slate-500">Status Dapur:</span>
                    <span class="font-bold rounded-md bg-rose-50 text-[#700028] px-2 py-0.5">{{ $stats['nonaktif'] + $stats['habis'] }} Menu Nonaktif / Habis</span>
                </div>
            </div>

            <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full bg-emerald-50"></div>
                <div class="relative flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">
                        Rekap Kasir {{ $activeShift ? (\App\Models\Shift::LABEL[$activeShift->nama_shift] ?? 'Shift') : 'Shift' }}
                    </p>
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-base">🏦</span>
                </div>
                @if ($activeShift)
                    <p class="relative mt-2 text-lg font-extrabold text-slate-900">Shift Berjalan</p>
                    <div class="relative mt-3 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500">Audit Saldo:</span>
                        <span class="font-bold rounded-md bg-sky-50 text-sky-700 px-2 py-0.5">● Shift Aktif</span>
                    </div>
                @elseif ($lastClosed)
                    @php $selisihAkhir = (int) $lastClosed->selisih; @endphp
                    <p class="relative mt-2 text-lg font-extrabold {{ $selisihAkhir === 0 ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $selisihAkhir === 0 ? '✓ Laci Kas Sesuai' : 'Selisih ' . $rp($selisihAkhir) }}
                    </p>
                    <div class="relative mt-3 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500">Audit Saldo:</span>
                        <span class="font-bold rounded-md px-2 py-0.5 {{ $selisihAkhir === 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $selisihAkhir === 0 ? 'Balance Tunai OK' : 'Perlu Cek Selisih' }}
                        </span>
                    </div>
                @else
                    <p class="relative mt-2 text-lg font-extrabold text-slate-400">Belum ada rekap</p>
                    <p class="relative mt-3 text-[11px] text-slate-400">Buka shift kasir untuk memulai pencatatan.</p>
                @endif
            </div>
        </section>

        <!-- Grid Konten: Katalog Menu + Live PO Masuk -->
        <div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5 items-start">

            <!-- KIRI: Katalog Menu & Kontrol Kuota PO Harian -->
            <section id="katalog" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden min-w-0">
                <form id="formKuota" method="POST" action="{{ route('admin.menu.quotaBulk') }}">
                    @csrf
                    @method('PATCH')
                </form>

                <div class="p-5 border-b border-slate-100 space-y-3">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Katalog Menu & Kontrol Kuota PO Harian <span class="text-xs font-semibold text-slate-400">(Real-time Sync ke Siswa)</span></h3>
                        <p class="text-xs text-slate-500">Atur batas porsi Pre-Order dan toggle visibilitas menu di aplikasi kantin siswa.</p>
                    </div>
                    <div class="overflow-x-auto no-scrollbar">
                        <div class="inline-flex items-center rounded-xl bg-slate-100 p-1 gap-1">
                            @foreach ([['semua', 'Semua (' . $stats['total'] . ')'], ['makanan', 'Makanan Berat'], ['snack', 'Pastry & Bakery'], ['minuman', 'Minuman']] as $i => [$val, $label])
                                <button type="button" data-filter="{{ $val }}"
                                    class="shrink-0 px-3.5 py-2 rounded-lg text-xs font-bold transition {{ $i === 0 ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Header kolom (desktop) -->
                <div class="hidden md:grid grid-cols-[minmax(0,2.1fr)_1fr_0.85fr_0.8fr_0.95fr_auto] gap-3 px-5 py-3 bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    <span>Foto & Nama Menu</span>
                    <span>Kategori</span>
                    <span>Harga Jual</span>
                    <span class="text-center">Kuota PO Harian</span>
                    <span class="text-center">Status Terjual / Sisa</span>
                    <span class="text-right">Visibilitas</span>
                </div>

                <div id="menuRows" class="divide-y divide-slate-100">
                    @foreach ($menus as $menu)
                        @php
                            $kat = $kategoriBadge[$menu->kategori] ?? [ucfirst($menu->kategori), 'bg-slate-100 text-slate-700 border-slate-200', '🍽️', 'bg-slate-100'];
                            $sku = 'WKR-' . strtoupper(substr($menu->kategori, 0, 2)) . '-' . str_pad((string) $menu->id, 3, '0', STR_PAD_LEFT);
                            $sisa = max(0, $menu->kuota_po - $menu->terjual_po);
                            $batasHampirHabis = min(3, max(1, (int) floor((int) $menu->kuota_po * 0.25)));
                            $hampirHabis = $menu->is_active && $sisa > 0 && $sisa <= $batasHampirHabis;
                        @endphp
                        <div data-row data-kat="{{ $menu->kategori }}" data-nama="{{ $menu->nama_menu }}" data-id="{{ $menu->id }}" data-harga="{{ $menu->harga }}" data-kuota="{{ $menu->kuota_po }}" data-maks="{{ $menu->maks_per_order }}" data-gambar="{{ $menu->gambar_url ?? '' }}" data-url="{{ route('admin.menu.update', $menu->id) }}"
                            class="grid grid-cols-2 md:grid-cols-[minmax(0,2.1fr)_1fr_0.85fr_0.8fr_0.95fr_auto] gap-x-3 gap-y-3 items-center px-5 py-4 {{ $menu->is_active ? '' : 'bg-slate-50/70' }}">

                            <div class="col-span-2 md:col-span-1 flex items-center gap-3 min-w-0">
                                @if ($menu->gambar_url)
                                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="w-12 h-12 shrink-0 rounded-xl object-cover border border-slate-200/80 {{ $menu->is_active ? '' : 'grayscale opacity-50' }}">
                                @else
                                    <span class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center text-2xl {{ $kat[3] }} {{ $menu->is_active ? '' : 'grayscale opacity-50' }}">{{ $kat[2] }}</span>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-bold leading-snug {{ $menu->is_active ? 'text-slate-900' : 'text-slate-400 line-through' }}">{{ $menu->nama_menu }}</p>
                                    <p class="text-[11px] text-slate-400">SKU: {{ $sku }}</p>
                                    @if (! $menu->is_active)
                                        <p class="text-[10px] font-bold text-red-600 mt-0.5">⚠ Bahan Baku Habis - Disembunyikan</p>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <span class="md:hidden block text-[10px] font-bold uppercase text-slate-400 mb-1">Kategori</span>
                                <span class="inline-block text-[11px] font-bold rounded-lg border px-2.5 py-1 leading-tight {{ $kat[1] }}">{{ $kat[0] }}</span>
                            </div>

                            <div>
                                <span class="md:hidden block text-[10px] font-bold uppercase text-slate-400 mb-1">Harga Jual</span>
                                <span class="text-sm font-extrabold text-slate-900">{{ $rp($menu->harga) }}</span>
                            </div>

                            <div>
                                <span class="md:hidden block text-[10px] font-bold uppercase text-slate-400 mb-1">Kuota PO Harian</span>
                                <input type="number" name="kuota[{{ $menu->id }}]" form="formKuota" min="0" value="{{ $menu->kuota_po }}" aria-label="Kuota PO {{ $menu->nama_menu }}"
                                    class="w-14 mx-auto block px-2 py-2 rounded-lg border border-slate-200 bg-slate-100 text-sm font-bold text-center focus:outline-none focus:ring-2 focus:ring-[#700028]/30 focus:border-[#700028] {{ $menu->is_active ? 'text-slate-900' : 'text-red-600' }}">
                            </div>

                            <div class="text-left md:text-center">
                                <span class="md:hidden block text-[10px] font-bold uppercase text-slate-400 mb-1">Status</span>
                                @if (! $menu->is_active)
                                    <span class="inline-block text-[11px] font-bold rounded-full px-2.5 py-1 bg-slate-200 text-slate-600 leading-tight">Stok Kosong ({{ $menu->kuota_po }})</span>
                                @elseif ($sisa <= 0)
                                    <span class="inline-block text-[11px] font-bold rounded-full px-2.5 py-1 bg-red-100 text-red-700 leading-tight">Sold Out ({{ $menu->terjual_po }}/{{ $menu->kuota_po }})</span>
                                    <p class="text-[10px] font-semibold text-red-600 mt-1">Sisa: 0 Porsi</p>
                                @elseif ($hampirHabis)
                                    <span class="inline-block text-[11px] font-bold rounded-full px-2.5 py-1 bg-amber-100 text-amber-800 leading-tight">Hampir Habis ({{ $menu->terjual_po }}/{{ $menu->kuota_po }})</span>
                                    <p class="text-[10px] font-semibold text-amber-700 mt-1">Tersisa {{ $sisa }} Porsi</p>
                                @else
                                    <span class="inline-block text-[11px] font-bold rounded-full px-2.5 py-1 bg-emerald-100 text-emerald-700 leading-tight">{{ $menu->terjual_po }} Terjual</span>
                                    <p class="text-[10px] text-slate-500 mt-1">Tersisa {{ $sisa }} Porsi</p>
                                @endif
                            </div>

                            <div class="col-span-2 md:col-span-1 flex items-center justify-between md:flex-col md:items-end gap-1.5">
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('admin.menu.toggle', $menu->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" role="switch" aria-checked="{{ $menu->is_active ? 'true' : 'false' }}" aria-label="Aktifkan {{ $menu->nama_menu }}"
                                            class="relative w-11 h-6 rounded-full transition {{ $menu->is_active ? 'bg-[#700028]' : 'bg-slate-300' }}">
                                            <span class="absolute top-0.5 w-5 h-5 bg-white rounded-full shadow transition-all {{ $menu->is_active ? 'left-[22px]' : 'left-0.5' }}"></span>
                                        </button>
                                    </form>
                                    @if (! $menu->is_active)
                                        <span class="text-[10px] font-bold text-red-600">Disembunyikan</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1">
                                    <button type="button" data-edit aria-label="Edit {{ $menu->nama_menu }}" class="h-7 px-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition">Edit</button>
                                    <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}? Tindakan ini tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus {{ $menu->nama_menu }}" class="h-7 px-2 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-bold transition">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($menus->isEmpty())
                    <div class="text-center px-6 py-14">
                        <div class="text-5xl mb-3">🍽️</div>
                        <p class="font-bold text-slate-900">Belum ada menu</p>
                        <button type="button" data-open-add class="mt-4 bg-[#700028] text-white text-sm font-bold px-6 py-3 rounded-xl">Tambah Menu Pertama</button>
                    </div>
                @endif
                <div id="menuEmpty" class="hidden text-center px-6 py-12 text-sm text-slate-500">Tidak ada menu yang cocok.</div>

                <!-- Footer Sinkronisasi & Simpan Kuota -->
                <div class="p-5 border-t border-slate-100 bg-slate-50/70 space-y-3">
                    <p class="text-[11px] text-slate-500">ⓘ Perubahan kuota langsung disinkronisasi ke katalog aplikasi smartphone siswa secara instan.</p>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.menu.export') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-2.5 transition">
                            Ekspor Data Menu (Excel)
                        </a>
                        @if ($menus->isNotEmpty())
                            <button type="submit" form="formKuota"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-[#700028] hover:bg-[#52001d] text-white text-xs font-bold px-4 py-2.5 shadow-md shadow-pink-900/15 transition">
                                Simpan Perubahan Kuota
                            </button>
                        @endif
                    </div>
                </div>
            </section>

            <!-- KANAN: Live PO Masuk -->
            <aside class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                        <h3 class="text-sm font-extrabold text-slate-900">Live PO Masuk</h3>
                        <span class="text-[10px] font-bold rounded-full bg-orange-100 text-orange-700 px-2 py-0.5">{{ $livePo->count() }} Antrian</span>
                    </div>
                    <button id="soundBtn" type="button" aria-pressed="true" class="text-[10px] font-bold rounded-lg border px-2.5 py-1 transition"></button>
                </div>

                <div class="space-y-3 max-h-[680px] overflow-y-auto pr-0.5">
                    @forelse ($livePo as $o)
                        @php $isPending = $o->status === 'pending'; @endphp
                        <article class="rounded-2xl border-2 p-3.5 space-y-2.5 {{ $isPending ? 'border-orange-200 ring-4 ring-orange-50 bg-white' : 'border-slate-200 bg-white' }}">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-sm font-extrabold text-slate-900">#{{ $o->kode_trks }}</span>
                                    <span class="text-[9px] font-extrabold uppercase rounded px-1.5 py-0.5 {{ $isPending ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-700' }}">
                                        {{ $isPending ? 'BARU MASUK' : 'PROSES MASAK' }}
                                    </span>
                                </div>
                                <span class="text-[10px] font-bold rounded-full px-2 py-0.5 {{ $isPending ? 'bg-amber-100 text-amber-700' : 'bg-sky-100 text-sky-700' }}">
                                    {{ $isPending ? 'Pending' : ($o->status === 'preparing' ? 'Dimasak' : 'Accepted') }}
                                </span>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $o->nama_pelanggan }}</p>
                                <p class="text-[11px] text-slate-500">Kelas: {{ $o->user?->kelas ?? '-' }} • Pickup: {{ $o->jam_pengambilan ?: '-' }}</p>
                            </div>

                            <div class="rounded-xl bg-slate-50 border border-slate-100 p-2.5 space-y-1 text-xs">
                                @foreach ($o->orderItems as $it)
                                    <div class="flex justify-between gap-2">
                                        <span class="text-slate-700">{{ $it->qty }}× {{ $it->menu?->nama_menu ?? 'Menu' }}</span>
                                        <span class="font-semibold text-slate-800">{{ $rp($it->subtotal) }}</span>
                                    </div>
                                @endforeach
                                @if ($o->biaya_admin > 0)
                                    <div class="flex justify-between gap-2 text-[11px] text-slate-500">
                                        <span>Biaya Tambahan Admin PO Siswa:</span>
                                        <span>+{{ $rp($o->biaya_admin) }}</span>
                                    </div>
                                @endif
                                <div class="pt-1.5 mt-1 border-t border-slate-200 flex justify-between items-center">
                                    <span class="text-[11px] font-bold text-slate-700">Total Tunai Kasir:</span>
                                    <span class="text-sm font-extrabold text-[#700028]">{{ $rp($o->grand_total) }}</span>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.po.updateStatus', $o->id) }}" class="grid grid-cols-3 gap-1.5">
                                @csrf
                                @method('PATCH')
                                @if ($o->status === 'pending')
                                    <button type="submit" name="status" value="accepted"
                                        class="py-2 px-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold leading-tight transition">
                                        Terima (Accept)
                                    </button>
                                    <button type="submit" name="status" value="ready"
                                        class="py-2 px-1.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-800 text-[11px] font-bold leading-tight transition">
                                        Siap (Ready)
                                    </button>
                                    <button type="submit" name="status" value="canceled" onclick="return confirm('Tolak PO #{{ $o->kode_trks }}?')"
                                        class="py-2 px-1.5 rounded-xl bg-slate-100 hover:bg-red-50 hover:text-red-600 text-slate-600 text-[11px] font-bold leading-tight transition">
                                        Tolak
                                    </button>
                                @elseif ($o->status === 'accepted')
                                    <button type="submit" name="status" value="preparing"
                                        class="col-span-2 py-2 px-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-[11px] font-bold leading-tight transition">
                                        Mulai Masak
                                    </button>
                                    <button type="submit" name="status" value="ready"
                                        class="py-2 px-1.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-800 text-[11px] font-bold leading-tight transition">
                                        Siap (Ready)
                                    </button>
                                @elseif ($o->status === 'preparing')
                                    <button type="submit" name="status" value="ready"
                                        class="col-span-3 py-2 px-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition">
                                        Siap (Ready)
                                    </button>
                                @endif
                            </form>
                        </article>
                    @empty
                        <div class="rounded-2xl border-2 border-dashed border-slate-200 text-center px-4 py-10">
                            <p class="text-2xl mb-1">☕</p>
                            <p class="text-xs font-bold text-slate-400">Belum ada PO masuk</p>
                        </div>
                    @endforelse
                </div>

                <a href="{{ route('kasir.shift') }}"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold py-3 transition">
                    📅 Buka Rekap Kasir Shift
                </a>
            </aside>
        </div>
    </main>

    <!-- Modal tambah / edit menu -->
    <div id="addModal" class="hidden fixed inset-0 z-[60]">
        <div data-close-add class="absolute inset-0 bg-slate-900/50"></div>
        <form id="menuForm" action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" data-store-url="{{ route('admin.menu.store') }}" class="absolute bottom-0 inset-x-0 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-[440px] max-h-[92vh] overflow-y-auto bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="methodField" disabled>
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 id="modalTitle" class="text-lg font-extrabold text-slate-900">Tambah Menu Baru</h2>
                    <p id="modalSub" class="text-xs text-slate-500">Menu langsung tampil di katalog siswa.</p>
                </div>
                <button type="button" data-close-add aria-label="Tutup" class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center">✕</button>
            </div>
            <div>
                <label for="nama_menu" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Menu</label>
                <input id="nama_menu" name="nama_menu" type="text" required maxlength="255" placeholder="Contoh: Nasi Bakar Cumi Pedas" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/30 focus:border-[#700028]">
            </div>
            <div>
                <label for="gambar" class="block text-xs font-bold text-slate-700 mb-1.5">Gambar Makanan / Minuman</label>
                <div class="flex items-center gap-3">
                    <div id="gambarPreviewWrap" class="w-16 h-16 shrink-0 rounded-xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center text-slate-400 text-xs font-semibold">
                        <img id="gambarPreview" src="" alt="Preview" class="hidden w-full h-full object-cover">
                        <span id="gambarPlaceholder">Foto</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-[#700028] hover:file:bg-rose-100 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">JPG, PNG, atau WEBP (maks. 2 MB).</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="kategori" class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                    <select id="kategori" name="kategori" required class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/30 focus:border-[#700028]">
                        <option value="makanan">Makanan</option>
                        <option value="minuman">Minuman</option>
                        <option value="snack">Snack</option>
                    </select>
                </div>
                <div>
                    <label for="harga" class="block text-xs font-bold text-slate-700 mb-1.5">Harga (Rp)</label>
                    <input id="harga" name="harga" type="number" min="0" required placeholder="16000" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/30 focus:border-[#700028]">
                </div>
                <div>
                    <label for="kuota_po" class="block text-xs font-bold text-slate-700 mb-1.5">Kuota PO Harian</label>
                    <input id="kuota_po" name="kuota_po" type="number" min="0" required placeholder="25" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/30 focus:border-[#700028]">
                </div>
                <div>
                    <label for="maks_per_order" class="block text-xs font-bold text-slate-700 mb-1.5">Maks / Pesanan</label>
                    <input id="maks_per_order" name="maks_per_order" type="number" min="1" value="5" required class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-base sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/30 focus:border-[#700028]">
                </div>
            </div>
            <button type="submit" class="w-full bg-[#700028] hover:bg-[#52001d] text-white font-bold text-sm py-3.5 rounded-xl shadow-lg shadow-pink-900/20 transition"><span id="modalSubmit">Simpan Menu</span></button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Filter kategori + pencarian
        let kat = 'semua', q = '';
        const rows = [...document.querySelectorAll('[data-row]')];
        function applyFilter() {
            let shown = 0;
            rows.forEach(r => {
                const ok = (kat === 'semua' || r.dataset.kat === kat) && r.dataset.nama.toLowerCase().includes(q);
                r.classList.toggle('hidden', !ok); if (ok) shown++;
            });
            document.getElementById('menuEmpty').classList.toggle('hidden', shown > 0 || rows.length === 0);
        }
        document.getElementById('menuSearch').addEventListener('input', e => { q = e.target.value.toLowerCase(); applyFilter(); });
        document.querySelectorAll('[data-filter]').forEach(b => b.addEventListener('click', () => {
            kat = b.dataset.filter;
            document.querySelectorAll('[data-filter]').forEach(x => {
                const on = x === b;
                ['bg-white', 'text-slate-900', 'shadow-sm'].forEach(c => x.classList.toggle(c, on));
                ['text-slate-500', 'hover:text-slate-700'].forEach(c => x.classList.toggle(c, !on));
            });
            applyFilter();
        }));

        // Sound alert Live PO Masuk
        const poNow = {{ $livePo->where('status', 'pending')->count() }};
        let soundOn = true;
        try { soundOn = localStorage.getItem('wc_menu_sound') !== 'off'; } catch {}
        const soundBtn = document.getElementById('soundBtn');
        function paintSound() {
            soundBtn.textContent = soundOn ? '🔊 Sound Alert: ON' : '🔇 Sound Alert: OFF';
            soundBtn.className = 'text-[10px] font-bold rounded-lg border px-2.5 py-1 transition ' + (soundOn ? 'bg-amber-50 border-amber-200 text-amber-700' : 'bg-white border-slate-200 text-slate-500');
            soundBtn.setAttribute('aria-pressed', soundOn);
        }
        function beep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)(), o = ctx.createOscillator(), g = ctx.createGain();
                o.type = 'sine'; o.frequency.value = 880; g.gain.value = 0.15;
                o.connect(g); g.connect(ctx.destination); o.start(); o.stop(ctx.currentTime + 0.25);
            } catch {}
        }
        soundBtn.addEventListener('click', () => {
            soundOn = !soundOn; paintSound(); if (soundOn) beep();
            try { localStorage.setItem('wc_menu_sound', soundOn ? 'on' : 'off'); } catch {}
        });
        paintSound();
        try {
            const last = Number(sessionStorage.getItem('wc_menu_po_pending') ?? poNow);
            if (soundOn && poNow > last) beep();
            sessionStorage.setItem('wc_menu_po_pending', poNow);
        } catch {}

        // Modal tambah / edit menu
        const modal = document.getElementById('addModal'), form = document.getElementById('menuForm'), methodField = document.getElementById('methodField');
        const gambarInput = document.getElementById('gambar'), gambarPreview = document.getElementById('gambarPreview'), gambarPlaceholder = document.getElementById('gambarPlaceholder');
        const fields = { nama_menu: 'nama', kategori: 'kat', harga: 'harga', kuota_po: 'kuota', maks_per_order: 'maks' };
        function setPreview(url) {
            if (url) {
                gambarPreview.src = url;
                gambarPreview.classList.remove('hidden');
                gambarPlaceholder.classList.add('hidden');
            } else {
                gambarPreview.src = '';
                gambarPreview.classList.add('hidden');
                gambarPlaceholder.classList.remove('hidden');
            }
        }
        gambarInput.addEventListener('change', () => {
            const file = gambarInput.files?.[0];
            if (file) setPreview(URL.createObjectURL(file));
        });
        function openForm(row) {
            const edit = !!row;
            form.action = edit ? row.dataset.url : form.dataset.storeUrl;
            methodField.disabled = !edit;
            document.getElementById('modalTitle').textContent = edit ? 'Edit Menu' : 'Tambah Menu Baru';
            document.getElementById('modalSub').textContent = edit ? 'Perubahan langsung tampil di katalog siswa.' : 'Menu langsung tampil di katalog siswa.';
            document.getElementById('modalSubmit').textContent = edit ? 'Simpan Perubahan' : 'Simpan Menu';
            Object.entries(fields).forEach(([name, key]) => {
                form.elements[name].value = edit ? row.dataset[key] : (name === 'maks_per_order' ? 5 : (name === 'kategori' ? 'makanan' : ''));
            });
            gambarInput.value = '';
            setPreview(edit ? row.dataset.gambar : '');
            modal.classList.remove('hidden');
            form.elements.nama_menu.focus();
        }
        document.querySelectorAll('[data-open-add]').forEach(b => b.addEventListener('click', () => openForm(null)));
        document.querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () => openForm(b.closest('[data-row]'))));
        document.querySelectorAll('[data-close-add]').forEach(b => b.addEventListener('click', () => modal.classList.add('hidden')));
        document.addEventListener('keydown', e => { if (e.key === 'Escape') modal.classList.add('hidden'); });
    </script>
@endpush
