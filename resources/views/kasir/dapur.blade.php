@extends('kasir.layout')

@section('title', 'Kitchen Display')
@section('heading', 'Kitchen Display System (KDS)')
@section('subheading', 'Antrean live pesanan POS walk-in & Pre-Order siswa • diperbarui otomatis tiap 20 detik')

@section('actions')
    <span id="clock" class="hidden sm:inline-flex items-center bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs font-bold text-slate-700 tabular-nums">--:--:--</span>
    <button id="soundBtn" type="button" aria-pressed="true" class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-xs font-bold transition"></button>
@endsection

@php
    $gaya = [
        'pending' => ['dot' => 'bg-orange-500', 'pill' => 'bg-orange-100 text-orange-700', 'kartu' => 'border-orange-300 ring-4 ring-orange-50', 'btn' => 'bg-emerald-600 hover:bg-emerald-700', 'label' => 'Pending'],
        'accepted' => ['dot' => 'bg-sky-500', 'pill' => 'bg-sky-100 text-sky-700', 'kartu' => 'border-slate-200', 'btn' => 'bg-orange-500 hover:bg-orange-600', 'label' => 'Accepted'],
        'preparing' => ['dot' => 'bg-amber-500', 'pill' => 'bg-amber-100 text-amber-700', 'kartu' => 'border-slate-200', 'btn' => 'bg-sky-600 hover:bg-sky-700', 'label' => 'Preparing'],
        'ready' => ['dot' => 'bg-emerald-500', 'pill' => 'bg-emerald-100 text-emerald-700', 'kartu' => 'border-emerald-200', 'btn' => 'bg-maroon hover:bg-maroon-dark', 'label' => 'Ready'],
    ];
    $totalAktif = collect($kolom)->sum(fn ($k) => count($k['orders']));
@endphp

