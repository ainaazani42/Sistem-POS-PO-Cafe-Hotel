<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shift;
use Illuminate\Http\Request;
//monittoring dan laporan admin guru
class DashboardController extends Controller
{
    // Dashboard Admin Guru: monitoring tim siswa TEFA yang sedang bertugas
    public function index(Request $request)
    {
        $activeShift = Shift::active();
        $activeToday = $activeShift && $activeShift->tanggal->isToday() ? $activeShift : null;
        $pilihShift = in_array($request->query('shift'), ['shift_1', 'shift_2'], true)
            ? $request->query('shift')
            : ($activeToday?->nama_shift ?? (now()->hour < 14 ? 'shift_1' : 'shift_2'));

        // Shift hari ini sesuai pilihan header (aktif / sudah ditutup)
        $shiftDipantau = $activeToday?->nama_shift === $pilihShift
            ? $activeToday
            : Shift::with('petugas')->where('nama_shift', $pilihShift)->whereDate('tanggal', today())->latest('id')->first();

        $pendapatanHariIni = $this->pendapatan(today()->toDateString());
        $pendapatanKemarin = $this->pendapatan(today()->subDay()->toDateString());

        $pesananHariIni = Order::whereDate('created_at', today())->where('status', '!=', 'canceled')->get(['id', 'tipe_pesanan']);
        $menus = Menu::orderByDesc('is_active')->orderBy('nama_menu')->get();
        $menuAktif = $menus->where('is_active', true);
        
        //search
        $q = trim((string) $request->query('q'));
        $feed = Order::with(['orderItems.menu', 'user'])
            ->whereIn('status', ['pending', 'accepted', 'preparing', 'ready'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('kode_trks', 'like', "%{$q}%")
                ->orWhere('nama_pelanggan', 'like', "%{$q}%")
                ->orWhereHas('orderItems.menu', fn ($m) => $m->where('nama_menu', 'like', "%{$q}%"))))
            ->oldest()
            ->get()
            ->map(fn (Order $order): array => $this->feedItem($order));

        return view('guru.dashboard', [
            'pilihShift' => $pilihShift,
            'shiftDipantau' => $shiftDipantau,
            'rekapShift' => $shiftDipantau?->rekap(),
            'q' => $q,
            'kpi' => [
                'pendapatan' => $pendapatanHariIni,
                'tren' => $pendapatanKemarin > 0 ? round(($pendapatanHariIni - $pendapatanKemarin) / $pendapatanKemarin * 100, 1) : null,
                'pesanan' => $pesananHariIni->count(),
                'po' => $pesananHariIni->where('tipe_pesanan', 'pre_order')->count(),
                'kasir' => $pesananHariIni->where('tipe_pesanan', 'pos_live')->count(),
                'kuota_sisa' => (int) $menuAktif->sum(fn (Menu $m): int => max(0, $m->kuota_po - $m->terjual_po)),
                'kuota_total' => (int) $menuAktif->sum('kuota_po'),
            ],
            'feed' => $feed,
            'menus' => $menus,
            'pendingCount' => Order::where('status', 'pending')->count(),
        ]);
    }

    // Simpan semua kuota PO harian sekaligus dari panel Kontrol Menu & Kuota
    public function updateQuotas(Request $request)
    {
        $validated = $request->validate([
            'kuota' => ['required', 'array'],
            'kuota.*' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['kuota'] as $id => $kuota) {
            Menu::whereKey($id)->update(['kuota_po' => $kuota]);
        }

        return back()->with('success', 'Kuota katalog PO berhasil diperbarui.');
    }

    // Kas masuk pada shift-shift di tanggal tersebut (POS walk-in + tiket PO yang diserahkan)
    private function pendapatan(string $tanggal): int
    {
        return (int) Order::where('status', '!=', 'canceled')
            ->whereHas('shift', fn ($q) => $q->whereDate('tanggal', $tanggal))
            ->sum('grand_total');
    }

    private function feedItem(Order $order): array
    {
        $tab = ['pending' => 'pending', 'accepted' => 'dimasak', 'preparing' => 'dimasak', 'ready' => 'siap'][$order->status];

        return [
            'id' => $order->id,
            'kode' => $order->kode_trks,
            'nama' => $order->nama_pelanggan ?: 'Pelanggan',
            'info' => $order->user?->kelas
                ? 'Siswa '.$order->user->kelas
                : ($order->tipe_pesanan === 'pos_live' ? 'Walk-in Kasir' : ($order->no_whatsapp ? 'WA '.$order->no_whatsapp : 'Guru / Tamu')),
            'tipe' => $order->tipe_pesanan === 'pos_live' ? 'pos' : 'po',
            'items' => $order->orderItems->map(fn (OrderItem $item): string => $item->qty.'× '.($item->menu?->nama_menu ?? 'Menu'))->all(),
            'fee' => (int) $order->biaya_admin,
            'catatan' => $order->catatan,
            'jadwal' => $order->jam_pengambilan ?: '-',
            'status' => $order->status,
            'tab' => $tab,
            'total' => (int) $order->grand_total,
            'menit' => (int) ($order->created_at?->diffInMinutes(now()) ?? 0),
        ];
    }
}
