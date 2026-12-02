<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Kasir TEFA Wikrama Cafe Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { maroon: { DEFAULT: '#700028', dark: '#52001d', soft: '#fbeef2' }, sidebar: '#1F2737' },
                    fontFamily: { mono: ['JetBrains Mono', 'monospace'] },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar { scrollbar-width: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        input[type=number]::-webkit-inner-spin-button { opacity: .4; }
    </style>
    @stack('styles')
</head>

@php
    $shiftAktif = $activeShift ?? \App\Models\Shift::active();
    $antreanDapur = \App\Models\Order::whereIn('status', ['pending', 'accepted', 'preparing'])->count();
    $kasirJaga = $shiftAktif?->petugas->firstWhere('peran', 'Kasir') ?? $shiftAktif?->petugas->first();
    $navKasir = [
        ['route' => 'kasir.pos', 'aktif' => 'kasir.pos*', 'label' => 'Kasir POS', 'icon' => 'M3 10h18M7 15h2m4 0h4M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z'],
        ['route' => 'kasir.kds', 'aktif' => 'kasir.kds*', 'label' => 'Kitchen Display', 'icon' => 'M6 3v7a2 2 0 002 2v9M10 3v7M8 3v7M18 21V3c-2 2-3 5-3 8h3', 'badge' => $antreanDapur],
    ];
@endphp

<body class="bg-[#F6F7F9] text-slate-800 antialiased">

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 w-[248px] bg-sidebar text-slate-300 flex flex-col z-50 -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="px-4 pt-5 pb-4">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-10 h-10 shrink-0 bg-maroon text-white rounded-xl flex items-center justify-center shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 3v7a2 2 0 002 2v9M10 3v7M8 3v7M18 21V3c-2 2-3 5-3 8h3" /></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block font-extrabold text-white leading-tight truncate">Wikrama Cafe Hotel</span>
                        <span class="flex items-center gap-1.5 text-[11px] text-slate-400 truncate">
                            <span class="w-1.5 h-1.5 rounded-full {{ $shiftAktif ? 'bg-emerald-400' : 'bg-slate-500' }}"></span>
                            {{ $shiftAktif ? \App\Models\Shift::LABEL[$shiftAktif->nama_shift] . ' • Kasir 01' : 'Belum ada shift aktif' }}
                        </span>
                    </span>
                </div>
                <button type="button" data-close-sidebar aria-label="Tutup menu" class="lg:hidden w-8 h-8 shrink-0 rounded-lg bg-white/10 text-slate-200 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
            </div>
            <div class="mt-4 flex items-center justify-between gap-2 bg-white/5 border border-white/10 rounded-xl px-3 py-2.5">
                <span class="text-[10px] font-bold leading-tight tracking-wide text-slate-300">UNIT PRODUKSI<br>KEJURUAN</span>
                <span class="text-[10px] font-bold bg-maroon text-white rounded-md px-2 py-1">TEFA Culinary</span>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-1 text-sm font-semibold no-scrollbar">
            <p class="px-3 pb-2 text-[10px] font-bold tracking-widest text-slate-500">OPERASIONAL CAFE</p>
            @if (! $shiftAktif)
                <a href="{{ route('kasir.shift.start') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('kasir.shift.start') ? 'bg-maroon text-white shadow-lg shadow-black/20' : 'hover:bg-white/5' }}">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.36-1.86M17 20H7m10 0v-2c0-.66-.13-1.28-.36-1.86M7 20H2v-2a3 3 0 015.36-1.86M7 20v-2c0-.66.13-1.28.36-1.86m0 0a5 5 0 019.28 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Formulir Petugas Jaga
                </a>
            @endif
            @foreach ($navKasir as $nav)
                <a href="{{ route($nav['route']) }}"
                    class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs($nav['aktif']) ? 'bg-maroon text-white shadow-lg shadow-black/20' : 'hover:bg-white/5' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon'] }}" /></svg>
                        {{ $nav['label'] }}
                    </span>
                    @if (($nav['badge'] ?? 0) > 0)
                        <span class="text-[10px] font-bold bg-orange-500 text-white min-w-[20px] text-center px-1.5 py-0.5 rounded-full">{{ $nav['badge'] }}</span>
                    @endif
                </a>
            @endforeach

            <p class="px-3 pt-5 pb-2 text-[10px] font-bold tracking-widest text-slate-500">PROSEDUR AKHIR SHIFT</p>
            <a href="{{ route('kasir.shift') }}"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('kasir.shift') ? 'bg-maroon text-white shadow-lg shadow-black/20' : 'hover:bg-white/5' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    Tutup Kasir / Shift
                </span>
                @if ($shiftAktif)
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                @endif
            </a>

            @if (auth()->user()?->role === 'admin')
                <a href="{{ route('admin.menu.index') }}" class="mt-2 flex items-center gap-3 px-3 py-2.5 rounded-xl transition hover:bg-white/5">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali ke Panel Admin
                </a>
            @endif
        </nav>

        <!-- Tim petugas jaga -->
        <div class="px-3 pb-4 pt-3 border-t border-white/10 space-y-3">
            @if ($shiftAktif)
                <div class="rounded-xl bg-white/5 border border-white/10 p-3">
                    <p class="text-[10px] font-bold tracking-widest text-slate-500 mb-2">TIM BERTUGAS ({{ $shiftAktif->petugas->count() }})</p>
                    <div class="space-y-2 max-h-36 overflow-y-auto no-scrollbar">
                        @foreach ($shiftAktif->petugas as $p)
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-7 h-7 shrink-0 rounded-full bg-white/10 text-white text-[10px] font-bold flex items-center justify-center">{{ $p->inisial }}</span>
                                <span class="min-w-0">
                                    <span class="block text-xs font-bold text-white truncate">{{ $p->nama }}</span>
                                    <span class="block text-[10px] text-slate-400 truncate">{{ $p->peran }}{{ $p->kelas ? ' • ' . $p->kelas : '' }}</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold text-slate-400 hover:bg-white/5 hover:text-white transition">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>
    <div id="sidebarBackdrop" data-close-sidebar class="hidden fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

    <div class="lg:ml-[248px] min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200/80">
            <div class="flex items-center justify-between gap-3 px-4 lg:px-6 h-16">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="burger" type="button" aria-label="Buka menu" aria-controls="sidebar"
                        class="lg:hidden w-10 h-10 shrink-0 rounded-xl bg-white border border-slate-200 text-slate-700 flex items-center justify-center active:scale-95 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">@yield('heading')</h1>
                        <p class="hidden sm:block text-xs text-slate-500 truncate">@yield('subheading')</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    @yield('actions')
                    @if ($shiftAktif)
                        <span class="hidden md:inline-flex items-center gap-2 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold px-3 py-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ \App\Models\Shift::LABEL[$shiftAktif->nama_shift] }} Aktif{{ $kasirJaga ? ' (Kasir: ' . $kasirJaga->nama . ')' : '' }}
                        </span>
                    @endif
                    <span class="hidden sm:flex items-center gap-2">
                        <span class="text-right leading-tight">
                            <span class="block text-xs font-bold text-slate-900">{{ $kasirJaga?->nama ?? auth()->user()?->name }}</span>
                            <span class="block text-[10px] text-slate-500">{{ $kasirJaga ? $kasirJaga->peran . ($kasirJaga->kelas ? ' • ' . $kasirJaga->kelas : '') : ucfirst(auth()->user()?->role ?? '') }}</span>
                        </span>
                        <span class="w-9 h-9 rounded-full bg-maroon text-white text-xs font-bold flex items-center justify-center">{{ $kasirJaga?->inisial ?? strtoupper(mb_substr(auth()->user()?->name ?? 'K', 0, 2)) }}</span>
                    </span>
                </div>
            </div>
        </header>

        @if (session('success') || session('error') || $errors->any())
            <div class="px-4 lg:px-6 pt-4 space-y-2">
                @if (session('success'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm font-semibold px-4 py-3">✓ {{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm font-semibold px-4 py-3">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 text-red-700 text-sm font-semibold px-4 py-3">{{ $errors->first() }}</div>
                @endif
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        (() => {
            const sb = document.getElementById('sidebar'), bd = document.getElementById('sidebarBackdrop');
            const open = () => { sb.classList.remove('-translate-x-full'); bd.classList.remove('hidden'); document.body.style.overflow = 'hidden'; };
            const close = () => { sb.classList.add('-translate-x-full'); bd.classList.add('hidden'); document.body.style.overflow = ''; };
            document.getElementById('burger').addEventListener('click', open);
            document.querySelectorAll('[data-close-sidebar]').forEach(el => el.addEventListener('click', close));
            document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
            window.matchMedia('(min-width: 1024px)').addEventListener('change', e => { if (e.matches) close(); });
        })();
        window.rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    </script>
    @stack('scripts')
</body>

</html>
