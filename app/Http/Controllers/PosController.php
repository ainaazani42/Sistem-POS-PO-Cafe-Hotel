<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
//kasir live
class PosController extends Controller
{
    public function index()
    {
        $activeShift = Shift::active();
        if (! $activeShift) {
            return redirect()->route('kasir.shift.start')->with('error', 'Isi formulir petugas & buka shift terlebih dahulu.');
        }

        // mengambil menu yang diset Aktif sama Admin hari ini
        $menus = Menu::where('is_active', true)->orderBy('kategori')->orderBy('nama_menu')->get();
        $nextNo = (int) Order::max('id') + 1;

        return view('kasir.pos', [
            'menus' => $menus,
            'menuData' => $menus->mapWithKeys(fn ($m) => [$m->id => ['id' => $m->id, 'nama' => $m->nama_menu, 'harga' => (int) $m->harga, 'kategori' => $m->kategori]]),
            'activeShift' => $activeShift,
            'nextNo' => $nextNo,
        ]);
    }
      //proses pembayaran
    public function store(Request $request) // menyaring data yang ingin di kirim
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:99'],
            'nama_pelanggan' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'uang_diterima' => ['required', 'integer', 'min:0'],
        ]);

        // mengecek shift kasir yg aktif
        $activeShift = Shift::active();
        if (! $activeShift) {
            return response()->json(['message' => 'Belum ada shift aktif. Buka shift terlebih dahulu.'], 422);
        }

        $menus = Menu::whereIn('id', collect($validated['items'])->pluck('id'))->where('is_active', true)->get()->keyBy('id');
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $menu = $menus->get($item['id']);
            if (! $menu) {
                return response()->json(['message' => 'Ada menu yang sudah dinonaktifkan. Muat ulang halaman kasir.'], 422);
            }
            $subtotal += $menu->harga * $item['qty'];
        }
        
        //memvalidasi keranjang item
        $grandTotal = $subtotal;

        if ($validated['uang_diterima'] < $grandTotal) {
            return response()->json(['message' => 'Uang diterima kurang dari Grand Total.'], 422);
        }
        
        //untuk membuat order berkode
        $order = DB::transaction(function () use ($validated, $menus, $subtotal, $grandTotal, $activeShift): Order {
            $order = Order::create([
                'kode_trks' => 'POS-'.strtoupper(Str::random(6)),
                'user_id' => Auth::id(),
                'nama_pelanggan' => $validated['nama_pelanggan'] ?: 'Pelanggan Walk-in',
                'tipe_pesanan' => 'pos_live',
                'jam_pengambilan' => 'Dine-in',
                'catatan' => $validated['catatan'] ?? null,
                'subtotal' => $subtotal,
                'biaya_admin' => 0,
                'grand_total' => $grandTotal,
                'uang_diterima' => $validated['uang_diterima'],
                'kembalian' => $validated['uang_diterima'] - $grandTotal,
                'status' => 'pending', // sudah dibayar, diteruskan ke Kitchen Display
                'shift_id' => $activeShift->id,
            ]);

            foreach ($validated['items'] as $item) {
                $menu = $menus->get($item['id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'harga_satuan' => $menu->harga,
                    'qty' => $item['qty'],
                    'subtotal' => $menu->harga * $item['qty'],
                ]);
            }

            return $order;
        });

        return response()->json([
            'success' => true,
            'message' => 'Transaksi kasir berhasil disimpan!',
            'order_id' => $order->id,
            'kode' => $order->kode_trks,
            'kembalian' => $order->kembalian,
            'struk_url' => route('kasir.pos.struk', $order),
            'next_no' => $order->id + 1,
        ]);
    }

    // Struk / tiket pesanan siap cetak (printer thermal 58-80mm)
    public function struk(Order $order)
    {
        $order->load('orderItems.menu', 'shift.petugas');

        return view('kasir.struk', compact('order'));
    }
}
