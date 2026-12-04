<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shift;
use Illuminate\Http\Request;
//kitchen display
class KitchenController extends Controller
{
    // Alur status pesanan di dapur
    public const ALUR = [
        'pending' => 'accepted',
        'accepted' => 'preparing',
        'preparing' => 'ready',
        'ready' => 'completed',
    ];
    
    //ngambil serluruh pesanan aktif
    public function index()
    {
        $orders = Order::with(['orderItems.menu', 'user'])
            ->whereIn('status', array_keys(self::ALUR))
            ->oldest()
            ->get();

        $kolom = collect([
            'pending' => ['judul' => 'Pesanan Masuk', 'aksi' => 'Terima (Accept)'],
            'accepted' => ['judul' => 'Diterima', 'aksi' => 'Mulai Masak'],
            'preparing' => ['judul' => 'Sedang Dimasak', 'aksi' => 'Siap (Ready)'],
            'ready' => ['judul' => 'Siap Diambil', 'aksi' => 'Selesai / Diserahkan'],
        ])->map(fn (array $k, string $status): array => [
            ...$k,
            'status' => $status,
            'next' => self::ALUR[$status],
            'orders' => $orders->where('status', $status)->map(fn (Order $order): array => $this->summary($order))->values()->all(),
        ])->values()->all();

        $selesaiHariIni = Order::where('status', 'completed')->whereDate('updated_at', today())->count();

        return view('kasir.dapur', compact('kolom', 'selesaiHariIni'));
    }
    
    //memvalidasi perpindahan status
    public function updateStatus(Request $request, Order $order)
    {
        $status = $request->validate([
            'status' => ['required', 'in:accepted,preparing,ready,completed,canceled'],
        ])['status'];
     //jika cancel harus pending, jika tidak cancel harus sesuai alur
        $boleh = $status === 'canceled'
            ? $order->status === 'pending'
            : (self::ALUR[$order->status] ?? null) === $status;

        if (! $boleh) {
            return back()->with('error', 'Perubahan status tidak valid untuk pesanan '.$order->kode_trks.'.');
        }

        $order->status = $status;

        // Tiket PO dihitung ke kas shift yang sedang aktif saat diserahkan & dibayar
        if ($status === 'completed' && ! $order->shift_id) {
            $order->shift_id = Shift::active()?->id;
        }

        $order->save();

        return back()->with('success', 'Status '.$order->kode_trks.' diperbarui.');
    }
     
    //ringkasan pesanan untuk dapur
    private function summary(Order $order): array
    {
        $info = collect([
            $order->user?->kelas ? 'Kelas: '.$order->user->kelas : null,
            $order->user?->nis ? 'NIS '.$order->user->nis : null,
            ! $order->user?->nis && $order->no_whatsapp ? 'WA '.$order->no_whatsapp : null,
        ])->filter()->implode(' • ');

        return [
            'id' => $order->id,
            'kode' => $order->kode_trks,
            'antrian' => 'A'.str_pad((string) $order->id, 3, '0', STR_PAD_LEFT),
            'tipe' => $order->tipe_pesanan === 'pos_live' ? 'pos' : 'po',
            'nama' => $order->nama_pelanggan ?: 'Pelanggan',
            'info' => $info,
            'slot' => $order->jam_pengambilan ?: '-',
            'catatan' => $order->catatan,
            'total' => (int) $order->grand_total,
            'lunas' => $order->tipe_pesanan === 'pos_live',
            'menit' => (int) ($order->created_at?->diffInMinutes(now()) ?? 0),
            'jam' => $order->created_at?->format('H:i') ?? '-',
            'items' => $order->orderItems->map(fn (OrderItem $item): array => [
                'nama' => $item->menu?->nama_menu ?? 'Menu',
                'qty' => $item->qty,
                'subtotal' => (int) $item->subtotal,
            ])->all(),
        ];
    }
}
