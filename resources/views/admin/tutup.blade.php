@extends('admin.layout')

@section('title', 'Tutup Tugas & Rekap Shift')
@section('heading', 'Tutup Tugas & Rekap Shift Hari Ini')
@section('subheading', 'Tutup shift saat tugas hari ini selesai agar pendapatan dan daftar petugas langsung terekap di Admin Guru.')

@section('actions')
    <a href="{{ route('admin.menu.index') }}" class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-2 transition">
        ← Kembali ke Manajemen Menu
    </a>
@endsection

@section('content')
    @php
        $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    @endphp

    <main class="px-4 lg:px-8 py-6 pb-12 space-y-6 max-w-5xl">

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm font-semibold px-4 py-3">✓ {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm font-semibold px-4 py-3">{{ session('error') }}</div>
        @endif

        @if ($activeShift)
            <form action="{{ route('admin.tutup.store') }}" method="POST" onsubmit="return confirm('Tutup tugas shift ini sekarang? Pendapatan & daftar petugas akan langsung terekap ke Admin Guru.')" class="space-y-5">
                @csrf

                <!-- Ringkasan Pendapatan Shift Ini -->
                <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                        <p class="text-xs font-bold text-slate-500">Shift & Tanggal</p>
                        <p class="mt-2 text-lg font-extrabold text-slate-900">{{ \App\Models\Shift::LABEL[$activeShift->nama_shift] ?? $activeShift->nama_shift }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $activeShift->tanggal?->translatedFormat('l, d M Y') }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                        <p class="text-xs font-bold text-slate-500">Modal Kas Awal</p>
                        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $rp($activeShift->saldo_awal) }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">Dibuka {{ $activeShift->dibuka_pada?->format('H:i') ?? '-' }} WIB</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                        <p class="text-xs font-bold text-slate-500">Pendapatan Hari Ini</p>
                        <p class="mt-2 text-2xl font-extrabold text-[#700028]">{{ $rp($rekap['penjualan']) }}</p>
                        <p class="mt-1 text-[11px] text-slate-500">{{ $rekap['jumlah_pos'] }} Walk-in POS + {{ $rekap['jumlah_po'] }} PO</p>
                    </div>
                    <div class="rounded-2xl bg-[#700028] text-white shadow-lg shadow-pink-900/20 p-5">
                        <p class="text-xs font-bold text-white/80">Target Kas di Laci</p>
                        <p class="mt-2 text-2xl font-extrabold">{{ $rp($rekap['target_kas']) }}</p>
                        <p class="mt-1 text-[11px] text-white/75">Modal Awal + Pendapatan</p>
                    </div>
                </section>

                @if ($rekap['belum_selesai'] > 0)
                    <div class="rounded-xl border border-amber-200 bg-amber-50 text-amber-800 text-sm font-semibold px-4 py-3">
                        ⚠ Masih ada {{ $rekap['belum_selesai'] }} pesanan yang belum diselesaikan di <a href="{{ route('kasir.kds') }}" class="underline">Kitchen Display</a>.
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 items-start">
                    <!-- Siapa saja yang shift pada hari itu -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900">Petugas Shift Hari Ini</h2>
                                <p class="text-xs text-slate-500">Daftar siswa & admin yang bertugas pada shift ini.</p>
                            </div>
                            <span class="text-[11px] font-bold bg-slate-100 text-slate-600 rounded-full px-2.5 py-1">{{ $activeShift->petugas->count() }} Orang</span>
                        </div>
                        <div class="space-y-2.5">
                            @forelse ($activeShift->petugas as $p)
                                <div class="flex items-center gap-3 rounded-xl bg-slate-50 border border-slate-100 px-3.5 py-2.5">
                                    <span class="w-9 h-9 shrink-0 rounded-full bg-[#700028] text-white text-xs font-bold flex items-center justify-center">{{ $p->inisial }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-bold text-slate-900 truncate">{{ $p->nama }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ $p->kelas ?: '-' }}{{ $p->nis ? ' • NIS ' . $p->nis : '' }}</p>
                                    </div>
                                    <span class="shrink-0 text-[10px] font-bold rounded-lg bg-white border border-slate-200 text-[#700028] px-2.5 py-1">{{ $p->peran }}</span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400">Belum ada petugas tercatat.</p>
                            @endforelse
                        </div>
                    </section>

                    <!-- Konfirmasi Tutup Shift -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Konfirmasi Tutup Tugas</h2>
                            <p class="text-xs text-slate-500">Periksa jumlah kas fisik sebelum menutup shift hari ini.</p>
                        </div>
                        <div>
                            <label for="kas_aktual" class="block text-xs font-bold text-slate-700 mb-1.5">Total Kas Fisik di Laci (Rp)</label>
                            <input id="kas_aktual" name="kas_aktual" type="number" min="0" value="{{ old('kas_aktual', $rekap['target_kas']) }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-base font-extrabold text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">
                        </div>
                        <div>
                            <label for="catatan_tutup" class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Serah Terima <span class="font-medium text-slate-400">(opsional)</span></label>
                            <textarea id="catatan_tutup" name="catatan_tutup" rows="2" maxlength="1000" placeholder="Contoh: Tugas hari ini selesai, uang kas disetor ke bendahara."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">{{ old('catatan_tutup') }}</textarea>
                        </div>
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 bg-[#700028] hover:bg-[#52001d] text-white text-sm font-bold rounded-xl py-3.5 shadow-lg shadow-pink-900/20 transition active:scale-[0.99]">
                            🔒 Tutup Tugas & Rekap ke Admin Guru
                        </button>
                    </section>
                </div>
            </form>
        @else
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Tidak ada shift yang sedang aktif</h2>
                    <p class="text-xs text-slate-500 mt-1">Buka shift baru jika ingin memulai operasional hari ini atau pergantian jaga.</p>
                </div>
                <a href="{{ route('admin.mulai') }}" class="shrink-0 inline-flex items-center justify-center bg-[#700028] hover:bg-[#52001d] text-white text-xs font-bold rounded-xl px-5 py-3 transition">
                    + Buka Shift Baru
                </a>
            </div>
        @endif

        <!-- Rekap Shift yang Sudah Ditutup Hari Ini -->
        @if ($riwayatHariIni->isNotEmpty())
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Rekap Shift Ditutup Hari Ini ({{ today()->translatedFormat('d M Y') }})</h3>
                    <p class="text-xs text-slate-500">Data berikut sudah otomatis masuk ke Dashboard & Laporan Mingguan Admin Guru.</p>
                </div>
                <div class="space-y-3">
                    @foreach ($riwayatHariIni as $s)
                        @php $r = $s->rekap(); @endphp
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50 p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-900">{{ \App\Models\Shift::LABEL[$s->nama_shift] ?? $s->nama_shift }}</span>
                                    <span class="text-[10px] font-bold rounded-full bg-emerald-100 text-emerald-700 px-2.5 py-0.5">✓ Selesai & Terekap</span>
                                    <span class="text-[11px] text-slate-400">Ditutup {{ $s->ditutup_pada?->format('H:i') ?? '-' }} WIB</span>
                                </div>
                                <p class="text-xs text-slate-600">
                                    <b>Petugas Hari Ini:</b> {{ $s->petugas->map(fn ($p) => $p->nama . ' (' . $p->peran . ')')->implode(', ') ?: '-' }}
                                </p>
                            </div>
                            <div class="flex items-center gap-4 shrink-0">
                                <div class="text-right">
                                    <p class="text-[10px] font-semibold text-slate-500">Pendapatan Hari Ini</p>
                                    <p class="text-lg font-extrabold text-[#700028]">{{ $rp($r['penjualan']) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] font-semibold text-slate-500">Kas Aktual</p>
                                    <p class="text-sm font-bold text-slate-900">{{ $rp($s->kas_aktual) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endsection
