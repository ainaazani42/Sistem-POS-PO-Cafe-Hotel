<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shift;
use App\Models\ShiftPetugas;
use App\Support\XlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
//monitoring dan shift report
class ShiftReportController extends Controller
{
    // Laporan Keuangan & Pembukuan Kas Shift Mingguan (Admin / Guru)
    public function index(Request $request)
    {
        return view('guru.laporan.shift', [
            ...$this->data($request),
            'pendingCount' => Order::where('status', 'pending')->count(),
        ]);
    }

    // Export periode / per shift ke PDF (halaman cetak) atau Excel (.xlsx)
    public function export(Request $request, string $format)
    {
        $data = $this->data($request);
        $nama = $data['tunggal']
            ? 'laporan-shift-'.$data['baris']->first()['shift']->tanggal->format('Y-m-d').'-'.$data['baris']->first()['shift']->nama_shift
            : 'laporan-shift-'.$data['mulai']->format('Y-m-d').'-sd-'.$data['selesai']->format('Y-m-d');

        if ($format === 'pdf') {
            return view('guru.laporan.cetak', [...$data, 'namaFile' => $nama]);
        }

        $bukuKas = [[
            'Tanggal', 'Hari', 'Shift', 'Jam Operasional', 'Guru Pembimbing', 'Petugas Kasir', 'Siswa Bertugas (Peran)',
            'Tiket PO', 'Omset PO Siswa', 'Struk Walk-in', 'Omset Walk-in POS', 'Total Tunai Shift',
            'Modal Kas Awal', 'Target Kas Laci', 'Kas Aktual Fisik', 'Selisih', 'Status Setor', 'Catatan Tutup',
        ]];
        $petugas = [['Tanggal', 'Shift', 'Nama Siswa', 'NIS', 'Kelas', 'Peran / Pos Jaga']];

        foreach ($data['baris'] as $b) {
            $s = $b['shift'];
            $r = $b['rekap'];
            $bukuKas[] = [
                $s->tanggal->format('Y-m-d'), $s->tanggal->translatedFormat('l'), Shift::LABEL[$s->nama_shift] ?? $s->nama_shift,
                Shift::JAM[$s->nama_shift] ?? '-', $s->pembimbing ?: '-', $b['kasir'],
                $s->petugas->map(fn (ShiftPetugas $p): string => $p->nama.' ('.$p->peran.($p->kelas ? ', '.$p->kelas : '').')')->implode('; '),
                $r['jumlah_po'], $r['penjualan_po'], $r['jumlah_pos'], $r['penjualan_pos'], $r['penjualan'],
                (int) $s->saldo_awal, $r['target_kas'], $s->status_shift === 'closed' ? (int) $s->kas_aktual : null,
                $s->status_shift === 'closed' ? (int) $s->selisih : null, $b['status']['label'], $s->catatan_tutup,
            ];
            foreach ($s->petugas as $p) {
                $petugas[] = [$s->tanggal->format('Y-m-d'), Shift::LABEL[$s->nama_shift] ?? $s->nama_shift, $p->nama, $p->nis, $p->kelas, $p->peran];
            }
        }

        $bukuKas[] = ['TOTAL', '', '', '', '', '', '',
            $data['baris']->sum('rekap.jumlah_po'), $data['baris']->sum('rekap.penjualan_po'),
            $data['baris']->sum('rekap.jumlah_pos'), $data['baris']->sum('rekap.penjualan_pos'), $data['total'],
        ];

        return XlsxWriter::download($nama.'.xlsx', ['Buku Kas Shift' => $bukuKas, 'Siswa Bertugas' => $petugas]);
    }