@section('content')
    <main class="px-4 lg:px-6 py-5 pb-12 space-y-5">

        <!-- Statistik antrean -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
            @foreach ($kolom as $k)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm px-4 py-3">
                    <p class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500"><span class="w-2 h-2 rounded-full {{ $gaya[$k['status']]['dot'] }}"></span>{{ $k['judul'] }}</p>
                    <p class="text-2xl font-extrabold text-slate-900">{{ count($k['orders']) }}</p>
                </div>
            @endforeach
            <div class="col-span-2 md:col-span-1 bg-white rounded-2xl border border-slate-200/80 shadow-sm px-4 py-3">
                <p class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500"><span class="w-2 h-2 rounded-full bg-slate-400"></span>Selesai Hari Ini</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $selesaiHariIni }}</p>
            </div>
        </div>

        <!-- Filter sumber pesanan -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
            @foreach ([['semua', 'Semua Pesanan'], ['pos', '🧾 Walk-in POS'], ['po', '📱 Pre-Order Siswa']] as $i => [$val, $label])
                <button type="button" data-filter="{{ $val }}" class="shrink-0 px-4 py-2 rounded-lg border text-xs font-bold transition {{ $i === 0 ? 'bg-maroon text-white border-maroon' : 'bg-white text-slate-700 border-slate-200 hover:border-slate-300' }}">{{ $label }}</button>
            @endforeach
            <span class="ml-auto shrink-0 text-xs font-semibold text-slate-500">{{ $totalAktif }} pesanan aktif</span>
        </div>

        <!-- Kolom status -->
        <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-4 gap-4 items-start">
            @foreach ($kolom as $k)
                @php $g = $gaya[$k['status']]; @endphp
                <section class="bg-slate-100/70 rounded-2xl p-3 min-w-0">
                    <div class="flex items-center justify-between px-1 pb-3">
                        <h2 class="flex items-center gap-2 text-sm font-extrabold text-slate-900"><span class="w-2.5 h-2.5 rounded-full {{ $g['dot'] }}"></span>{{ $k['judul'] }}</h2>
                        <span class="text-[11px] font-bold rounded-full px-2.5 py-0.5 {{ $g['pill'] }}">{{ count($k['orders']) }}</span>
                    </div>

                    <div class="space-y-3">
                        @forelse ($k['orders'] as $o)
                            <article data-order data-tipe="{{ $o['tipe'] }}" class="bg-white rounded-2xl border-2 {{ $g['kartu'] }} shadow-sm p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <p class="text-lg font-extrabold text-slate-900 leading-none">#{{ $o['kode'] }}</p>
                                            <span class="text-[9px] font-bold tracking-wide rounded px-1.5 py-0.5 {{ $o['tipe'] === 'po' ? 'bg-violet-100 text-violet-700' : 'bg-slate-800 text-white' }}">{{ $o['tipe'] === 'po' ? 'PRE-ORDER' : 'WALK-IN' }}</span>
                                        </div>
                                        <p class="mt-1.5 text-sm font-bold text-slate-900 truncate">{{ $o['nama'] }}</p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <span class="inline-block text-[10px] font-bold rounded-full px-2 py-0.5 {{ $g['pill'] }}">{{ $g['label'] }}</span>
                                        <p class="mt-1 text-[10px] font-semibold {{ $o['menit'] >= 15 ? 'text-red-600' : 'text-slate-400' }}">⏱ {{ $o['menit'] }} mnt • {{ $o['jam'] }}</p>
                                    </div>
                                </div>
                                <p class="mt-1 text-[11px] text-slate-500">
                                    {{ $o['info'] ? $o['info'] . ' • ' : '' }}{{ $o['tipe'] === 'po' ? 'Pickup' : 'Layanan' }}: <span class="font-bold text-slate-700">{{ $o['slot'] }}</span>
                                </p>

                                <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50 p-3 space-y-1.5">
                                    @foreach ($o['items'] as $it)
                                        <div class="flex items-start justify-between gap-2 text-xs">
                                            <span class="text-slate-800"><span class="font-extrabold text-maroon">{{ $it['qty'] }}×</span> {{ $it['nama'] }}</span>
                                            <span class="shrink-0 font-mono text-[11px] text-slate-500">Rp{{ number_format($it['subtotal'], 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                    <div class="pt-2 mt-1 border-t border-slate-200 flex items-center justify-between text-xs">
                                        <span class="font-bold text-slate-700">{{ $o['lunas'] ? 'Total (Lunas)' : 'Total Tunai Kasir' }}</span>
                                        <span class="font-extrabold text-maroon">Rp{{ number_format($o['total'], 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                @if ($o['catatan'])
                                    <p class="mt-2 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-[11px] font-semibold px-2.5 py-2">📝 {{ $o['catatan'] }}</p>
                                @endif

                                <form action="{{ route('kasir.kds.status', $o['id']) }}" method="POST" class="mt-3 flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="{{ $k['next'] }}"
                                        @if ($k['next'] === 'completed' && ! $o['lunas']) onclick="return confirm('Terima pembayaran Rp {{ number_format($o['total'], 0, ',', '.') }} untuk {{ $o['kode'] }}?')" @endif
                                        class="flex-1 py-2.5 rounded-xl text-white text-xs font-bold transition active:scale-[0.98] {{ $g['btn'] }}">{{ $k['aksi'] }}</button>
                                    @if ($k['status'] === 'pending')
                                        <button type="submit" name="status" value="canceled" onclick="return confirm('Tolak pesanan {{ $o['kode'] }}?')"
                                            class="shrink-0 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-red-50 hover:text-red-600 text-slate-600 text-xs font-bold transition">Tolak</button>
                                    @endif
                                </form>
                            </article>
                        @empty
                            <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-white/60 text-center px-4 py-10">
                                <p class="text-2xl mb-1">{{ ['pending' => '☕', 'accepted' => '📋', 'preparing' => '🍳', 'ready' => '🛎️'][$k['status']] }}</p>
                                <p class="text-xs font-bold text-slate-400">Tidak ada pesanan</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        const pendingNow = {{ count($kolom[0]['orders']) }};
        const clock = document.getElementById('clock');
        (function tick() { clock.textContent = new Date().toLocaleTimeString('id-ID'); setTimeout(tick, 1000); })();

        // Filter POS / PO (disimpan agar tetap setelah auto-reload)
        let filter = sessionStorage.getItem('wc_kds_filter') || 'semua';
        function terapkanFilter() {
            document.querySelectorAll('[data-filter]').forEach(x => {
                const on = x.dataset.filter === filter;
                ['bg-maroon', 'text-white', 'border-maroon'].forEach(c => x.classList.toggle(c, on));
                ['bg-white', 'text-slate-700', 'border-slate-200'].forEach(c => x.classList.toggle(c, !on));
            });
            document.querySelectorAll('[data-order]').forEach(a => a.classList.toggle('hidden', filter !== 'semua' && a.dataset.tipe !== filter));
        }
        document.querySelectorAll('[data-filter]').forEach(b => b.addEventListener('click', () => {
            filter = b.dataset.filter; sessionStorage.setItem('wc_kds_filter', filter); terapkanFilter();
        }));
        terapkanFilter();

        // Sound alert pesanan baru
        let soundOn = localStorage.getItem('wc_kds_sound') !== 'off';
        const soundBtn = document.getElementById('soundBtn');
        function paintSound() {
            soundBtn.innerHTML = soundOn ? '🔔 <span class="hidden sm:inline">Sound Alert: ON</span>' : '🔕 <span class="hidden sm:inline">Sound Alert: OFF</span>';
            soundBtn.className = 'inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-xs font-bold transition ' + (soundOn ? 'bg-amber-50 border-amber-200 text-amber-700' : 'bg-white border-slate-200 text-slate-500');
            soundBtn.setAttribute('aria-pressed', soundOn);
        }
        function beep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)(), o = ctx.createOscillator(), g = ctx.createGain();
                o.type = 'sine'; o.frequency.value = 880; g.gain.value = 0.15;
                o.connect(g); g.connect(ctx.destination); o.start(); o.stop(ctx.currentTime + 0.25);
            } catch {}
        }
        soundBtn.addEventListener('click', () => { soundOn = !soundOn; paintSound(); if (soundOn) beep(); localStorage.setItem('wc_kds_sound', soundOn ? 'on' : 'off'); });
        paintSound();
        const last = Number(sessionStorage.getItem('wc_kds_pending_tefa') ?? pendingNow);
        if (soundOn && pendingNow > last) beep();
        sessionStorage.setItem('wc_kds_pending_tefa', pendingNow);

        setInterval(() => { if (!document.hidden) location.reload(); }, 20000);
    </script>
@endpush
