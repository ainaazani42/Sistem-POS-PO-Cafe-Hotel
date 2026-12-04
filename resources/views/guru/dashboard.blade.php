@extends('guru.layout')

@section('title', 'Dashboard Admin Guru')
@section('heading', 'Dashboard Admin Guru')
@section('subheading', 'Monitoring live tim siswa TEFA yang sedang bertugas')

@section('actions')
    <div class="flex items-center gap-2 sm:gap-3">
        <form method="GET" action="{{ route('guru.dashboard') }}" class="hidden md:block relative w-64 xl:w-72">
            <input type="hidden" name="shift" value="{{ $pilihShift }}">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path d="M21 21l-4.35-4.35" /></svg>
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari pesanan PO, nomor nota, atau menu..."
                class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] transition">
        </form>

        <div class="hidden sm:inline-flex items-center rounded-xl bg-slate-100 p-1 text-xs font-bold">
            @foreach (['shift_1' => 'Shift 1 (Pagi)', 'shift_2' => 'Shift 2 (Siang)'] as $kode => $label)
                <a href="{{ route('guru.dashboard', ['shift' => $kode, 'q' => $q]) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg transition {{ $pilihShift === $kode ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                    @if ($pilihShift === $kode)
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    @endif
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <button id="soundBtn" type="button" aria-pressed="true" title="Suara notifikasi pesanan"
            class="w-9 h-9 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 flex items-center justify-center text-sm transition">🔊</button>

        <a href="#feed" title="Antrean Live Order"
            class="relative w-9 h-9 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 flex items-center justify-center text-sm transition">
            🔔
            @if ($pendingCount > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500"></span>
            @endif
        </a>

        @php
            $adminUser = auth()->user();
            $adminNama = $adminUser?->name ?? 'MR.MIRZA';
            $adminInisial = strtoupper(mb_substr(preg_replace('/\s+/', '', $adminNama), 0, 2) ?: 'MM');
        @endphp
        <div class="hidden lg:flex items-center gap-2.5 pl-2 border-l border-slate-200">
            <div class="text-right leading-tight">
                <p class="text-xs font-bold text-slate-900">KAPROG: {{ $adminNama }}</p>
                <p class="text-[10px] text-slate-500">Admin Guru</p>
            </div>
            <span class="w-9 h-9 rounded-full bg-[#700028] text-white text-xs font-extrabold flex items-center justify-center">{{ $adminInisial }}</span>
        </div>
    </div>
@endsection

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
        $persenKuota = $kpi['kuota_total'] > 0 ? min(100, (int) round($kpi['kuota_sisa'] / $kpi['kuota_total'] * 100)) : 0;
        $statusBadge = [
            'pending' => ['Pending', 'bg-amber-50 text-amber-700 border-amber-200'],
            'accepted' => ['Accepted', 'bg-sky-50 text-sky-700 border-sky-200'],
            'preparing' => ['Accepted / Dimasak', 'bg-sky-50 text-sky-700 border-sky-200'],
            'ready' => ['Ready / Siap Ambil', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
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

        <!-- Filter mobile -->
        <form method="GET" action="{{ route('guru.dashboard') }}" class="flex md:hidden gap-2">
            <input type="hidden" name="shift" value="{{ $pilihShift }}">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari pesanan / nota / menu..."
                class="flex-1 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#700028] text-white text-xs font-bold">Cari</button>
        </form>

        <!-- 4 Kartu KPI -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Pendapatan Hari Ini</p>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">💵</span>
                </div>
                <p class="mt-2 text-2xl font-extrabold text-slate-900 tracking-tight">{{ $rp($kpi['pendapatan']) }}</p>
                <div class="mt-2 flex items-center gap-2 text-[11px]">
                    @if ($kpi['tren'] !== null)
                        <span class="font-bold rounded-full px-2 py-0.5 {{ $kpi['tren'] >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                            {{ $kpi['tren'] >= 0 ? '↗ +' : '↘ ' }}{{ $kpi['tren'] }}%
                        </span>
                        <span class="text-slate-400">vs kemarin</span>
                    @else
                        <span class="font-semibold rounded-full px-2 py-0.5 bg-slate-100 text-slate-500">Belum ada data kemarin</span>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Total Pesanan Masuk</p>
                    <span class="w-9 h-9 rounded-xl bg-rose-50 text-[#700028] flex items-center justify-center text-base">🧾</span>
                </div>
                <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $kpi['pesanan'] }} <span class="text-sm font-semibold text-slate-500">Transaksi</span></p>
                <p class="mt-2 text-[11px] text-slate-500">
                    <b class="text-[#700028]">{{ $kpi['po'] }} Pre-Order</b> • <b class="text-slate-700">{{ $kpi['kasir'] }} Kasir Langsung</b>
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Kuota PO Tersisa</p>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base">📦</span>
                </div>
                <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $kpi['kuota_sisa'] }} <span class="text-sm font-semibold text-slate-400">/ {{ $kpi['kuota_total'] }} Porsi</span></p>
                <div class="mt-3 h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full bg-amber-500 transition-all" style="width: {{ $persenKuota }}%"></div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Shift Operasional Aktif</p>
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base">🕒</span>
                </div>
                @if ($shiftDipantau)
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <p class="text-xl font-extrabold text-slate-900 truncate">{{ \App\Models\Shift::LABEL[$shiftDipantau->nama_shift] ?? $shiftDipantau->nama_shift }}</p>
                        <span class="shrink-0 text-[10px] font-bold rounded-full px-2 py-0.5 {{ $shiftDipantau->status_shift === 'open' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $shiftDipantau->status_shift === 'open' ? 'Aktif' : 'Ditutup' }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">{{ \App\Models\Shift::JAM[$shiftDipantau->nama_shift] ?? '-' }} WIB</p>
                    <div class="mt-2 flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold text-[#700028] truncate">PJ: {{ $shiftDipantau->pembimbing ?: '-' }}</p>
                        <div class="flex -space-x-1.5 shrink-0">
                            @foreach ($shiftDipantau->petugas->take(4) as $p)
                                <span title="{{ $p->nama }} ({{ $p->peran }})" class="w-6 h-6 rounded-full ring-2 ring-white bg-[#700028] text-white text-[9px] font-bold flex items-center justify-center">{{ $p->inisial }}</span>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="mt-2 text-xl font-extrabold text-slate-400">Belum Dibuka</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ \App\Models\Shift::LABEL[$pilihShift] ?? $pilihShift }}</p>
                    <span class="mt-2 inline-block text-xs text-slate-400">Menunggu siswa TEFA mengisi formulir petugas jaga</span>
                @endif
            </div>
        </section>

        <!-- Strip Tim Siswa TEFA Bertugas -->
        @if ($shiftDipantau)
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="min-w-0 flex-1 space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="w-2 h-2 rounded-full {{ $shiftDipantau->status_shift === 'open' ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">Tim Siswa TEFA Bertugas — {{ \App\Models\Shift::LABEL[$shiftDipantau->nama_shift] ?? $shiftDipantau->nama_shift }}</h2>
                        <span class="text-[11px] font-bold bg-slate-100 text-slate-600 rounded-full px-2.5 py-0.5">{{ $shiftDipantau->petugas->count() }} Petugas</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($shiftDipantau->petugas as $p)
                            <div class="inline-flex items-center gap-2.5 rounded-xl bg-slate-50 border border-slate-200/80 px-3 py-2">
                                <span class="w-8 h-8 shrink-0 rounded-full bg-[#700028] text-white text-[10px] font-bold flex items-center justify-center">{{ $p->inisial }}</span>
                                <div class="leading-tight">
                                    <p class="text-xs font-bold text-slate-900">{{ $p->nama }}</p>
                                    <p class="text-[10px] text-slate-500">{{ $p->kelas ?: '-' }}{{ $p->nis ? ' • NIS ' . $p->nis : '' }}</p>
                                </div>
                                <span class="text-[10px] font-bold rounded-md bg-white border border-slate-200 text-[#700028] px-2 py-0.5">{{ $p->peran }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada data petugas tercatat pada shift ini.</p>
                        @endforelse
                    </div>
                </div>
                @if ($rekapShift)
                    <div class="shrink-0 grid grid-cols-2 sm:grid-cols-4 gap-2 lg:border-l lg:border-slate-100 lg:pl-5">
                        <div class="rounded-xl bg-slate-50 px-3 py-2">
                            <p class="text-[10px] font-semibold text-slate-500">Penjualan Shift</p>
                            <p class="text-sm font-extrabold text-[#700028]">{{ $rp($rekapShift['penjualan']) }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-3 py-2">
                            <p class="text-[10px] font-semibold text-slate-500">Struk Walk-in</p>
                            <p class="text-sm font-extrabold text-slate-900">{{ $rekapShift['jumlah_pos'] }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-3 py-2">
                            <p class="text-[10px] font-semibold text-slate-500">Tiket PO</p>
                            <p class="text-sm font-extrabold text-slate-900">{{ $rekapShift['jumlah_po'] }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 px-3 py-2">
                            <p class="text-[10px] font-semibold text-slate-500">Belum Selesai</p>
                            <p class="text-sm font-extrabold {{ $rekapShift['belum_selesai'] > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $rekapShift['belum_selesai'] }}</p>
                        </div>
                    </div>
                @endif
            </section>
        @else
            <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-white/70 px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm font-semibold text-slate-500">Belum ada shift {{ \App\Models\Shift::LABEL[$pilihShift] ?? $pilihShift }} hari ini.</p>
                <span class="text-xs text-slate-400">Menunggu siswa TEFA mengisi formulir petugas jaga</span>
            </div>
        @endif

        <!-- Grid Utama: Live Order Feed + Kontrol Menu & Kuota -->
        <div class="grid grid-cols-1 xl:grid-cols-[1fr_340px] gap-5 items-start">

            <!-- KIRI: Live Order Feed & PO Siswa/Guru -->
            <section id="feed" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden min-w-0">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <h2 class="text-base font-extrabold text-slate-900">Live Order Feed & PO Siswa/Guru</h2>
                        <span class="text-[11px] font-bold bg-slate-100 text-slate-600 rounded-full px-2.5 py-0.5">{{ $feed->count() }} Pesanan Aktif</span>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ([
                            ['semua', 'Semua', $feed->count()],
                            ['pending', 'Pending', $feed->where('tab', 'pending')->count()],
                            ['dimasak', 'Dimasak', $feed->where('tab', 'dimasak')->count()],
                            ['siap', 'Siap Ambil', $feed->where('tab', 'siap')->count()],
                        ] as $i => [$tabKey, $tabLabel, $tabCount])
                            <button type="button" data-tab-btn="{{ $tabKey }}"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $i === 0 ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $tabLabel }}{{ $tabKey !== 'semua' ? ' (' . $tabCount . ')' : '' }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3 px-4">Info Pemesan & ID</th>
                                <th class="py-3 px-4">Menu & Detail PO</th>
                                <th class="py-3 px-4">Jadwal Ambil</th>
                                <th class="py-3 px-4">Status Order</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($feed as $o)
                                @php $badge = $statusBadge[$o['status']] ?? ['Pending', 'bg-slate-100 text-slate-600 border-slate-200']; @endphp
                                <tr data-feed-row data-tab="{{ $o['tab'] }}" class="{{ $o['status'] === 'pending' ? 'bg-rose-50/40' : 'hover:bg-slate-50/70' }} transition">
                                    <td class="py-3.5 px-4 align-top">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-extrabold text-[#700028]">#{{ $o['kode'] }}</span>
                                            <span class="text-[9px] font-bold rounded px-1.5 py-0.5 {{ $o['tipe'] === 'po' ? 'bg-violet-100 text-violet-700' : 'bg-slate-800 text-white' }}">
                                                {{ $o['tipe'] === 'po' ? 'PRE-ORDER' : 'WALK-IN' }}
                                            </span>
                                        </div>
                                        <p class="font-bold text-slate-900 mt-0.5">{{ $o['nama'] }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $o['info'] }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <ul class="space-y-0.5 text-xs text-slate-700">
                                            @foreach ($o['items'] as $itemText)
                                                <li>• {{ $itemText }}</li>
                                            @endforeach
                                        </ul>
                                        @if ($o['tipe'] === 'po' && $o['fee'] > 0)
                                            <span class="mt-1.5 inline-block text-[10px] font-bold rounded-md bg-orange-50 border border-orange-200 text-orange-700 px-2 py-0.5">
                                                Fee PO +{{ $rp($o['fee']) }}
                                            </span>
                                        @endif
                                        @if ($o['catatan'])
                                            <p class="mt-1 text-[11px] italic text-slate-500">Catatan: {{ $o['catatan'] }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold px-2.5 py-1.5">
                                            ⏰ {{ $o['jadwal'] }}
                                        </span>
                                        <p class="mt-1 text-[10px] text-slate-400">{{ $o['menit'] }} mnt lalu • {{ $rp($o['total']) }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <span class="inline-flex items-center gap-1 rounded-full border text-[11px] font-bold px-2.5 py-1 {{ $badge[1] }}">
                                            • {{ $badge[0] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 align-top text-right">
                                        <form method="POST" action="{{ route('guru.po.updateStatus', $o['id']) }}" class="inline-flex items-center justify-end gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            @if ($o['status'] === 'pending')
                                                <button type="submit" name="status" value="accepted"
                                                    class="px-3 py-2 rounded-xl bg-[#700028] hover:bg-[#52001d] text-white text-xs font-bold transition">
                                                    Terima Pesanan
                                                </button>
                                                <button type="submit" name="status" value="canceled" onclick="return confirm('Tolak pesanan #{{ $o['kode'] }}?')"
                                                    class="w-8 h-8 rounded-full border border-slate-200 text-slate-500 hover:bg-red-50 hover:text-red-600 text-xs font-bold flex items-center justify-center transition">✕</button>
                                            @elseif ($o['status'] === 'accepted')
                                                <button type="submit" name="status" value="preparing"
                                                    class="px-3 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold transition">
                                                    Mulai Masak
                                                </button>
                                            @elseif ($o['status'] === 'preparing')
                                                <button type="submit" name="status" value="ready"
                                                    class="px-3 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition">
                                                    Tandai Siap
                                                </button>
                                            @elseif ($o['status'] === 'ready')
                                                <button type="submit" name="status" value="completed"
                                                    class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                                    ✓ Selesaikan Ambil
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-sm font-semibold text-slate-400">Tidak ada pesanan aktif</td>
                                </tr>
                            @endforelse
                            <tr id="feedFilterEmpty" class="hidden">
                                <td colspan="5" class="py-10 text-center text-sm font-semibold text-slate-400">Tidak ada pesanan pada filter ini</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                    <span>☁ Terhubung langsung dengan Kitchen Display Dapur Wikrama</span>
                    <span>Pembaruan otomatis tiap 10 detik</span>
                </div>
            </section>

            <!-- KANAN: Kontrol Menu & Kuota PO -->
            <aside class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
                <form id="formKuota" method="POST" action="{{ route('guru.dashboard.quota') }}">
                    @csrf
                    @method('PATCH')
                </form>

                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Kontrol Menu & Kuota PO</h2>
                        <p class="text-xs text-slate-500">Batas porsi & status auto sold-out</p>
                    </div>
                    
                </div>

                <div class="space-y-3 max-h-[640px] overflow-y-auto pr-1">
                    @forelse ($menus as $m)
                        @php
                            $sisa = max(0, $m->kuota_po - $m->terjual_po);
                            $batasHampirHabis = min(3, max(1, (int) floor((int) $m->kuota_po * 0.25)));
                            $hampirHabis = $m->is_active && $sisa > 0 && $sisa <= $batasHampirHabis;
                        @endphp
                        <div class="rounded-2xl border p-3.5 space-y-2.5 {{ $sisa <= 0 && $m->is_active ? 'border-red-200 bg-rose-50/60' : ($hampirHabis ? 'border-amber-200 bg-amber-50/50' : 'border-slate-200/80 bg-white') }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate {{ $m->is_active ? '' : 'line-through text-slate-400' }}">{{ $m->nama_menu }}</p>
                                    <p class="text-xs font-extrabold text-[#700028]">{{ $rp($m->harga) }}</p>
                                </div>
                                <form method="POST" action="{{ route('guru.menu.toggle', $m->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" role="switch" aria-checked="{{ $m->is_active ? 'true' : 'false' }}" aria-label="Toggle {{ $m->nama_menu }}"
                                        class="relative w-11 h-6 rounded-full transition {{ $m->is_active ? 'bg-[#700028]' : 'bg-slate-300' }}">
                                        <span class="absolute top-0.5 w-5 h-5 rounded-full bg-white shadow transition-all {{ $m->is_active ? 'left-[22px]' : 'left-0.5' }}"></span>
                                    </button>
                                </form>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="text-slate-500">Maks Kuota PO Harian:</span>
                                <div class="flex items-center gap-1.5">
                                    <input type="number" min="0" name="kuota[{{ $m->id }}]" form="formKuota" value="{{ $m->kuota_po }}" data-kuota
                                        class="w-16 px-2 py-1 rounded-lg border border-slate-200 bg-slate-50 text-center text-xs font-bold focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028]">
                                    <span class="text-slate-400">porsi</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                @if (! $m->is_active)
                                    <span class="text-slate-400 font-semibold">Menu disembunyikan</span>
                                    <span class="font-bold rounded-md bg-slate-100 text-slate-500 px-2 py-0.5">Nonaktif</span>
                                @elseif ($sisa <= 0)
                                    <span class="text-red-600 font-bold">Kuota Habis ({{ $m->terjual_po }}/{{ $m->kuota_po }} Porsi Terjual)</span>
                                    <span class="font-bold rounded-md bg-red-100 text-red-700 px-2 py-0.5">Sold Out</span>
                                @elseif ($hampirHabis)
                                    <span class="text-amber-700 font-bold">Hampir Habis: {{ $sisa }} porsi tersisa</span>
                                    <span class="font-bold rounded-md bg-amber-100 text-amber-800 px-2 py-0.5">Menipis</span>
                                @else
                                    <span class="text-emerald-600 font-semibold">Tersedia Hari Ini: {{ $sisa }} porsi tersisa</span>
                                    <span class="font-bold rounded-md bg-emerald-50 text-emerald-700 px-2 py-0.5">Live</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-6">Belum ada menu.</p>
                    @endforelse
                </div>

                <button type="submit" form="formKuota"
                    class="w-full rounded-xl bg-[#1e2540] hover:bg-slate-900 text-white text-xs font-bold py-3.5 transition active:scale-[0.99]">
                    💾 Perbarui Kuota Katalog
                </button>
            </aside>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        // Filter tab feed pesanan
        const feedRows = [...document.querySelectorAll('[data-feed-row]')];
        document.querySelectorAll('[data-tab-btn]').forEach(btn => btn.addEventListener('click', () => {
            const tab = btn.dataset.tabBtn;
            document.querySelectorAll('[data-tab-btn]').forEach(b => {
                const on = b === btn;
                b.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition ' + (on ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200');
            });
            let tampil = 0;
            feedRows.forEach(r => {
                const ok = tab === 'semua' || r.dataset.tab === tab;
                r.classList.toggle('hidden', !ok);
                if (ok) tampil++;
            });
            const empty = document.getElementById('feedFilterEmpty');
            if (empty) empty.classList.toggle('hidden', tampil > 0 || feedRows.length === 0);
        }));

        // Suara notifikasi pending baru
        const pendingNow = {{ (int) $pendingCount }};
        let soundOn = true;
        try { soundOn = localStorage.getItem('wc_dash_sound') !== 'off'; } catch {}
        const soundBtn = document.getElementById('soundBtn');
        function paintSound() {
            soundBtn.textContent = soundOn ? '🔊' : '🔇';
            soundBtn.setAttribute('aria-pressed', soundOn);
            soundBtn.classList.toggle('bg-amber-50', soundOn);
            soundBtn.classList.toggle('border-amber-200', soundOn);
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
            try { localStorage.setItem('wc_dash_sound', soundOn ? 'on' : 'off'); } catch {}
        });
        paintSound();
        try {
            const last = Number(sessionStorage.getItem('wc_dash_pending') ?? pendingNow);
            if (soundOn && pendingNow > last) beep();
            sessionStorage.setItem('wc_dash_pending', pendingNow);
        } catch {}

        // Tandai input kuota yang sedang diubah agar auto-reload tidak menimpa
        let dirty = false;
        document.querySelectorAll('[data-kuota]').forEach(el => el.addEventListener('input', () => { dirty = true; }));

        setInterval(() => {
            const aktif = document.activeElement;
            const sedangKetik = aktif && ['INPUT', 'TEXTAREA', 'SELECT'].includes(aktif.tagName);
            if (!document.hidden && !dirty && !sedangKetik) location.reload();
        }, 10000);
    </script>
@endpush


@push('scripts')
    <script>
        // Filter tab feed pesanan
        const feedRows = [...document.querySelectorAll('[data-feed-row]')];
        document.querySelectorAll('[data-tab-btn]').forEach(btn => btn.addEventListener('click', () => {
            const tab = btn.dataset.tabBtn;
            document.querySelectorAll('[data-tab-btn]').forEach(b => {
                const on = b === btn;
                b.className = 'px-3 py-1.5 rounded-lg text-xs font-bold transition ' + (on ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200');
            });
            let tampil = 0;
            feedRows.forEach(r => {
                const ok = tab === 'semua' || r.dataset.tab === tab;
                r.classList.toggle('hidden', !ok);
                if (ok) tampil++;
            });
            const empty = document.getElementById('feedFilterEmpty');
            if (empty) empty.classList.toggle('hidden', tampil > 0 || feedRows.length === 0);
        }));

        // Suara notifikasi pending baru
        const pendingNow = {{ (int) $pendingCount }};
        let soundOn = true;
        try { soundOn = localStorage.getItem('wc_dash_sound') !== 'off'; } catch {}
        const soundBtn = document.getElementById('soundBtn');
        function paintSound() {
            soundBtn.textContent = soundOn ? '🔊' : '🔇';
            soundBtn.setAttribute('aria-pressed', soundOn);
            soundBtn.classList.toggle('bg-amber-50', soundOn);
            soundBtn.classList.toggle('border-amber-200', soundOn);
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
            try { localStorage.setItem('wc_dash_sound', soundOn ? 'on' : 'off'); } catch {}
        });
        paintSound();
        try {
            const last = Number(sessionStorage.getItem('wc_dash_pending') ?? pendingNow);
            if (soundOn && pendingNow > last) beep();
            sessionStorage.setItem('wc_dash_pending', pendingNow);
        } catch {}

        // Tandai input kuota yang sedang diubah agar auto-reload tidak menimpa
        let dirty = false;
        document.querySelectorAll('[data-kuota]').forEach(el => el.addEventListener('input', () => { dirty = true; }));

        setInterval(() => {
            const aktif = document.activeElement;
            const sedangKetik = aktif && ['INPUT', 'TEXTAREA', 'SELECT'].includes(aktif.tagName);
            if (!document.hidden && !dirty && !sedangKetik) location.reload();
        }, 10000);
    </script>
@endpush