@extends('kasir.layout')

@section('title', 'Rekap Kasir & Tutup Shift')
@section('heading', 'Rekonsiliasi Kas Laci (End of Shift)')
@section('subheading', 'Rekap Kasir • hitung fisik uang laci lalu tutup shift untuk laporan guru/admin')

@section('actions')
    <span class="hidden md:inline-flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700">
        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 11h18" /></svg>
        {{ now()->translatedFormat('l, d F Y') }}
    </span>
    <a href="{{ route('kasir.kds') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">👨‍🍳 Cek Dapur</a>
@endsection

@php
    $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $chip = [
        100000 => ['100k', 'bg-red-50 text-red-700 border-red-200'],
        50000 => ['50k', 'bg-blue-50 text-blue-700 border-blue-200'],
        20000 => ['20k', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        10000 => ['10k', 'bg-violet-50 text-violet-700 border-violet-200'],
        5000 => ['5k', 'bg-amber-50 text-amber-700 border-amber-200'],
        2000 => ['2k', 'bg-slate-100 text-slate-600 border-slate-200'],
        1000 => ['1k', 'bg-yellow-50 text-yellow-700 border-yellow-200'],
    ];
@endphp

@section('content')
    <main class="px-4 lg:px-6 py-5 pb-12">
        @if ($activeShift)
            <form action="{{ route('kasir.shift.close', $activeShift->id) }}" method="POST" id="formTutup"
                class="grid grid-cols-1 xl:grid-cols-[1fr_330px] gap-5 items-start">
                @csrf

                <div class="space-y-5 min-w-0">
                    <!-- Ringkasan kas -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                            <div class="absolute -right-8 -top-8 w-24 h-24 rounded-full bg-slate-50"></div>
                            <p class="relative text-xs font-bold text-slate-700">1. Modal Kas Awal</p>
                            <p class="relative text-[11px] text-slate-400">Starting Cash Float (Laci Awal)</p>
                            <p class="relative mt-3 text-3xl font-extrabold text-slate-900 tracking-tight">{{ $rp($activeShift->saldo_awal) }}</p>
                            <p class="relative mt-2 text-[11px] font-semibold text-emerald-600">✓ Dibuka {{ $activeShift->dibuka_pada?->format('H.i') ?? '-' }} WIB{{ $activeShift->pembimbing ? ' • SPV ' . $activeShift->pembimbing : '' }}</p>
                        </div>
                        <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                            <div class="absolute -right-8 -top-8 w-24 h-24 rounded-full bg-maroon-soft"></div>
                            <p class="relative text-xs font-bold text-slate-700">2. Penjualan Tunai</p>
                            <p class="relative text-[11px] text-slate-400">Total Cash {{ \App\Models\Shift::LABEL[$activeShift->nama_shift] }} (Walk-in & PO)</p>
                            <p class="relative mt-3 text-3xl font-extrabold text-maroon tracking-tight">{{ $rp($rekap['penjualan']) }}</p>
                            <p class="relative mt-2 text-[11px] text-slate-500"><b class="text-slate-800">{{ $rekap['jumlah_pos'] }}</b> struk walk-in + <b class="text-slate-800">{{ $rekap['jumlah_po'] }}</b> tiket PO</p>
                        </div>
                        <div class="relative overflow-hidden rounded-2xl bg-maroon text-white shadow-lg shadow-maroon/25 p-5">
                            <div class="absolute -right-6 -bottom-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <p class="relative text-xs font-bold">3. TARGET KAS DI LACI</p>
                            <p class="relative text-[11px] text-white/70">Expected Cash in Drawer</p>
                            <p class="relative mt-3 text-3xl font-extrabold tracking-tight">{{ $rp($rekap['target_kas']) }}</p>
                            <p class="relative mt-2 text-[11px] text-white/70">(Modal Awal + Total Penjualan Tunai)</p>
                        </div>
                    </div>

                    @if ($rekap['belum_selesai'] > 0)
                        <div class="rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-sm font-semibold px-4 py-3">
                            ⚠ Masih ada {{ $rekap['belum_selesai'] }} pesanan shift ini yang belum selesai di dapur. <a href="{{ route('kasir.kds') }}" class="underline">Cek Kitchen Display</a> sebelum menutup shift.
                        </div>
                    @endif

                    <!-- Cash count -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm">
                        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 bg-slate-50/60 rounded-t-2xl">
                            <h2 class="flex items-center gap-2 text-base font-extrabold text-slate-900">
                                <svg class="w-5 h-5 text-maroon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M9 6h11M9 12h11M9 18h11M5 6v.01M5 12v.01M5 18v.01" /></svg>
                                Formulir Penghitungan Fisik Uang Laci (Cash Count)
                            </h2>
                            <p class="text-xs text-slate-500">Hitung dan masukkan lembar uang kertas dan keping koin fisik yang ada di baki kasir.</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <button type="button" id="resetHitung" class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-lg px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">↺ Reset Hitungan</button>
                            </div>
                        </div>

                        <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                            @foreach ([['PECAHAN KERTAS UTAMA', [100000, 50000, 20000, 10000], 'bg-maroon'], ['PECAHAN RECEH & KOIN', [5000, 2000, 1000], 'bg-orange-500']] as [$judul, $daftar, $warna])
                                <div class="space-y-3">
                                    <p class="flex items-center gap-2 text-[11px] font-bold tracking-wider text-slate-700"><span class="w-1 h-3.5 rounded {{ $warna }}"></span>{{ $judul }}</p>
                                    @foreach ($daftar as $nominal)
                                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5">
                                            <span class="w-12 shrink-0 text-center rounded-lg border text-xs font-extrabold py-1.5 {{ $chip[$nominal][1] }}">{{ $chip[$nominal][0] }}</span>
                                            <span class="min-w-0 flex-1 leading-tight">
                                                <span class="block text-xs font-bold text-slate-800">{{ $rp($nominal) }}</span>
                                                <span class="block text-[10px] text-slate-400">{{ $nominal >= 2000 ? 'Uang Kertas' : 'Kertas / Logam' }}</span>
                                            </span>
                                            <input type="number" min="0" name="pecahan[{{ $nominal }}]" data-nominal="{{ $nominal }}" value="{{ old('pecahan.' . $nominal, 0) }}"
                                                class="w-20 px-2 py-2 rounded-lg border border-slate-200 bg-white text-center text-sm font-bold focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon">
                                            <span class="text-[10px] text-slate-400 w-6">lbr</span>
                                            <span data-subtotal class="hidden sm:block w-24 text-right font-mono text-xs font-bold text-slate-700">Rp 0</span>
                                        </div>
                                    @endforeach
                                    @if ($loop->last)
                                        <div class="flex items-center gap-3 rounded-xl border border-dashed border-slate-300 bg-white px-3 py-2.5">
                                            <span class="w-12 shrink-0 text-center rounded-lg border text-xs font-extrabold py-1.5 bg-slate-100 text-slate-600 border-slate-200">&lt;1k</span>
                                            <span class="min-w-0 flex-1 leading-tight">
                                                <span class="block text-xs font-bold text-slate-800">Koin &lt; Rp 1.000</span>
                                                <span class="block text-[10px] text-slate-400">Isi total nominal (500 & 200)</span>
                                            </span>
                                            <input type="number" min="0" step="100" name="koin" data-koin value="{{ old('koin', 0) }}"
                                                class="w-24 px-2 py-2 rounded-lg border border-slate-200 bg-white text-center text-sm font-bold focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon">
                                            <span class="text-[10px] text-slate-400">total</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="px-5 sm:px-6 pb-6 pt-2 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <p class="text-xs font-bold text-slate-700">Total Saldo Kas Aktual Fisik (Actual Cash Counted)</p>
                                <div class="mt-2 flex items-center justify-between rounded-xl border-2 border-maroon/30 bg-white px-4 py-3">
                                    <span class="text-sm font-bold text-slate-500">Rp</span>
                                    <span id="kasAktual" class="text-3xl font-extrabold text-maroon tracking-tight">0</span>
                                </div>
                                <p class="mt-2 text-[11px] text-slate-500">🔒 Dihitung otomatis dari kalkulasi lembar & koin di atas.</p>
                            </div>
                            <div id="indikator" class="rounded-2xl border-2 p-4 flex items-center gap-4 transition">
                                <span id="indikatorIkon" class="w-12 h-12 shrink-0 rounded-full text-white text-xl font-bold flex items-center justify-center">✓</span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[10px] font-bold tracking-wider opacity-80">INDIKATOR SELISIH KAS</p>
                                    <p id="indikatorJudul" class="text-lg font-extrabold leading-tight">Selisih: Rp 0</p>
                                    <p id="indikatorDesc" class="text-[11px] opacity-80">Saldo fisik di laci cocok dengan catatan sistem.</p>
                                </div>
                                <span id="indikatorBadge" class="shrink-0 text-[10px] font-bold rounded-full px-2.5 py-1">MATCH</span>
                            </div>
                        </div>
                    </section>

                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6 space-y-4">
                        <div>
                            <label for="catatan_tutup" class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Serah Terima / Penjelasan Selisih <span class="font-medium text-slate-400">(opsional)</span></label>
                            <textarea id="catatan_tutup" name="catatan_tutup" rows="2" maxlength="1000" placeholder="Contoh: Selisih Rp 2.000 karena kembalian receh habis."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">{{ old('catatan_tutup') }}</textarea>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-xs text-slate-500">Setelah ditutup, rekap kasir & daftar petugas tersimpan dan tampil di <b>Laporan Shift</b> guru/admin.</p>
                            <button type="submit" class="shrink-0 inline-flex items-center justify-center gap-2 bg-maroon hover:bg-maroon-dark text-white text-sm font-bold rounded-xl px-6 py-3.5 shadow-lg shadow-maroon/20 transition active:scale-[0.98]">
                                🔒 Tutup Shift & Simpan Rekap
                            </button>
                        </div>
                    </section>
                </div>

                <!-- Panel kanan -->
                <aside class="space-y-5">
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                        <h3 class="text-base font-extrabold text-slate-900">Breakdown Menu Terlaris</h3>
                        <p class="text-[11px] text-slate-500">{{ \App\Models\Shift::LABEL[$activeShift->nama_shift] }} • {{ $rekap['jumlah_pos'] + $rekap['jumlah_po'] }} Total Pesanan</p>
                        <div class="mt-4 space-y-3">
                            @forelse ($rekap['terlaris'] as $i => $m)
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 shrink-0 rounded-lg bg-slate-100 text-sm font-extrabold text-slate-700 flex items-center justify-center">{{ $i + 1 }}</span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-bold text-slate-900 truncate">{{ $m['nama'] }}</span>
                                        <span class="block text-[10px] text-slate-500">{{ ucfirst($m['kategori']) }} • {{ $m['qty'] }} porsi</span>
                                    </span>
                                    <span class="text-right">
                                        <span class="block text-sm font-extrabold text-slate-900">{{ $rp($m['total']) }}</span>
                                        <span class="text-[9px] font-bold rounded bg-emerald-50 text-emerald-700 px-1.5 py-0.5">Tunai</span>
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500 text-center py-6">Belum ada penjualan di shift ini.</p>
                            @endforelse
                        </div>
                        <div class="mt-4 rounded-xl bg-slate-50 border border-slate-100 px-3 py-2.5 space-y-1 text-xs">
                            <div class="flex justify-between text-slate-500"><span>Walk-in POS</span><span class="font-bold text-slate-800">{{ $rp($rekap['penjualan_pos']) }}</span></div>
                            <div class="flex justify-between text-slate-500"><span>Tiket Pre-Order</span><span class="font-bold text-slate-800">{{ $rp($rekap['penjualan_po']) }}</span></div>
                            <div class="flex justify-between pt-1 border-t border-slate-200"><span class="font-bold text-slate-700">Total Revenue</span><span class="font-extrabold text-maroon">{{ $rp($rekap['penjualan']) }}</span></div>
                        </div>
                    </section>

                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                        <h3 class="text-base font-extrabold text-slate-900">Tim Petugas Bertugas</h3>
                        <p class="text-[11px] text-slate-500">{{ $activeShift->label }}</p>
                        <ol class="mt-4 relative border-l-2 border-slate-100 ml-3 space-y-4">
                            @foreach ($activeShift->petugas as $p)
                                <li class="pl-5 relative">
                                    <span class="absolute -left-[15px] top-0 w-7 h-7 rounded-full bg-maroon text-white text-[10px] font-bold flex items-center justify-center ring-4 ring-white">{{ $p->inisial }}</span>
                                    <p class="text-sm font-bold text-slate-900 leading-tight">{{ $p->nama }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $p->peran }}{{ $p->kelas ? ' • ' . $p->kelas : '' }}{{ $p->nis ? ' • NIS ' . $p->nis : '' }}</p>
                                </li>
                            @endforeach
                        </ol>
                        <p class="mt-4 rounded-lg bg-slate-50 border border-slate-100 text-[11px] text-slate-500 px-3 py-2">🛡 Pembimbing: <b class="text-slate-700">{{ $activeShift->pembimbing ?: '-' }}</b> • Dibuka {{ $activeShift->dibuka_pada?->format('H.i') }} WIB</p>
                    </section>
                </aside>
            </form>
        @elseif ($lastClosed)
            <!-- Rekap shift terakhir yang sudah ditutup -->
            <div class="max-w-5xl space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                    <div>
                        <p class="text-[11px] font-bold tracking-widest text-slate-400">REKAP KASIR TERAKHIR</p>
                        <h2 class="text-lg font-extrabold text-slate-900">{{ $lastClosed->label }} • {{ $lastClosed->tanggal?->translatedFormat('d F Y') }}</h2>
                        <p class="text-xs text-slate-500">Ditutup {{ $lastClosed->ditutup_pada?->format('H.i') ?? '-' }} WIB{{ $lastClosed->pembimbing ? ' • Pembimbing ' . $lastClosed->pembimbing : '' }}</p>
                    </div>
                    <a href="{{ route('kasir.shift.start') }}" class="shrink-0 inline-flex items-center justify-center gap-2 bg-maroon hover:bg-maroon-dark text-white text-sm font-bold rounded-xl px-5 py-3 shadow-lg shadow-maroon/20 transition">⏱ Buka Shift Baru</a>
                </div>

                @php $selisih = (int) $lastClosed->selisih; @endphp
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ([['Modal Kas Awal', $lastClosed->saldo_awal, 'text-slate-900'], ['Penjualan Tunai', $lastRekap['penjualan'], 'text-maroon'], ['Target Kas Laci', $lastRekap['target_kas'], 'text-slate-900'], ['Kas Aktual Fisik', $lastClosed->kas_aktual, 'text-slate-900']] as [$label, $nilai, $warna])
                        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
                            <p class="text-[11px] font-bold text-slate-500">{{ $label }}</p>
                            <p class="mt-1 text-xl font-extrabold {{ $warna }}">{{ $rp($nilai) }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="rounded-2xl border-2 p-4 flex items-center gap-3 {{ $selisih === 0 ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($selisih > 0 ? 'border-amber-200 bg-amber-50 text-amber-800' : 'border-red-200 bg-red-50 text-red-700') }}">
                    <span class="text-2xl">{{ $selisih === 0 ? '✅' : '⚠️' }}</span>
                    <p class="text-sm font-bold">Selisih kas: {{ $selisih > 0 ? '+' : '' }}{{ $rp($selisih) }} • {{ $selisih === 0 ? 'Laci Kas Sesuai (Match 100%)' : ($selisih > 0 ? 'Kas Lebih' : 'Kas Kurang') }}{{ $lastClosed->catatan_tutup ? ' — ' . $lastClosed->catatan_tutup : '' }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                        <h3 class="font-extrabold text-slate-900 mb-3">Petugas Bertugas</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($lastClosed->petugas as $p)
                                <span class="inline-flex items-center gap-2 rounded-full bg-slate-50 border border-slate-200 pl-1 pr-3 py-1">
                                    <span class="w-6 h-6 rounded-full bg-maroon text-white text-[9px] font-bold flex items-center justify-center">{{ $p->inisial }}</span>
                                    <span class="text-xs font-bold text-slate-800">{{ $p->nama }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $p->peran }}</span>
                                </span>
                            @endforeach
                        </div>
                    </section>
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                        <h3 class="font-extrabold text-slate-900 mb-3">Menu Terlaris</h3>
                        @forelse ($lastRekap['terlaris'] as $i => $m)
                            <div class="flex justify-between text-sm py-1"><span class="text-slate-700">{{ $i + 1 }}. {{ $m['nama'] }} <span class="text-xs text-slate-400">({{ $m['qty'] }})</span></span><span class="font-bold">{{ $rp($m['total']) }}</span></div>
                        @empty
                            <p class="text-sm text-slate-500">Tidak ada penjualan.</p>
                        @endforelse
                    </section>
                </div>
            </div>
        @else
            <div class="max-w-lg mx-auto mt-10 rounded-2xl border-2 border-dashed border-slate-200 bg-white text-center px-6 py-14">
                <p class="text-4xl mb-3">🗂️</p>
                <h2 class="text-lg font-extrabold text-slate-900">Belum ada shift</h2>
                <p class="text-sm text-slate-500 mt-1">Isi formulir petugas jaga untuk membuka shift kasir pertama.</p>
                <a href="{{ route('kasir.shift.start') }}" class="mt-5 inline-flex bg-maroon hover:bg-maroon-dark text-white text-sm font-bold rounded-xl px-5 py-3 transition">Buka Shift Baru</a>
            </div>
        @endif
    </main>
@endsection

@if ($activeShift)
    @push('scripts')
        <script>
            const TARGET = {{ (int) $rekap['target_kas'] }};
            const form = document.getElementById('formTutup');
            const inputs = [...form.querySelectorAll('[data-nominal]')];
            const koin = form.querySelector('[data-koin]');

            function hitungKas() {
                let total = Number(koin.value || 0);
                inputs.forEach(i => {
                    const sub = Number(i.dataset.nominal) * Number(i.value || 0);
                    total += sub;
                    const label = i.parentElement.querySelector('[data-subtotal]');
                    if (label) label.textContent = rupiah(sub);
                });
                document.getElementById('kasAktual').textContent = total.toLocaleString('id-ID');

                const selisih = total - TARGET;
                const tema = selisih === 0
                    ? ['border-emerald-300 bg-emerald-50 text-emerald-800', 'bg-emerald-500', 'MATCH', '✓', 'Saldo fisik di laci cocok dengan catatan sistem.', '(Sempurna / Match 100%)']
                    : selisih > 0
                        ? ['border-amber-300 bg-amber-50 text-amber-800', 'bg-amber-500', 'LEBIH', '!', 'Uang fisik lebih banyak dari catatan sistem.', '(Kas Lebih)']
                        : ['border-red-300 bg-red-50 text-red-700', 'bg-red-500', 'KURANG', '!', 'Uang fisik kurang dari target kas laci.', '(Kas Kurang)'];
                document.getElementById('indikator').className = 'rounded-2xl border-2 p-4 flex items-center gap-4 transition ' + tema[0];
                document.getElementById('indikatorIkon').className = 'w-12 h-12 shrink-0 rounded-full text-white text-xl font-bold flex items-center justify-center ' + tema[1];
                document.getElementById('indikatorIkon').textContent = tema[3];
                document.getElementById('indikatorBadge').textContent = tema[2];
                document.getElementById('indikatorBadge').className = 'shrink-0 text-[10px] font-bold rounded-full px-2.5 py-1 bg-white/70';
                document.getElementById('indikatorJudul').textContent = 'Selisih: ' + (selisih > 0 ? '+' : selisih < 0 ? '-' : '') + rupiah(Math.abs(selisih)) + ' ' + tema[5];
                document.getElementById('indikatorDesc').textContent = tema[4];
                return selisih;
            }

            form.addEventListener('input', hitungKas);
            document.getElementById('resetHitung').addEventListener('click', () => { inputs.forEach(i => i.value = 0); koin.value = 0; hitungKas(); });
            form.addEventListener('submit', e => {
                const selisih = hitungKas();
                const pesan = selisih === 0
                    ? 'Kas laci MATCH. Tutup shift sekarang?'
                    : 'Terdapat selisih kas ' + rupiah(selisih) + '. Tetap tutup shift dan simpan rekap?';
                if (!confirm(pesan)) e.preventDefault();
            });
            hitungKas();
        </script>
    @endpush
@endif
