@extends('kasir.layout')

@section('title', 'Formulir Petugas Jaga')
@section('heading', 'Portal Masuk TEFA • Formulir Petugas Jaga')
@section('subheading', 'Catat siapa saja siswa yang bertugas menjaga Cafe Hotel sebelum kasir dibuka.')

@section('actions')
    <span class="hidden sm:inline-flex items-center gap-2 bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700">
        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" /><path d="M16 3v4M8 3v4M3 11h18" /></svg>
        {{ now()->translatedFormat('l, d F Y') }}
    </span>
@endsection

@php
    $barisAwal = old('petugas', [[
        'nama' => auth()->user()->nis ? auth()->user()->name : '',
        'nis' => auth()->user()->nis,
        'kelas' => auth()->user()->kelas,
        'peran' => 'Kasir',
    ]]);
@endphp

@section('content')
    <main class="px-4 lg:px-6 py-5 pb-12">
        <form action="{{ route('kasir.shift.open') }}" method="POST" class="grid grid-cols-1 xl:grid-cols-[1fr_340px] gap-5 items-start">
            @csrf

            <div class="space-y-5 min-w-0">
                <!-- Langkah 1: Info shift -->
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-maroon-soft text-maroon text-sm font-extrabold flex items-center justify-center">1</span>
                        <div>
                            <h2 class="font-extrabold text-slate-900">Informasi Shift & Kas Awal</h2>
                            <p class="text-xs text-slate-500">Pilih sesi jaga dan hitung modal kas (cash float) di laci.</p>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($labelShift as $kode => $label)
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="nama_shift" value="{{ $kode }}" class="peer sr-only" @checked(old('nama_shift', now()->hour < 14 ? 'shift_1' : 'shift_2') === $kode) required>
                                    <span class="flex items-center gap-3 rounded-xl border-2 border-slate-200 bg-white px-4 py-3.5 transition peer-checked:border-maroon peer-checked:bg-maroon-soft">
                                        <span class="w-10 h-10 shrink-0 rounded-xl bg-slate-100 flex items-center justify-center text-lg">{{ $kode === 'shift_1' ? '🌤️' : '🌇' }}</span>
                                        <span>
                                            <span class="block text-sm font-extrabold text-slate-900">{{ $label }}</span>
                                            <span class="block text-xs text-slate-500">{{ $jamShift[$kode] }} WIB</span>
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="saldo_awal" class="block text-xs font-bold text-slate-700 mb-1.5">Modal Kas Awal (Cash Float)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-sm font-bold text-slate-400">Rp</span>
                                    <input id="saldo_awal" name="saldo_awal" type="number" min="0" step="500" required value="{{ old('saldo_awal', 250000) }}"
                                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-bold focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
                                </div>
                            </div>
                            <div>
                                <label for="pembimbing" class="block text-xs font-bold text-slate-700 mb-1.5">Guru Pembimbing / SPV <span class="font-medium text-slate-400">(opsional)</span></label>
                                <input id="pembimbing" name="pembimbing" type="text" value="{{ old('pembimbing') }}" placeholder="Contoh: Bu Dewi"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Langkah 2: Tim petugas -->
                <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-maroon-soft text-maroon text-sm font-extrabold flex items-center justify-center">2</span>
                            <div>
                                <h2 class="font-extrabold text-slate-900">Siswa TEFA yang Bertugas</h2>
                                <p class="text-xs text-slate-500">Ketik nama siswa terdaftar untuk mengisi NIS & kelas otomatis.</p>
                            </div>
                        </div>
                        <span id="jumlahPetugas" class="text-[11px] font-bold bg-slate-100 text-slate-600 rounded-full px-3 py-1">0 petugas</span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-3">
                        <div class="hidden md:grid grid-cols-[1.6fr_1fr_1fr_1.2fr_40px] gap-3 px-1 text-[10px] font-bold tracking-wider text-slate-400">
                            <span>NAMA SISWA</span><span>NIS</span><span>KELAS</span><span>PERAN / POS JAGA</span><span></span>
                        </div>
                        <div id="daftarPetugas" class="space-y-3"></div>

                        <button type="button" id="tambahPetugas"
                            class="w-full rounded-xl border-2 border-dashed border-slate-200 hover:border-maroon/40 hover:bg-maroon-soft text-sm font-bold text-slate-600 hover:text-maroon py-3 transition">
                            + Tambah Petugas
                        </button>
                    </div>
                </section>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <label class="flex items-start gap-3 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" required class="mt-0.5 rounded border-slate-300 text-maroon focus:ring-maroon">
                        <span>Kami menyatakan data petugas di atas benar dan siap bertanggung jawab atas kas laci selama shift.</span>
                    </label>
                    <button type="submit" class="shrink-0 inline-flex items-center justify-center gap-2 bg-maroon hover:bg-maroon-dark text-white text-sm font-bold rounded-xl px-6 py-3.5 shadow-lg shadow-maroon/20 transition active:scale-[0.98]">
                        Mulai Bertugas & Buka Kasir →
                    </button>
                </div>
            </div>

            <!-- Panel samping -->
            <aside class="space-y-5">
                <div class="rounded-2xl bg-maroon text-white p-5 shadow-lg shadow-maroon/20 relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/10"></div>
                    <p class="text-[11px] font-bold tracking-widest text-white/70">SOP SEBELUM SHIFT</p>
                    <ul class="mt-3 space-y-2.5 text-sm">
                        @foreach (['Hitung modal kas laci bersama SPV', 'Cek kuota PO & menu aktif hari ini', 'Pastikan printer struk & laci siap', 'Bagi peran: kasir, barista, dapur, runner'] as $sop)
                            <li class="flex gap-2"><span class="text-emerald-300">✓</span> {{ $sop }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                    <h3 class="font-extrabold text-slate-900">Riwayat Shift Terakhir</h3>
                    <p class="text-xs text-slate-500 mb-4">Tim jaga yang sudah menutup shift.</p>
                    <div class="space-y-3">
                        @forelse ($riwayat as $r)
                            <div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-slate-900">{{ \App\Models\Shift::LABEL[$r->nama_shift] ?? $r->nama_shift }}</p>
                                    <span class="text-[10px] text-slate-500">{{ $r->tanggal?->format('d M Y') }}</span>
                                </div>
                                <div class="mt-2 flex -space-x-2">
                                    @foreach ($r->petugas->take(5) as $p)
                                        <span title="{{ $p->nama }} • {{ $p->peran }}" class="w-7 h-7 rounded-full ring-2 ring-white bg-slate-700 text-white text-[10px] font-bold flex items-center justify-center">{{ $p->inisial }}</span>
                                    @endforeach
                                </div>
                                <p class="mt-2 text-[11px] font-semibold {{ (int) $r->selisih === 0 ? 'text-emerald-600' : 'text-amber-600' }}">
                                    Selisih kas: Rp {{ number_format((int) $r->selisih, 0, ',', '.') }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 text-center py-4">Belum ada shift yang ditutup.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </form>

        <datalist id="dataSiswa">
            @foreach ($siswa as $s)
                <option value="{{ $s->name }}">{{ $s->nis }} • {{ $s->kelas }}</option>
            @endforeach
        </datalist>
    </main>
@endsection

@push('scripts')
    <script>
        const siswa = @json($siswa);
        const peranList = @json($peran);
        const awal = @json(array_values($barisAwal));
        const wadah = document.getElementById('daftarPetugas');
        let idx = 0;

        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const kelasInput = 'w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] transition';

        function hitung() {
            const n = wadah.children.length;
            document.getElementById('jumlahPetugas').textContent = n + ' petugas';
            wadah.querySelectorAll('[data-hapus]').forEach(b => b.disabled = n <= 1);
        }

        function tambah(data = {}) {
            const i = idx++;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-2 md:grid-cols-[1.6fr_1fr_1fr_1.2fr_40px] gap-3 items-center rounded-xl md:rounded-none bg-slate-50 md:bg-transparent p-3 md:p-0';
            row.innerHTML = `
                <input name="petugas[${i}][nama]" list="dataSiswa" required placeholder="Nama siswa" value="${esc(data.nama)}" data-nama class="col-span-2 md:col-span-1 ${kelasInput}">
                <input name="petugas[${i}][nis]" placeholder="NIS" value="${esc(data.nis)}" data-nis class="${kelasInput}">
                <input name="petugas[${i}][kelas]" placeholder="Kelas" value="${esc(data.kelas)}" data-kelas class="${kelasInput}">
                <select name="petugas[${i}][peran]" required class="${kelasInput}">
                    ${peranList.map(p => `<option value="${esc(p)}" ${p === (data.peran ?? 'Kasir') ? 'selected' : ''}>${esc(p)}</option>`).join('')}
                </select>
                <button type="button" data-hapus aria-label="Hapus petugas" class="w-10 h-10 justify-self-end rounded-xl bg-white md:bg-slate-100 border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-200 disabled:opacity-40 disabled:hover:text-slate-400 flex items-center justify-center transition">✕</button>`;
            row.querySelector('[data-nama]').addEventListener('change', e => {
                const s = siswa.find(x => x.name.toLowerCase() === e.target.value.trim().toLowerCase());
                if (!s) return;
                row.querySelector('[data-nis]').value = s.nis ?? '';
                row.querySelector('[data-kelas]').value = s.kelas ?? '';
            });
            row.querySelector('[data-hapus]').addEventListener('click', () => { row.remove(); hitung(); });
            wadah.appendChild(row);
            hitung();
        }

        (awal.length ? awal : [{}]).forEach(tambah);
        document.getElementById('tambahPetugas').addEventListener('click', () => tambah({ peran: 'Dapur / Kitchen' }));
    </script>
@endpush
