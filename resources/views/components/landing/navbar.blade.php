@php
    $nav = [['#beranda', 'Beranda'], ['#menu', 'Menu Unggulan'], ['#alur', 'Alur Pre-Order'], ['#lokasi', 'Lokasi Counter']];
@endphp

<!-- NAVBAR -->
<header id="mainNavbar" class="bg-white sticky top-0 z-50 border-b border-slate-100 transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 lg:h-[72px] flex items-center justify-between gap-4">
        <a href="#beranda" class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 shrink-0 bg-[#6B0020] text-white rounded-xl flex items-center justify-center shadow-sm">
                <!-- Fork & Knife crossed icon matching screenshot -->
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M18 2v8a3 3 0 0 1-3 3h-1m0 0v9m0-9H8m6 0a3 3 0 0 1-3-3V2M6 2v7a3 3 0 0 0 3 3m-3-10h6M6 21v-9"/>
                </svg>
            </div>
            <div class="min-w-0">
                <span class="block font-bold text-sm sm:text-base leading-tight text-slate-900 tracking-tight">Wikrama Cafe Hotel</span>
                <p class="text-[11px] sm:text-xs text-slate-500 leading-none mt-1">Perhotelan SMK Wikrama Bogor</p>
            </div>
        </a>

        <nav id="desktopNav" class="hidden lg:flex items-center gap-8 text-sm font-medium text-slate-600">
            @foreach ($nav as $i => [$href, $label])
                <a href="{{ $href }}" data-nav-link="{{ $href }}" class="nav-item transition-colors py-1 {{ $i === 0 ? 'text-[#6B0020] font-bold border-b-2 border-[#6B0020]' : 'hover:text-[#6B0020]' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <a href="#akses" id="navMasukBtn" class="bg-[#6B0020] hover:bg-[#520018] text-white text-xs sm:text-sm font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Masuk / Daftar</span>
            </a>
            <button id="menuBtn" type="button" aria-label="Buka menu" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>
    <nav id="mobileNav" class="hidden lg:hidden border-t border-slate-100 bg-white px-4 py-3 shadow-lg">
        @foreach ($nav as [$href, $label])
            <a href="{{ $href }}" class="block py-2.5 text-sm font-semibold text-slate-700 hover:text-[#6B0020] border-b border-slate-50 last:border-0">{{ $label }}</a>
        @endforeach
        <a href="#akses" class="mt-3 w-full bg-[#6B0020] text-white text-xs font-bold py-2.5 rounded-xl flex items-center justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Masuk / Daftar Akun</span>
        </a>
    </nav>
</header>

<script>
        document.getElementById('menuBtn').addEventListener('click', () => document.getElementById('mobileNav').classList.toggle('hidden'));
        document.querySelectorAll('#mobileNav a').forEach(a => a.addEventListener('click', () => document.getElementById('mobileNav').classList.add('hidden')));
</script>
