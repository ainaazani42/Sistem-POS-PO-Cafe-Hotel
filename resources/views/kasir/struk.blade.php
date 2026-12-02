<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk {{ $order->kode_trks }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; font-family: 'Courier New', monospace; color: #0f172a; font-size: 12px; }
        .struk { width: 76mm; margin: 16px auto; background: #fff; padding: 14px 12px; box-shadow: 0 4px 20px rgba(15, 23, 42, .08); }
        .tengah { text-align: center; }
        .baris { display: flex; justify-content: space-between; gap: 8px; }
        .garis { border-top: 1px dashed #94a3b8; margin: 8px 0; }
        .tebal { font-weight: 700; }
        h1 { font-size: 15px; margin: 0; letter-spacing: .5px; }
        .kecil { font-size: 10px; color: #475569; }
        .total { font-size: 15px; }
        .aksi { text-align: center; margin: 12px 0 24px; font-family: sans-serif; }
        .aksi button, .aksi a { display: inline-block; margin: 0 4px; padding: 8px 16px; border-radius: 10px; border: 0; background: #700028; color: #fff; font-weight: 700; font-size: 12px; cursor: pointer; text-decoration: none; }
        .aksi a { background: #e2e8f0; color: #334155; }
        @media print { body { background: #fff; } .struk { margin: 0; box-shadow: none; width: 100%; } .aksi { display: none; } @page { margin: 0; size: 80mm auto; } }
    </style>
</head>

<body>
    @php
        $kasir = $order->shift?->petugas->firstWhere('peran', 'Kasir') ?? $order->shift?->petugas->first();
        $rp = fn ($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    @endphp
    <div class="struk">
        <div class="tengah">
            <h1>WIKRAMA CAFE HOTEL</h1>
            <div class="kecil">Teaching Factory SMK Wikrama Bogor</div>
            <div class="kecil">Jl. Raya Wangun, Sindangsari, Bogor</div>
        </div>
        <div class="garis"></div>
        <div class="baris"><span>No. Antrian</span><span class="tebal">A{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span></div>
        <div class="baris"><span>Kode</span><span>{{ $order->kode_trks }}</span></div>
        <div class="baris"><span>Tanggal</span><span>{{ $order->created_at?->format('d/m/Y H:i') }}</span></div>
        <div class="baris"><span>Kasir</span><span>{{ $kasir?->nama ?? '-' }}</span></div>
        <div class="baris"><span>Shift</span><span>{{ \App\Models\Shift::LABEL[$order->shift?->nama_shift] ?? '-' }}</span></div>
        <div class="baris"><span>Pelanggan</span><span>{{ $order->nama_pelanggan }}</span></div>
        <div class="baris"><span>Layanan</span><span>{{ $order->jam_pengambilan }}</span></div>
        <div class="garis"></div>
        @foreach ($order->orderItems as $item)
            <div class="tebal">{{ $item->menu?->nama_menu ?? 'Menu' }}</div>
            <div class="baris"><span>{{ $item->qty }} x {{ number_format($item->harga_satuan, 0, ',', '.') }}</span><span>{{ $rp($item->subtotal) }}</span></div>
        @endforeach
        @if ($order->catatan)
            <div class="kecil" style="margin-top:4px">Catatan: {{ $order->catatan }}</div>
        @endif
        <div class="garis"></div>
        <div class="baris"><span>Subtotal</span><span>{{ $rp($order->subtotal) }}</span></div>
        @if ($order->biaya_admin > 0)
            <div class="baris"><span>Biaya Packaging</span><span>{{ $rp($order->biaya_admin) }}</span></div>
        @endif
        <div class="baris tebal total"><span>TOTAL</span><span>{{ $rp($order->grand_total) }}</span></div>
        <div class="baris"><span>Tunai</span><span>{{ $rp($order->uang_diterima ?? $order->grand_total) }}</span></div>
        <div class="baris"><span>Kembalian</span><span>{{ $rp($order->kembalian ?? 0) }}</span></div>
        <div class="garis"></div>
        <div class="tengah kecil">Terima kasih telah mendukung<br>produk siswa TEFA Wikrama 🙏</div>
    </div>
    <div class="aksi">
        <button type="button" onclick="window.print()">🖨 Cetak Struk</button>
        <a href="{{ route('kasir.pos') }}">Kembali ke Kasir</a>
    </div>
    <script>window.addEventListener('load', () => setTimeout(() => window.print(), 300));</script>
</body>

</html>
