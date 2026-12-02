@extends('admin.layout')

@section('title', 'Formulir Data Admin')
@section('heading', 'Portal Masuk Admin • Formulir Data Admin')
@section('subheading', 'Isi identitas admin dan tim petugas yang bertugas sebelum mengelola operasional Cafe Hotel.')

@section('actions')
    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit"
            class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold px-3.5 py-2 transition">
            Keluar Akun
        </button>
    </form>
@endsection

@section('content')
    @php
        $profil = session('admin_profil');
        $supervisorMingguan = $jadwalMingguan?->petugas->firstWhere('peran', 'Supervisor Siswa');
        $defaultNama = old('nama_admin', $profil['nama'] ?? $supervisorMingguan?->nama ?? (auth()->user()?->name !== 'Admin' ? auth()->user()?->name : ''));
        $defaultKelas = old('kelas', $profil['kelas'] ?? $profil['jabatan'] ?? $supervisorMingguan?->kelas ?? (auth()->user()?->kelas ?? ''));
        $defaultNis = old('nis', $profil['nis'] ?? $supervisorMingguan?->nis ?? auth()->user()?->nis ?? '');
        $petugasMingguan = $jadwalMingguan
            ? $jadwalMingguan->petugas
                ->reject(fn ($p) => $supervisorMingguan && $p->id === $supervisorMingguan->id)
                ->map(fn ($p) => ['nama' => $p->nama, 'nis' => $p->nis, 'kelas' => $p->kelas, 'peran' => $p->peran])
                ->values()
                ->all()
            : [];
        $petugasAwal = old('petugas', $petugasMingguan);
    @endphp

    <main class="px-4 lg:px-8 py-6 pb-12">
        @if ($errors->any())
            <div class="max-w-3xl mx-auto mb-5 rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm font-semibold px-4 py-3">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.mulai.store') }}" method="POST" class="max-w-3xl mx-auto space-y-5">
            @csrf

            <!-- Data Admin Utama -->
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#fbeef2] text-[#700028] text-sm font-extrabold flex items-center justify-center">1</span>
                        <div>
                            <h2 class="font-extrabold text-slate-900">Identitas Admin Bertugas</h2>
                            <p class="text-xs text-slate-500">Nama & kelas admin akan tampil di Manajemen Menu dan laporan shift.</p>
                        </div>
                    </div>
                    @if ($activeShift)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold px-3 py-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ \App\Models\Shift::LABEL[$activeShift->nama_shift] ?? $activeShift->nama_shift }} Aktif
                        </span>
                    @endif
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <label for="nama_admin" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Admin</label>
                        <input id="nama_admin" name="nama_admin" type="text" required maxlength="255"
                            value="{{ $defaultNama }}" 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="kelas" class="block text-xs font-bold text-slate-700 mb-1.5">Kelas</label>
                            <input id="kelas" name="kelas" type="text" required maxlength="100"
                                value="{{ $defaultKelas }}" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">
                        </div>
                        <div>
                            <label for="nis" class="block text-xs font-bold text-slate-700 mb-1.5">NIS<span class="font-medium text-slate-400"></span></label>
                            <input id="nis" name="nis" type="text" maxlength="50"
                                value="{{ $defaultNis }}" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tambahan Petugas Lainnya -->
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#fbeef2] text-[#700028] text-sm font-extrabold flex items-center justify-center">2</span>
                        <div>
                            <h2 class="font-extrabold text-slate-900">Tambahan Petugas Bertugas <span class="text-xs font-medium text-slate-400">(opsional)</span></h2>
                            <p class="text-xs text-slate-500">Tambahkan rekan petugas lain yang ikut berjaga di shift ini.</p>
                        </div>
                    </div>
                    <span id="jumlahTambahan" class="text-[11px] font-bold bg-slate-100 text-slate-600 rounded-full px-3 py-1">0 petugas tambahan</span>
                </div>

                <div class="p-6 space-y-3">
                    <div id="headerPetugas" class="hidden md:grid grid-cols-[1.5fr_0.9fr_0.9fr_1.2fr_40px] gap-3 px-1 text-[10px] font-bold tracking-wider text-slate-400">
                        <span>NAMA PETUGAS</span><span>NIS</span><span>KELAS</span><span>Tugas</span><span></span>
                    </div>
                    <div id="daftarPetugas" class="space-y-3"></div>

                    <button type="button" id="tambahPetugas"
                        class="w-full rounded-xl border-2 border-dashed border-slate-200 hover:border-[#700028]/40 hover:bg-[#fbeef2] text-sm font-bold text-slate-600 hover:text-[#700028] py-3 transition">
                        + Tambah Petugas Lainnya
                    </button>
                </div>
            </section>

            <!-- Sesi Shift & Pergantian Jaga -->
            @php
                $targetShift = $activeShift && $activeShift->nama_shift === 'shift_1' ? 'shift_2' : ($activeShift ? 'shift_1' : (now()->hour < 14 ? 'shift_1' : 'shift_2'));
                $modeShift = old('mode_shift', $activeShift ? 'lanjut' : 'ganti');
            @endphp
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-[#fbeef2] text-[#700028] text-sm font-extrabold flex items-center justify-center">3</span>
                    <div>
                        <h2 class="font-extrabold text-slate-900">{{ $activeShift ? 'Pergantian Jaga / Sesi Shift' : 'Buka Shift Operasional' }}</h2>
                        <p class="text-xs text-slate-500">
                            {{ $activeShift ? 'Lanjutkan shift yang sedang berjalan atau lakukan pergantian jaga ke Shift 2.' : 'Belum ada shift aktif hari ini. Pilih sesi dan modal kas awal.' }}
                        </p>
                    </div>
                </div>

                <div class="p-6 space-y-4">
                    @if ($activeShift)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="mode_shift" value="lanjut" class="peer sr-only" @checked($modeShift === 'lanjut')>
                                <span class="flex items-center gap-3 rounded-xl border-2 border-slate-200 bg-white px-4 py-3.5 transition peer-checked:border-[#700028] peer-checked:bg-[#fbeef2]">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-base">●</span>
                                    <span>
                                        <span class="block text-sm font-extrabold text-slate-900">Lanjutkan {{ \App\Models\Shift::LABEL[$activeShift->nama_shift] ?? $activeShift->nama_shift }}</span>
                                        <span class="block text-xs text-slate-500">Tambah admin/petugas di shift aktif</span>
                                    </span>
                                </span>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="mode_shift" value="ganti" class="peer sr-only" @checked($modeShift === 'ganti')>
                                <span class="flex items-center gap-3 rounded-xl border-2 border-slate-200 bg-white px-4 py-3.5 transition peer-checked:border-[#700028] peer-checked:bg-[#fbeef2]">
                                    <span class="w-9 h-9 shrink-0 rounded-xl bg-orange-50 text-orange-700 flex items-center justify-center text-base">🔄</span>
                                    <span>
                                        <span class="block text-sm font-extrabold text-slate-900">Pergantian Jaga ({{ \App\Models\Shift::LABEL[$targetShift] ?? 'Shift 2' }})</span>
                                        <span class="block text-xs text-slate-500">Tutup shift lama & buka shift baru</span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    @else
                        <input type="hidden" name="mode_shift" value="ganti">
                    @endif

                    <div id="panelShiftBaru" class="{{ $activeShift && $modeShift !== 'ganti' ? 'hidden' : '' }} space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach (\App\Models\Shift::LABEL as $kode => $label)
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="nama_shift" value="{{ $kode }}" class="peer sr-only" @checked(old('nama_shift', $targetShift) === $kode)>
                                    <span class="flex items-center gap-3 rounded-xl border-2 border-slate-200 bg-white px-4 py-3.5 transition peer-checked:border-[#700028] peer-checked:bg-[#fbeef2]">
                                        <span class="w-10 h-10 shrink-0 rounded-xl bg-slate-100 flex items-center justify-center text-lg">{{ $kode === 'shift_1' ? '🌤️' : '🌇' }}</span>
                                        <span>
                                            <span class="block text-sm font-extrabold text-slate-900">{{ $label }}</span>
                                            <span class="block text-xs text-slate-500">{{ \App\Models\Shift::JAM[$kode] ?? '-' }} WIB</span>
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
                                    <input id="saldo_awal" name="saldo_awal" type="number" min="0" step="500" value="{{ old('saldo_awal', $activeShift?->saldo_awal ?? 250000) }}"
                                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm font-bold focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">
                                </div>
                            </div>
                            <div>
                                <label for="pembimbing" class="block text-xs font-bold text-slate-700 mb-1.5">Guru Pembimbing / KAPROG <span class="font-medium text-slate-400">(opsional)</span></label>
                                <input id="pembimbing" name="pembimbing" type="text" value="{{ old('pembimbing', $activeShift?->pembimbing ?? 'MR. MIRZA') }}" placeholder="Contoh: MR. MIRZA"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
                <p class="text-xs text-slate-500">Data admin & petugas dicatat ke shift aktif dan laporan.</p>
                <button type="submit"
                    class="w-full sm:w-auto shrink-0 inline-flex items-center justify-center gap-2 bg-[#700028] hover:bg-[#52001d] text-white text-sm font-bold rounded-xl px-6 py-3.5 shadow-lg shadow-pink-900/20 transition active:scale-[0.98]">
                    Masuk ke Manajemen Menu →
                </button>
            </div>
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
        const awal = @json(array_values($petugasAwal));
        const wadah = document.getElementById('daftarPetugas');
        const header = document.getElementById('headerPetugas');
        let idx = 0;

        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const kelasInput = 'w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#700028]/20 focus:border-[#700028] focus:bg-white transition';

        function segarkan() {
            const n = wadah.children.length;
            document.getElementById('jumlahTambahan').textContent = n + ' petugas tambahan';
            header.classList.toggle('md:grid', n > 0);
            header.classList.toggle('hidden', n === 0);
        }

        function tambah(data = {}) {
            const i = idx++;
            const row = document.createElement('div');
            row.className = 'grid grid-cols-2 md:grid-cols-[1.5fr_0.9fr_0.9fr_1.2fr_40px] gap-3 items-center rounded-xl md:rounded-none bg-slate-50 md:bg-transparent p-3 md:p-0';
            row.innerHTML = `
                <input name="petugas[${i}][nama]" list="dataSiswa" required placeholder="Nama petugas" value="${esc(data.nama)}" data-nama class="col-span-2 md:col-span-1 ${kelasInput}">
                <input name="petugas[${i}][nis]" placeholder="NIS" value="${esc(data.nis)}" data-nis class="${kelasInput}">
                <input name="petugas[${i}][kelas]" placeholder="Kelas" value="${esc(data.kelas)}" data-kelas class="${kelasInput}">
                <select name="petugas[${i}][peran]" required class="${kelasInput}">
                    ${peranList.map(p => `<option value="${esc(p)}" ${p === (data.peran ?? 'Kasir') ? 'selected' : ''}>${esc(p)}</option>`).join('')}
                </select>
                <button type="button" data-hapus aria-label="Hapus petugas" class="w-10 h-10 justify-self-end rounded-xl bg-white md:bg-slate-100 border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-200 flex items-center justify-center transition">✕</button>`;
            row.querySelector('[data-nama]').addEventListener('change', e => {
                const s = siswa.find(x => x.name.toLowerCase() === e.target.value.trim().toLowerCase());
                if (!s) return;
                row.querySelector('[data-nis]').value = s.nis ?? '';
                row.querySelector('[data-kelas]').value = s.kelas ?? '';
            });
            row.querySelector('[data-hapus]').addEventListener('click', () => { row.remove(); segarkan(); });
            wadah.appendChild(row);
            segarkan();
        }

        awal.forEach(tambah);
        segarkan();
        document.getElementById('tambahPetugas').addEventListener('click', () => tambah({ peran: 'Kasir' }));

        const panelShiftBaru = document.getElementById('panelShiftBaru');
        document.querySelectorAll('input[name="mode_shift"]').forEach(r => r.addEventListener('change', () => {
            if (panelShiftBaru) panelShiftBaru.classList.toggle('hidden', r.value !== 'ganti');
        }));
    </script>
@endpush
