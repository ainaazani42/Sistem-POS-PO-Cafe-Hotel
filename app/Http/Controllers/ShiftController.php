<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
//buka shift dan tuutp shift kasir
class ShiftController extends Controller
{
    // Pintu masuk portal TEFA: isi formulir petugas dulu bila belum ada shift aktif
    public function portal()
    {
        return redirect()->route(Shift::active() ? 'kasir.pos' : 'kasir.shift.start');
    }

    // Formulir petugas jaga TEFA sebelum membuka kasir
    public function create()
    {
        if (Shift::active()) {
            return redirect()->route('kasir.pos');
        }

        $siswa = User::whereNotNull('nis')->orderBy('name')->get(['id', 'name', 'nis', 'kelas']);
        $riwayat = Shift::with('petugas')->where('status_shift', 'closed')->latest('id')->take(3)->get();

        return view('kasir.mulai', [
            'siswa' => $siswa,
            'riwayat' => $riwayat,
            'peran' => Shift::PERAN,
            'labelShift' => Shift::LABEL,
            'jamShift' => Shift::JAM,
        ]);
    }

    // Buka shift + simpan daftar siswa yang bertugas
    public function openShift(Request $request)
    {
        $validated = $request->validate([
            'nama_shift' => ['required', 'in:shift_1,shift_2'],
            'saldo_awal' => ['required', 'integer', 'min:0'],
            'pembimbing' => ['nullable', 'string', 'max:255'],
            'petugas' => ['required', 'array', 'min:1'],
            'petugas.*.nama' => ['required', 'string', 'max:255'],
            'petugas.*.nis' => ['nullable', 'string', 'max:50'],
            'petugas.*.kelas' => ['nullable', 'string', 'max:100'],
            'petugas.*.peran' => ['required', Rule::in(Shift::PERAN)],
        ], [], [
            'petugas' => 'daftar petugas',
            'petugas.*.nama' => 'nama petugas',
            'petugas.*.peran' => 'peran petugas',
            'saldo_awal' => 'modal kas awal',
        ]);

        if (Shift::where('status_shift', 'open')->exists()) {
            return redirect()->route('kasir.pos')->with('error', 'Masih ada shift yang aktif! Tutup shift terlebih dahulu.');
        }

        DB::transaction(function () use ($validated): void {
            $shift = Shift::create([
                'user_id' => auth()->id(),
                'nama_shift' => $validated['nama_shift'],
                'pembimbing' => $validated['pembimbing'] ?? null,
                'tanggal' => now()->toDateString(),
                'saldo_awal' => $validated['saldo_awal'],
                'total_pendapatan' => 0,
                'status_shift' => 'open',
                'dibuka_pada' => now(),
            ]);

            foreach ($validated['petugas'] as $petugas) {
                $nis = filled($petugas['nis'] ?? null) ? trim($petugas['nis']) : null;

                $shift->petugas()->create([
                    'user_id' => $nis ? User::where('nis', $nis)->value('id') : null,
                    'nama' => trim($petugas['nama']),
                    'nis' => $nis,
                    'kelas' => $petugas['kelas'] ?? null,
                    'peran' => $petugas['peran'],
                ]);
            }
        });

        return redirect()->route('kasir.pos')->with('success', 'Shift dibuka. Selamat bertugas, tim TEFA!');
    }

    // Rekap Kasir & Tutup Shift
    public function index()
    {
        $activeShift = Shift::active();
        $rekap = $activeShift?->rekap();
        $lastClosed = $activeShift ? null : Shift::with('petugas')->where('status_shift', 'closed')->latest('id')->first();
        $lastRekap = $lastClosed?->rekap();

        return view('kasir.shift', [
            'activeShift' => $activeShift,
            'rekap' => $rekap,
            'lastClosed' => $lastClosed,
            'lastRekap' => $lastRekap,
            'pecahan' => Shift::PECAHAN,
        ]);
    }

    // Tutup Shift: hitung fisik kas laci & simpan rekap untuk laporan
    public function closeShift(Request $request, $id)
    {
        $shift = Shift::where('status_shift', 'open')->findOrFail($id);

        $validated = $request->validate([
            'pecahan' => ['nullable', 'array'],
            'pecahan.*' => ['nullable', 'integer', 'min:0'],
            'koin' => ['nullable', 'integer', 'min:0'],
            'catatan_tutup' => ['nullable', 'string', 'max:1000'],
        ]);

        $rincian = [];
        $kasAktual = 0;
        foreach (Shift::PECAHAN as $nominal) {
            $lembar = (int) ($validated['pecahan'][$nominal] ?? 0);
            $rincian[(string) $nominal] = $lembar;
            $kasAktual += $nominal * $lembar;
        }
        $rincian['koin'] = (int) ($validated['koin'] ?? 0);
        $kasAktual += $rincian['koin'];

        $rekap = $shift->rekap();

        $shift->update([
            'total_pendapatan' => $rekap['penjualan'],
            'kas_aktual' => $kasAktual,
            'selisih' => $kasAktual - $rekap['target_kas'],
            'rincian_pecahan' => $rincian,
            'catatan_tutup' => $validated['catatan_tutup'] ?? null,
            'ditutup_pada' => now(),
            'status_shift' => 'closed',
        ]);

        return redirect()->route('kasir.shift')->with('success', 'Shift ditutup & rekap kasir tersimpan untuk laporan.');
    }
}