    private function data(Request $request): array
    {
        $mulai = Carbon::parse($request->query('minggu') ?: today()->toDateString())->startOfWeek(Carbon::MONDAY);
        $selesai = $mulai->copy()->endOfWeek(Carbon::SUNDAY);
        $filter = in_array($request->query('shift'), ['shift_1', 'shift_2'], true) ? $request->query('shift') : 'semua';
        $id = $request->query('id');

        $periode = fn ($query, Carbon $dari, Carbon $sampai) => $query
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->when($filter !== 'semua', fn ($q) => $q->where('nama_shift', $filter));

        $shifts = Shift::with(['petugas', 'user'])
            ->when($id, fn ($q) => $q->whereKey($id), fn ($q) => $periode($q, $mulai, $selesai))
            ->orderBy('tanggal')->orderBy('nama_shift')
            ->get();

        $baris = $shifts->map(fn (Shift $shift): array => $this->baris($shift))->values();
        $total = (int) $baris->sum('rekap.penjualan');

        $perShift = collect(['shift_1', 'shift_2'])->mapWithKeys(function (string $kode) use ($baris, $total): array {
            $b = $baris->filter(fn (array $x): bool => $x['shift']->nama_shift === $kode);
            $omset = (int) $b->sum('rekap.penjualan');
            $transaksi = (int) $b->sum(fn (array $x): int => $x['rekap']['jumlah_pos'] + $x['rekap']['jumlah_po']);

            return [$kode => [
                'omset' => $omset,
                'transaksi' => $transaksi,
                'rata' => $transaksi ? (int) round($omset / $transaksi) : 0,
                'kontribusi' => $total ? (int) round($omset / $total * 100) : 0,
            ]];
        });

        // Distribusi omset harian (Senin - Sabtu, Minggu ikut bila ada transaksi)
        $harian = collect(range(0, 6))->map(function (int $i) use ($mulai, $baris): array {
            $tgl = $mulai->copy()->addDays($i);
            $hari = $baris->filter(fn (array $x): bool => $x['shift']->tanggal->isSameDay($tgl));
            $s1 = (int) $hari->filter(fn (array $x): bool => $x['shift']->nama_shift === 'shift_1')->sum('rekap.penjualan');
            $s2 = (int) $hari->filter(fn (array $x): bool => $x['shift']->nama_shift === 'shift_2')->sum('rekap.penjualan');

            return ['tanggal' => $tgl, 'shift_1' => $s1, 'shift_2' => $s2, 'total' => $s1 + $s2];
        })->filter(fn (array $h, int $i): bool => $i < 6 || $h['total'] > 0)->values();

        $puncak = $harian->sortByDesc('total')->first();
        $hariAktif = $harian->where('total', '>', 0)->count();

        $mingguLalu = (int) Order::where('status', '!=', 'canceled')
            ->whereHas('shift', fn ($q) => $periode($q, $mulai->copy()->subWeek(), $selesai->copy()->subWeek()))
            ->sum('grand_total');

        $topMenu = OrderItem::with('menu')
            ->whereHas('order', fn ($q) => $q->whereIn('shift_id', $shifts->pluck('id'))->where('status', '!=', 'canceled'))
            ->get()
            ->groupBy('menu_id')
            ->map(fn ($items): array => ['nama' => $items->first()->menu?->nama_menu ?? 'Menu terhapus', 'qty' => (int) $items->sum('qty')])
            ->sortByDesc('qty')
            ->take(3)
            ->values();

        return [
            'mulai' => $mulai,
            'selesai' => $selesai,
            'filter' => $filter,
            'tunggal' => (bool) $id && $baris->count() === 1,
            'baris' => $baris,
            'total' => $total,
            'struk' => (int) $baris->sum(fn (array $x): int => $x['rekap']['jumlah_pos'] + $x['rekap']['jumlah_po']),
            'tren' => $mingguLalu > 0 ? round(($total - $mingguLalu) / $mingguLalu * 100, 1) : null,
            'perShift' => $perShift,
            'harian' => $harian,
            'puncak' => $puncak && $puncak['total'] > 0 ? $puncak : null,
            'rataHarian' => $hariAktif ? (int) round($total / $hariAktif) : 0,
            'topMenu' => $topMenu,
            'pilihanMinggu' => collect(range(0, 7))->map(fn (int $i): Carbon => today()->startOfWeek(Carbon::MONDAY)->subWeeks($i)),
        ];
    }

    private function baris(Shift $shift): array
    {
        $rekap = $shift->rekap();
        $kasir = $shift->petugas->where('peran', 'Kasir');
        $selisih = (int) $shift->selisih;
        $rp = fn (int $n): string => 'Rp '.number_format(abs($n), 0, ',', '.');

        $status = match (true) {
            $shift->status_shift !== 'closed' => ['label' => 'Shift Aktif', 'class' => 'bg-sky-50 text-sky-700 border-sky-200'],
            $selisih === 0 => ['label' => 'Setor OK', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            $selisih > 0 => ['label' => 'Lebih +'.$rp($selisih), 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            default => ['label' => 'Kurang -'.$rp($selisih), 'class' => 'bg-red-50 text-red-700 border-red-200'],
        };

        return [
            'shift' => $shift,
            'rekap' => $rekap,
            'kasir' => ($kasir->isNotEmpty() ? $kasir : $shift->petugas->take(1))
                ->map(fn (ShiftPetugas $p): string => $p->nama.($p->kelas ? ' ('.$p->kelas.')' : ''))
                ->implode(', ') ?: '-',
            'status' => $status,
        ];
    }
}
