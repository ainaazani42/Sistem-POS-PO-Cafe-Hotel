<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    public const LABEL = [
        'shift_1' => 'Shift 1 Pagi',
        'shift_2' => 'Shift 2 Siang',
    ];

    public const JAM = [
        'shift_1' => '07.00 - 14.00',
        'shift_2' => '14.00 - 17.00',
    ];

    public const PERAN = [
        'Kasir',
        'Barista',
        'Dapur / Kitchen',
        'Pelayan / Runner',
        'Supervisor Siswa',
    ];
   //hitung fisik uang
    public const PECAHAN = [100000, 50000, 20000, 10000, 5000, 2000, 1000];
     
    //kolom yang boleh diisi secara barengan dari Shift::create()
    protected $fillable = [
        'user_id',
        'nama_shift',
        'pembimbing',
        'tanggal',
        'saldo_awal',
        'total_pendapatan',
        'status_shift',
        'dibuka_pada',
        'ditutup_pada',
        'kas_aktual',
        'selisih',
        'rincian_pecahan',
        'catatan_tutup',
    ];
    //konversi tipe data ke databse
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'dibuka_pada' => 'datetime',
            'ditutup_pada' => 'datetime',
            'rincian_pecahan' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
     //satu shift memiliki banyak order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function petugas()
    {
        return $this->hasMany(ShiftPetugas::class);
    }
     //mengambil 1 shift terbaru yang masih dibuka
    public static function active(): ?self
    {
        return static::with('petugas', 'user')->where('status_shift', 'open')->latest('id')->first();
    }
    //untuk menggabungkan label dan jam shift secara otomatis.
    public function getLabelAttribute(): string
    {
        return (self::LABEL[$this->nama_shift] ?? $this->nama_shift).' ('.(self::JAM[$this->nama_shift] ?? '-').')';
    }

    /**
     * Ringkasan penjualan shift: transaksi POS walk-in + tiket PO yang diserahkan di shift ini.
     */
    public function rekap(): array
    {
        $orders = $this->orders()->with('orderItems.menu')->where('status', '!=', 'canceled')->get();
       //Pisahkan koleksi order berdasarkan tipe pesanan:
        $pos = $orders->where('tipe_pesanan', 'pos_live');
        $po = $orders->where('tipe_pesanan', 'pre_order');
        //penghitungan total seluruh pendapatan
        $penjualan = (int) $orders->sum('grand_total');

        $terlaris = $orders->flatMap->orderItems
            ->groupBy('menu_id')
            ->map(fn ($items): array => [
                'nama' => $items->first()->menu?->nama_menu ?? 'Menu terhapus',
                'kategori' => $items->first()->menu?->kategori ?? '-',
                'qty' => (int) $items->sum('qty'),
                'total' => (int) $items->sum('subtotal'),
            ])
            ->sortByDesc('total')
            ->take(5)
            ->values()
            ->all();
            //// Kembalikan semua data rekap dalam bentuk array terstruktur
        return [
            'jumlah_pos' => $pos->count(),
            'jumlah_po' => $po->count(),
            'penjualan_pos' => (int) $pos->sum('grand_total'),
            'penjualan_po' => (int) $po->sum('grand_total'),
            'penjualan' => $penjualan,
            'target_kas' => (int) $this->saldo_awal + $penjualan,
            'terlaris' => $terlaris,
            'belum_selesai' => $this->orders()->whereIn('status', ['pending', 'accepted', 'preparing', 'ready'])->count(),
        ];
    }
}
