<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Shift;
use App\Models\User;
use App\Support\XlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
//portal admin & manajemen menu
class MenuController extends Controller
{
    public function portal()
    {
        if (! session('admin_profil') || ! Shift::active()) {
            return redirect()->route('admin.mulai');
        }

        return redirect()->route('admin.menu.index');
    }
  //DATA SHIFT AKTIF
    public function showMulai()
    {
        $activeShift = Shift::active();
        $pendingCount = Order::where('status', 'pending')->count();
        $siswa = User::whereNotNull('nis')->orderBy('name')->get(['id', 'name', 'nis', 'kelas']);
        $peran = Shift::PERAN;

        // Jadwal TEFA mingguan: jika belum ada shift aktif hari ini, ambil tim dari minggu yang sama sebagai acuan
        $jadwalMingguan = null;
        if (! $activeShift) {
            $jadwalMingguan = Shift::with('petugas')
                ->whereBetween('tanggal', [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()])
                ->latest('id')
                ->first();
        }

        return view('admin.mulai', compact('activeShift', 'pendingCount', 'siswa', 'peran', 'jadwalMingguan'));
    }
    //Mengatur profil admin/supervisor siswa yang bertugas saat itu (
    public function storeMulai(Request $request)
    {
        $activeShift = Shift::active();
        $gantiShift = ! $activeShift || $request->input('mode_shift') === 'ganti';

        $rules = [
            'nama_admin' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:100'],
            'nis' => ['nullable', 'string', 'max:50'],
            'mode_shift' => ['nullable', 'in:lanjut,ganti'],
            'petugas' => ['nullable', 'array'],
            'petugas.*.nama' => ['required', 'string', 'max:255'],
            'petugas.*.nis' => ['nullable', 'string', 'max:50'],
            'petugas.*.kelas' => ['nullable', 'string', 'max:100'],
            'petugas.*.peran' => ['required', Rule::in(Shift::PERAN)],
        ];

        if ($gantiShift) {
            $rules['nama_shift'] = ['required', 'in:shift_1,shift_2'];
            $rules['saldo_awal'] = ['required', 'integer', 'min:0'];
            $rules['pembimbing'] = ['nullable', 'string', 'max:255'];
        }

        $validated = $request->validate($rules);

        if ($gantiShift) {
            if ($activeShift) {
                $rekapLama = $activeShift->rekap();
                $activeShift->update([
                    'total_pendapatan' => $rekapLama['penjualan'],
                    'ditutup_pada' => now(),
                    'status_shift' => 'closed',
                    'catatan_tutup' => 'Pergantian jaga ke ' . (Shift::LABEL[$validated['nama_shift']] ?? $validated['nama_shift']),
                ]);
            }

            $activeShift = Shift::create([
                'user_id' => auth()->id(),
                'nama_shift' => $validated['nama_shift'],
                'pembimbing' => $validated['pembimbing'] ?? null,
                'tanggal' => now()->toDateString(),
                'saldo_awal' => $validated['saldo_awal'],
                'total_pendapatan' => 0,
                'status_shift' => 'open',
                'dibuka_pada' => now(),
            ]);
        }

        $activeShift->petugas()->updateOrCreate(
            ['nama' => trim($validated['nama_admin']), 'peran' => 'Supervisor Siswa'],
            [
                'user_id' => auth()->id(),
                'nis' => filled($validated['nis'] ?? null) ? trim($validated['nis']) : null,
                'kelas' => trim($validated['kelas']),
            ]
        );

        foreach ($validated['petugas'] ?? [] as $petugas) {
            $nis = filled($petugas['nis'] ?? null) ? trim($petugas['nis']) : null;
            $activeShift->petugas()->updateOrCreate(
                ['nama' => trim($petugas['nama']), 'peran' => $petugas['peran']],
                [
                    'user_id' => $nis ? User::where('nis', $nis)->value('id') : null,
                    'nis' => $nis,
                    'kelas' => filled($petugas['kelas'] ?? null) ? trim($petugas['kelas']) : null,
                ]
            );
        }

        session([
            'admin_profil' => [
                'nama' => trim($validated['nama_admin']),
                'kelas' => trim($validated['kelas']),
                'nis' => filled($validated['nis'] ?? null) ? trim($validated['nis']) : null,
            ],
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Selamat bertugas, ' . trim($validated['nama_admin']) . '!');
    }

    public function showTutup()
    {
        $activeShift = Shift::active();
        $rekap = $activeShift?->rekap();
        $riwayatHariIni = Shift::with('petugas')
            ->whereDate('tanggal', today())
            ->where('status_shift', 'closed')
            ->latest('id')
            ->get();
        $pendingCount = Order::where('status', 'pending')->count();

        return view('admin.tutup', compact('activeShift', 'rekap', 'riwayatHariIni', 'pendingCount'));
    }

    public function tutupShift(Request $request)
    {
        $activeShift = Shift::active();
        if (! $activeShift) {
            return redirect()->route('admin.tutup')->with('error', 'Tidak ada shift aktif untuk ditutup.');
        }

        $rekap = $activeShift->rekap();
        $validated = $request->validate([
            'kas_aktual' => ['nullable', 'integer', 'min:0'],
            'catatan_tutup' => ['nullable', 'string', 'max:1000'],
        ]);

        $kasAktual = $validated['kas_aktual'] ?? $rekap['target_kas'];

        $activeShift->update([
            'total_pendapatan' => $rekap['penjualan'],
            'kas_aktual' => $kasAktual,
            'selisih' => $kasAktual - $rekap['target_kas'],
            'catatan_tutup' => $validated['catatan_tutup'] ?? null,
            'ditutup_pada' => now(),
            'status_shift' => 'closed',
        ]);

        return redirect()->route('admin.tutup')->with('success', 'Tugas shift hari ini berhasil ditutup dan direkap ke laporan Admin Guru!');
    }
    
    //Dashboard admin yang menampilkan statistik menu (aktif, nonaktif, kuota, terjual, habis),
    public function index()
    {
        if (! session('admin_profil') || ! Shift::active()) {
            return redirect()->route('admin.mulai');
        }

        $menus = Menu::latest()->get();
        $stats = [
            'aktif' => $menus->where('is_active', true)->count(),
            'nonaktif' => $menus->where('is_active', false)->count(),
            'total' => $menus->count(),
            'kuota' => $menus->sum('kuota_po'),
            'terjual' => $menus->sum('terjual_po'),
            'habis' => $menus->filter(fn (Menu $menu): bool => $menu->kuota_po - $menu->terjual_po <= 0)->count(),
        ];
        $pendingCount = Order::where('status', 'pending')->count();

        $activeShift = Shift::active();
        $shiftHariIni = Shift::whereDate('tanggal', today())->get();
        $kasShift = [
            'shift_1' => (int) $shiftHariIni->where('nama_shift', 'shift_1')->sum(fn (Shift $s): int => $s->rekap()['penjualan']),
            'shift_2' => (int) $shiftHariIni->where('nama_shift', 'shift_2')->sum(fn (Shift $s): int => $s->rekap()['penjualan']),
        ];
        $kasHariIni = $kasShift['shift_1'] + $kasShift['shift_2'];

        $poHariIni = Order::where('tipe_pesanan', 'pre_order')
            ->whereDate('created_at', today())
            ->where('status', '!=', 'canceled')
            ->get(['id', 'status']);
        $po = [
            'total' => $poHariIni->count(),
            'selesai' => $poHariIni->where('status', 'completed')->count(),
            'siap' => $poHariIni->where('status', 'ready')->count(),
            'pending' => $poHariIni->where('status', 'pending')->count(),
        ];

        $lastClosed = Shift::where('status_shift', 'closed')->latest('id')->first();
        $livePo = Order::with(['orderItems.menu', 'user'])
            ->where('tipe_pesanan', 'pre_order')
            ->whereIn('status', ['pending', 'accepted', 'preparing'])
            ->oldest()
            ->take(10)
            ->get();

        return view('admin.menu.index', compact(
            'menus',
            'stats',
            'pendingCount',
            'activeShift',
            'kasShift',
            'kasHariIni',
            'po',
            'lastClosed',
            'livePo'
        ));
    }

    public function export()
    {
        $rows = [['SKU', 'Nama Menu', 'Kategori', 'Harga', 'Kuota PO Harian', 'Terjual PO', 'Sisa', 'Maks / Pesanan', 'Status']];
        foreach (Menu::latest()->get() as $m) {
            $sku = 'WKR-' . strtoupper(substr($m->kategori, 0, 2)) . '-' . str_pad((string) $m->id, 3, '0', STR_PAD_LEFT);
            $rows[] = [
                $sku,
                $m->nama_menu,
                ucfirst($m->kategori),
                (int) $m->harga,
                (int) $m->kuota_po,
                (int) $m->terjual_po,
                max(0, (int) $m->kuota_po - (int) $m->terjual_po),
                (int) $m->maks_per_order,
                $m->is_active ? 'Aktif' : 'Nonaktif',
            ];
        }

        return XlsxWriter::download('data-menu-' . now()->format('Y-m-d') . '.xlsx', ['Data Menu' => $rows]);
    }

    // buat nyimpen menur baru crud menu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|in:makanan,minuman,snack',
            'harga' => 'required|numeric|min:0',
            'kuota_po' => 'required|numeric|min:0',
            'maks_per_order' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $gambarPath = $this->simpanGambar($request, $validated['nama_menu']);

        Menu::create([
            ...$validated,
            'gambar' => $gambarPath,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|in:makanan,minuman,snack',
            'harga' => 'required|numeric|min:0',
            'kuota_po' => 'required|numeric|min:0',
            'maks_per_order' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $menu = Menu::findOrFail($id);
        $gambarPath = $this->simpanGambar($request, $validated['nama_menu']);
        if ($gambarPath) {
            $validated['gambar'] = $gambarPath;
        } else {
            unset($validated['gambar']);
        }

        $menu->update($validated);

        return redirect()->back()->with('success', 'Menu berhasil diperbarui!');
    }

    private function simpanGambar(Request $request, string $namaMenu): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        $file = $request->file('gambar');
        $dir = public_path('images/menus');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = Str::slug($namaMenu) . '-' . time() . '.' . $file->extension();
        $file->move($dir, $filename);

        return 'images/menus/' . $filename;
    }

    public function destroy(int $id)
    {
        Menu::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Menu berhasil dihapus!');
    }

    public function toggleActive($id) // mengubah status aktif/non otomatis
    {
        $menu = Menu::findOrFail($id);
        $menu->is_active = ! $menu->is_active;
        $menu->save();

        return redirect()->back()->with('success', 'Status aktif menu berhasil diperbarui!');
    }

    // baut update batas kouta po
    public function updateQuota(Request $request, $id)
    {
        $request->validate(['kuota_po' => 'required|numeric|min:0']);

        $menu = Menu::findOrFail($id);
        $menu->kuota_po = $request->kuota_po;
        $menu->save();

        return redirect()->back()->with('success', 'Kuo ta PO berhasil diperbarui!');
    }

    public function updateQuotas(Request $request)
    {
        $validated = $request->validate([
            'kuota' => ['required', 'array'],
            'kuota.*' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($validated['kuota'] as $id => $kuota) {
            Menu::whereKey($id)->update(['kuota_po' => $kuota]);
        }

        return back()->with('success', 'Kuota PO harian berhasil disimpan.');
    }
}
