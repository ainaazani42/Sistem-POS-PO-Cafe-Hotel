@extends('guru.layout')

@section('title', 'Laporan Shift')
@section('heading', 'Laporan Shift')
@section('subheading', 'Modul Pembukuan Kas Shift Mingguan')

@section('actions')
    <div class="flex items-center gap-2">
        <a href="{{ route('guru.shift.export', ['format' => 'pdf', 'minggu' => $mulai->toDateString(), 'shift' => $filter]) }}" target="_blank"
            class="inline-flex items-center gap-1.5 rounded-xl border border-[#700028]/30 bg-rose-50 hover:bg-rose-100 text-[#700028] text-xs font-bold px-3.5 py-2 transition">
            ⬇ Export PDF Mingguan
        </a>
        <a href="{{ route('guru.shift.export', ['format' => 'excel', 'minggu' => $mulai->toDateString(), 'shift' => $filter]) }}"
            class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold px-3.5 py-2 transition">
            ⬇ Export Excel
        </a>
    </div>
@endsection

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
        $ringkas = fn ($n) => $n >= 1000000
            ? 'Rp ' . number_format($n / 1000000, 2, ',', '.') . 'M'
            : ($n >= 1000 ? 'Rp ' . number_format($n / 1000, 1, ',', '.') . 'k' : $rp($n));
        $maxHarian = max(1, (int) $harian->max('total'));
        $s1 = $perShift['shift_1'];
        $s2 = $perShift['shift_2'];
        $prevDate = null;
    @endphp

    <main class="px-4 lg:px-8 py-5 pb-12 space-y-5">

        <!-- Hero Card & Filter -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[10px] font-extrabold tracking-wider uppercase rounded-md bg-rose-50 text-[#700028] border border-rose-200 px-2.5 py-1">AUDIT KASIR TERVERIFIKASI</span>
                    <span class="text-xs font-semibold text-slate-500">• SMK Wikrama Bogor Vocational Center</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Laporan Keuangan & Pembukuan Kas Shift Mingguan</h2>
                <p class="text-xs sm:text-sm text-slate-500">Rekapitulasi transaksi tunai (Cash Only), omset shift 1 & 2, serta rekonsiliasi kas fisik harian unit produksi tata boga.</p>
            </div>

            <form method="GET" action="{{ route('guru.shift.report') }}" class="flex flex-col sm:flex-row gap-2.5 shrink-0">
                <select name="minggu" onchange="this.form.submit()" aria-label="Pilih minggu"
                    class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028]">
                    @foreach ($pilihanMinggu as $idx => $senin)
                        @php
                            $akhir = $senin->copy()->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
                            $labelMinggu = $idx === 0
                                ? 'Minggu Ini: ' . $senin->translatedFormat('d') . ' - ' . $akhir->translatedFormat('d F Y')
                                : $senin->translatedFormat('d M') . ' - ' . $akhir->translatedFormat('d M Y');
                        @endphp
                        <option value="{{ $senin->toDateString() }}" @selected($senin->isSameDay($mulai))>{{ $labelMinggu }}</option>
                    @endforeach
                </select>
                <select name="shift" onchange="this.form.submit()" aria-label="Pilih shift"
                    class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028]">
                    <option value="semua" @selected($filter === 'semua')>Semua Shift (Pagi & Siang)</option>
                    <option value="shift_1" @selected($filter === 'shift_1')>Shift 1 (Pagi)</option>
                    <option value="shift_2" @selected($filter === 'shift_2')>Shift 2 (Siang)</option>
                </select>
            </form>
        </section>

        <!-- 3 Kartu Ringkasan Omset -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Total Omset Tunai Mingguan</p>
                    <span class="w-9 h-9 rounded-xl bg-rose-50 text-[#700028] flex items-center justify-center text-base">💵</span>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#700028] tracking-tight">{{ $rp($total) }}</p>
                    <p class="mt-1 text-xs font-semibold {{ ($tren ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                        {{ $tren !== null ? (($tren >= 0 ? '↗ +' : '↘ ') . $tren . '% vs minggu lalu') : '– Belum ada pembanding minggu lalu' }}
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 text-emerald-700 font-bold px-2.5 py-1">● 100% Pembayaran Tunai Masuk</span>
                    <span class="font-bold text-slate-600">{{ $struk }} Struk</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Omset Shift 1 (Pagi {{ \App\Models\Shift::JAM['shift_1'] }})</p>
                    <span class="w-9 h-9 rounded-xl bg-rose-50 text-[#700028] flex items-center justify-center text-base">☀️</span>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $rp($s1['omset']) }}</p>
                    <div class="mt-1.5 flex items-center gap-2 text-xs">
                        <span class="font-bold rounded-full bg-rose-50 text-[#700028] px-2.5 py-0.5">{{ $s1['kontribusi'] }}% Kontribusi</span>
                        <span class="text-slate-400">Total Volume Kas</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">{{ $s1['transaksi'] }} Transaksi Kasir & PO</span>
                    <span class="font-bold text-[#700028]">Rata-rata: {{ $ringkas($s1['rata']) }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex flex-col justify-between gap-3">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-xs font-bold text-slate-500">Omset Shift 2 (Siang {{ \App\Models\Shift::JAM['shift_2'] }})</p>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-base">🌤️</span>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $rp($s2['omset']) }}</p>
                    <div class="mt-1.5 flex items-center gap-2 text-xs">
                        <span class="font-bold rounded-full bg-amber-50 text-amber-700 px-2.5 py-0.5">{{ $s2['kontribusi'] }}% Kontribusi</span>
                        <span class="text-slate-400">Total Volume Kas</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">{{ $s2['transaksi'] }} Transaksi Walk-in & PO</span>
                    <span class="font-bold text-amber-700">Rata-rata: {{ $ringkas($s2['rata']) }}</span>
                </div>
            </div>
        </section>

        <!-- Grafik Distribusi Harian + Highlight Mingguan -->
        <section class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-5 items-stretch">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6 flex flex-col justify-between">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Distribusi Omset Harian per Shift Operasional</h3>
                        <p class="text-xs text-slate-500">Komparasi kas masuk Shift 1 (Pagi) vs Shift 2 (Siang) periode {{ $mulai->translatedFormat('d M') }} – {{ $selesai->translatedFormat('d M Y') }}</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-bold text-slate-600">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#8a1538]"></span>Shift 1 (Pagi)</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#b45309]"></span>Shift 2 (Siang)</span>
                    </div>
                </div>

                <div class="mt-8 grid gap-3 sm:gap-5 items-end" style="grid-template-columns: repeat({{ max(1, $harian->count()) }}, minmax(0, 1fr));">
                    @foreach ($harian as $h)
                        @php
                            $isPeak = $puncak && $h['tanggal']->isSameDay($puncak['tanggal']);
                            $pct1 = $h['shift_1'] > 0 ? max(4, (int) round($h['shift_1'] / $maxHarian * 100)) : 0;
                            $pct2 = $h['shift_2'] > 0 ? max(4, (int) round($h['shift_2'] / $maxHarian * 100)) : 0;
                        @endphp
                        <div class="flex flex-col items-center">
                            <div class="w-full max-w-[56px] h-[220px] flex flex-col justify-end items-center relative">
                                @if ($isPeak)
                                    <span class="mb-1 text-[9px] font-extrabold bg-[#700028] text-white rounded px-1.5 py-0.5 tracking-wider">PEAK</span>
                                    <span class="mb-1 text-[10px] font-extrabold text-[#700028] whitespace-nowrap">{{ $ringkas($h['total']) }}</span>
                                @elseif ($h['total'] > 0)
                                    <span class="mb-1 text-[10px] font-semibold text-slate-400 whitespace-nowrap">{{ $ringkas($h['total']) }}</span>
                                @endif
                                @if ($pct2 > 0)
                                    <div title="Shift 2: {{ $rp($h['shift_2']) }}" class="w-full rounded-t-md bg-[#b45309]" style="height: {{ $pct2 }}%"></div>
                                @endif
                                @if ($pct1 > 0)
                                    <div title="Shift 1: {{ $rp($h['shift_1']) }}" class="w-full {{ $pct2 > 0 ? 'mt-0.5' : 'rounded-t-md' }} rounded-b-sm bg-[#8a1538]" style="height: {{ $pct1 }}%"></div>
                                @endif
                                @if ($h['total'] === 0)
                                    <div class="w-full h-1 rounded bg-slate-100"></div>
                                @endif
                            </div>
                            <p class="mt-2.5 text-xs {{ $isPeak ? 'font-extrabold text-[#700028]' : 'font-bold text-slate-600' }}">{{ $h['tanggal']->translatedFormat('D') }}</p>
                            <p class="text-[10px] {{ $isPeak ? 'font-bold text-[#700028]' : 'text-slate-400' }}">{{ $h['tanggal']->translatedFormat('d M') }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <span class="text-slate-500">ⓘ Rata-rata dihitung dari hari yang memiliki transaksi shift.</span>
                    <span class="font-bold text-slate-700">Rata-rata Harian: <b class="text-[#700028]">{{ $rp($rataHarian) }}</b></span>
                </div>
            </div>

            <aside class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 flex flex-col justify-between gap-4">
                <div class="space-y-2.5">
                    <span class="inline-block text-[10px] font-extrabold tracking-wider uppercase rounded-md bg-rose-50 text-[#700028] px-2.5 py-1">HIGHLIGHT MINGGUAN</span>
                    <h3 class="text-lg font-extrabold text-slate-900">
                        Hari Terpadat: {{ $puncak ? $puncak['tanggal']->translatedFormat('l, d M') : 'Belum ada transaksi' }}
                    </h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        @if ($puncak)
                            Total pendapatan harian mencapai <b class="text-slate-800">{{ $rp($puncak['total']) }}</b> dari gabungan Shift Pagi & Shift Siang.
                        @else
                            Belum ada omset tercatat pada periode minggu yang dipilih.
                        @endif
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 space-y-3">
                    <div class="flex items-center justify-between text-[11px] font-bold">
                        <span class="text-slate-700">Menu Kontributor Omset Terbesar</span>
                        <span class="text-amber-700">Top Performer</span>
                    </div>
                    @forelse ($topMenu as $tm)
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="flex items-center gap-2 text-slate-700 truncate"><span class="w-1.5 h-1.5 rounded-full bg-[#700028]"></span>{{ $tm['nama'] }}</span>
                            <span class="shrink-0 font-extrabold text-[#700028]">{{ $tm['qty'] }} Porsi</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada penjualan menu.</p>
                    @endforelse
                </div>
            </aside>
        </section>

        <!-- Tabel Buku Kas Harian & Verifikasi Shift -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Buku Kas Harian & Verifikasi Shift</h3>
                    <p class="text-xs text-slate-500">Log transaksi fisik kasir, pembagian omset PO vs Walk-in, serta daftar siswa TEFA bertugas.</p>
                </div>
                <div class="relative sm:w-64">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path d="M21 21l-4.35-4.35" /></svg>
                    <input id="cariShift" type="search" placeholder="Cari tanggal / petugas kasir..."
                        class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028]">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[920px] text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[11px] font-bold text-slate-500">
                            <th class="py-3.5 px-5">Hari & Tanggal</th>
                            <th class="py-3.5 px-4">Shift Operasional</th>
                            <th class="py-3.5 px-4">Petugas Kasir & Tim TEFA</th>
                            <th class="py-3.5 px-4 text-right">PO Siswa (Struk)</th>
                            <th class="py-3.5 px-4 text-right">Walk-in POS</th>
                            <th class="py-3.5 px-4 text-right">Total Tunai Shift</th>
                            <th class="py-3.5 px-4 text-center">Status Setor</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($baris as $b)
                            @php
                                $s = $b['shift'];
                                $r = $b['rekap'];
                                $tglStr = $s->tanggal->toDateString();
                                $lanjutan = $prevDate === $tglStr;
                                $prevDate = $tglStr;
                                $isPeak = $puncak && $s->tanggal->isSameDay($puncak['tanggal']);
                                $petugasUtama = $s->petugas->firstWhere('peran', 'Kasir') ?? $s->petugas->first();
                                $timText = $s->petugas->map(fn ($p) => $p->nama . ' (' . $p->peran . ')')->implode(', ');
                                $searchKey = strtolower($s->tanggal->translatedFormat('l d M Y') . ' ' . $b['kasir'] . ' ' . $timText);
                            @endphp
                            <tr data-shift-row data-search="{{ $searchKey }}" class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-5 align-middle">
                                    @if ($lanjutan)
                                        <span class="text-xs font-medium text-slate-400">• Lanjutan {{ $s->tanggal->translatedFormat('d M') }}</span>
                                    @else
                                        <span class="font-bold text-slate-900">{{ $s->tanggal->translatedFormat('l, d M Y') }}</span>
                                        @if ($isPeak)
                                            <span class="ml-1 text-[10px] font-extrabold text-[#700028]">(Peak Day)</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="py-4 px-4 align-middle">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $s->nama_shift === 'shift_1' ? 'bg-rose-50 text-[#700028]' : 'bg-amber-50 text-amber-700' }}">
                                        ● {{ $s->nama_shift === 'shift_1' ? 'Shift 1 (Pagi)' : 'Shift 2 (Siang)' }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 align-middle">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 shrink-0 rounded-full bg-slate-100 text-slate-700 text-[10px] font-extrabold flex items-center justify-center">
                                            {{ $petugasUtama?->inisial ?? 'TF' }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-900">{{ $b['kasir'] }}</p>
                                            @if ($s->petugas->isNotEmpty())
                                                <p class="text-[10px] text-slate-400 truncate max-w-[240px]" title="{{ $timText }}">Tim: {{ $timText }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 align-middle text-right">
                                    <p class="text-xs font-bold text-slate-700">{{ $rp($r['penjualan_po']) }}</p>
                                    <p class="text-[10px] text-slate-400">({{ $r['jumlah_po'] }})</p>
                                </td>
                                <td class="py-4 px-4 align-middle text-right">
                                    <p class="text-xs font-bold text-slate-700">{{ $rp($r['penjualan_pos']) }}</p>
                                    <p class="text-[10px] text-slate-400">({{ $r['jumlah_pos'] }})</p>
                                </td>
                                <td class="py-4 px-4 align-middle text-right">
                                    <span class="text-sm font-extrabold {{ $s->nama_shift === 'shift_1' ? 'text-[#700028]' : 'text-amber-700' }}">{{ $rp($r['penjualan']) }}</span>
                                </td>
                                <td class="py-4 px-4 align-middle text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full border text-[11px] font-bold px-2.5 py-1 {{ $b['status']['class'] }}">
                                        ✓ {{ $b['status']['label'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 align-middle text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('guru.shift.export', ['format' => 'pdf', 'minggu' => $s->tanggal->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY)->toDateString(), 'shift' => $filter]) }}" target="_blank"
                                            class="rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-[#700028] text-[11px] font-bold px-2.5 py-1.5 transition">PDF Mingguan</a>
                                        <a href="{{ route('guru.shift.export', ['format' => 'excel', 'id' => $s->id]) }}"
                                            class="rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-bold px-2.5 py-1.5 transition">Excel</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-14 text-center text-sm font-semibold text-slate-400">Belum ada catatan shift pada periode minggu ini.</td>
                            </tr>
                        @endforelse
                        <tr id="shiftFilterEmpty" class="hidden">
                            <td colspan="8" class="py-10 text-center text-sm font-semibold text-slate-400">Tidak ada shift yang cocok dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/70 flex items-center gap-3 text-xs text-slate-600">
                <span class="w-8 h-8 shrink-0 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center">🛡</span>
                <div>
                    <p class="font-bold text-slate-800">Catatan Penutupan Pembukuan Mingguan</p>
                    <p class="text-slate-500">Seluruh dana tunai harian disetorkan ke Bendahara Unit Produksi setiap pukul 17.00 WIB.</p>
                </div>
            </div>
        </section>

        <footer class="text-center text-[11px] text-slate-400 pt-2">
            © {{ now()->year }} Vocational Center SMK Wikrama Bogor • Sistem POS & Tata Kelola Keuangan Dapur Terpadu
        </footer>
    </main>
@endsection

@push('scripts')
    <script>
        const rows = [...document.querySelectorAll('[data-shift-row]')];
        document.getElementById('cariShift')?.addEventListener('input', e => {
            const q = e.target.value.trim().toLowerCase();
            let tampil = 0;
            rows.forEach(r => {
                const ok = r.dataset.search.includes(q);
                r.classList.toggle('hidden', !ok);
                if (ok) tampil++;
            });
            document.getElementById('shiftFilterEmpty')?.classList.toggle('hidden', tampil > 0 || rows.length === 0);
        });
    </script>
@endpush
