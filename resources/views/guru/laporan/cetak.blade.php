<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $namaFile }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 20px; font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif; color: #0f172a; background: #f8fafc; font-size: 12px; }
        .wrap { max-width: 1120px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 2px 12px rgba(15, 23, 42, .06); }
        .no-print { max-width: 1120px; margin: 0 auto 14px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 10px; font-size: 12px; font-weight: 700; text-decoration: none; border: 0; cursor: pointer; }
        .btn-primary { background: #700028; color: #fff; }
        .btn-back { background: #e2e8f0; color: #334155; }
        .header { border-bottom: 3px solid #700028; padding-bottom: 12px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; }
        .header h1 { margin: 0; font-size: 18px; color: #700028; }
        .header p { margin: 4px 0 0; color: #475569; font-size: 11px; }
        .meta { text-align: right; font-size: 11px; color: #64748b; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 16px; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; background: #f8fafc; }
        .card span { display: block; font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; }
        .card strong { display: block; margin-top: 4px; font-size: 15px; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; vertical-align: top; }
        th { background: #700028; color: #fff; font-weight: 700; text-align: left; }
        .right { text-align: right; }
        tfoot td { background: #f1f5f9; font-weight: 800; }
        .extra { margin-top: 18px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .box { border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; }
        .box h3 { margin: 0 0 8px; font-size: 12px; color: #700028; }
        .row-kv { display: flex; justify-content: space-between; padding: 2px 0; font-size: 11px; }
        .ttd { margin-top: 28px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 40px; text-align: center; font-size: 11px; }
        .ttd-line { margin-top: 56px; border-top: 1px solid #475569; display: inline-block; min-width: 200px; padding-top: 4px; font-weight: 700; }
        @media print {
            body { background: #fff; padding: 0; }
            .wrap { box-shadow: none; padding: 0; max-width: 100%; }
            .no-print { display: none; }
            @page { size: A4 landscape; margin: 12mm; }
        }
    </style>
</head>

<body>
    @php
        $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
        $tunggalShift = $tunggal ? $baris->first()['shift'] : null;
        $tunggalRekap = $tunggal ? $baris->first()['rekap'] : null;
    @endphp

    <div class="no-print">
        <a href="{{ route('guru.shift.report', ['minggu' => $mulai->toDateString(), 'shift' => $filter]) }}" class="btn btn-back">← Kembali ke Laporan Shift</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">🖨 Simpan sebagai PDF / Cetak</button>
    </div>

    <div class="wrap">
        <div class="header">
            <div>
                <h1>WIKRAMA CAFE HOTEL — {{ $tunggalShift ? 'Laporan Keuangan Shift' : 'Laporan Keuangan Per Minggu' }}</h1>
                <p>
                    @if ($tunggalShift)
                        {{ \App\Models\Shift::LABEL[$tunggalShift->nama_shift] ?? $tunggalShift->nama_shift }} • {{ $tunggalShift->tanggal->translatedFormat('l, d F Y') }}
                    @else
                        Periode Mingguan: {{ $mulai->translatedFormat('d M Y') }} – {{ $selesai->translatedFormat('d M Y') }} • {{ $filter === 'semua' ? 'Semua Shift (Pagi & Siang)' : (\App\Models\Shift::LABEL[$filter] ?? $filter) }}
                    @endif
                </p>
            </div>
            <div class="meta">
                <div>SMK Wikrama Bogor Vocational Center</div>
                <div>Dicetak: {{ now()->translatedFormat('d M Y H:i') }} WIB</div>
            </div>
        </div>

        <div class="summary">
            <div class="card"><span>Total Omset Tunai</span><strong style="color:#700028">{{ $rp($total) }}</strong></div>
            <div class="card"><span>Omset Shift 1 (Pagi)</span><strong>{{ $rp($perShift['shift_1']['omset']) }}</strong></div>
            <div class="card"><span>Omset Shift 2 (Siang)</span><strong>{{ $rp($perShift['shift_2']['omset']) }}</strong></div>
            <div class="card"><span>Total Struk / Tiket</span><strong>{{ $struk }} Transaksi</strong></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Shift</th>
                    <th>Siswa Bertugas</th>
                    <th class="right">PO Siswa</th>
                    <th class="right">Walk-in POS</th>
                    <th class="right">Total Tunai</th>
                    <th class="right">Modal Awal</th>
                    <th class="right">Target Kas</th>
                    <th class="right">Kas Aktual</th>
                    <th class="right">Selisih</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($baris as $b)
                    @php
                        $s = $b['shift'];
                        $r = $b['rekap'];
                        $tutup = $s->status_shift === 'closed';
                    @endphp
                    <tr>
                        <td>{{ $s->tanggal->translatedFormat('D, d M Y') }}</td>
                        <td>{{ \App\Models\Shift::LABEL[$s->nama_shift] ?? $s->nama_shift }}</td>
                        <td>
                            @forelse ($s->petugas as $p)
                                <div>{{ $p->nama }} — {{ $p->peran }}{{ $p->kelas ? ' (' . $p->kelas . ')' : '' }}</div>
                            @empty
                                <div>-</div>
                            @endforelse
                        </td>
                        <td class="right">{{ $rp($r['penjualan_po']) }} ({{ $r['jumlah_po'] }})</td>
                        <td class="right">{{ $rp($r['penjualan_pos']) }} ({{ $r['jumlah_pos'] }})</td>
                        <td class="right"><strong>{{ $rp($r['penjualan']) }}</strong></td>
                        <td class="right">{{ $rp($s->saldo_awal) }}</td>
                        <td class="right">{{ $rp($r['target_kas']) }}</td>
                        <td class="right">{{ $tutup ? $rp($s->kas_aktual) : '—' }}</td>
                        <td class="right">{{ $tutup ? $rp($s->selisih) : '—' }}</td>
                        <td>{{ $b['status']['label'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align:center; padding:18px; color:#64748b;">Tidak ada data shift pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">TOTAL</td>
                    <td class="right">{{ $rp($baris->sum('rekap.penjualan_po')) }} ({{ $baris->sum('rekap.jumlah_po') }})</td>
                    <td class="right">{{ $rp($baris->sum('rekap.penjualan_pos')) }} ({{ $baris->sum('rekap.jumlah_pos') }})</td>
                    <td class="right">{{ $rp($total) }}</td>
                    <td class="right">{{ $rp($baris->sum('shift.saldo_awal')) }}</td>
                    <td class="right">{{ $rp($baris->sum('rekap.target_kas')) }}</td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        </table>

        @if ($tunggalShift)
            <div class="extra">
                <div class="box">
                    <h3>Info Operasional Shift</h3>
                    <div class="row-kv"><span>Guru Pembimbing</span><strong>{{ $tunggalShift->pembimbing ?: '-' }}</strong></div>
                    <div class="row-kv"><span>Jam Buka</span><strong>{{ $tunggalShift->dibuka_pada?->format('H:i') ?? '-' }} WIB</strong></div>
                    <div class="row-kv"><span>Jam Tutup</span><strong>{{ $tunggalShift->ditutup_pada?->format('H:i') ?? '-' }} WIB</strong></div>
                    <div style="margin-top:8px; font-size:11px;"><strong>Catatan Tutup:</strong><br>{{ $tunggalShift->catatan_tutup ?: '-' }}</div>
                </div>

                <div class="box">
                    <h3>Rincian Pecahan Laci</h3>
                    @if ($tunggalShift->rincian_pecahan)
                        @foreach ($tunggalShift->rincian_pecahan as $nominal => $lembar)
                            <div class="row-kv">
                                <span>{{ $nominal === 'koin' ? 'Koin < Rp 1.000' : $rp($nominal) . ' × ' . $lembar }}</span>
                                <strong>{{ $rp($nominal === 'koin' ? $lembar : (int) $nominal * (int) $lembar) }}</strong>
                            </div>
                        @endforeach
                    @else
                        <p style="margin:0; color:#64748b;">Belum ada rincian hitung fisik (shift masih aktif).</p>
                    @endif
                </div>

                <div class="box">
                    <h3>Menu Terlaris Shift</h3>
                    @forelse ($tunggalRekap['terlaris'] as $i => $m)
                        <div class="row-kv"><span>{{ $i + 1 }}. {{ $m['nama'] }} ({{ $m['qty'] }})</span><strong>{{ $rp($m['total']) }}</strong></div>
                    @empty
                        <p style="margin:0; color:#64748b;">Tidak ada penjualan menu.</p>
                    @endforelse
                </div>
            </div>

            <div class="ttd">
                <div>
                    <div>Mengetahui,</div>
                    <div><strong>Guru Pembimbing</strong></div>
                    <div class="ttd-line">{{ $tunggalShift->pembimbing ?: '________________________' }}</div>
                </div>
                <div>
                    <div>Dilaporkan oleh,</div>
                    <div><strong>Petugas Kasir</strong></div>
                    <div class="ttd-line">{{ $baris->first()['kasir'] }}</div>
                </div>
            </div>
        @else
            <div class="ttd">
                <div>
                    <div>Mengetahui,</div>
                    <div><strong>KAPROG</strong></div>
                    <div class="ttd-line">{{ auth()->user()?->name ?? 'MR.MIRZA' }}</div>
                </div>
                <div>
                    <div>Diterima oleh,</div>
                    <div><strong>Bendahara Unit Produksi</strong></div>
                    <div class="ttd-line">________________________</div>
                </div>
            </div>
        @endif
    </div>

    <script>
        window.addEventListener('load', () => setTimeout(() => window.print(), 400));
    </script>
</body>

</html>
