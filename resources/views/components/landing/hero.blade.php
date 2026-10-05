<!-- HERO -->
<section id="beranda" class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-center">
        <!-- Kolom Kiri -->
        <div class="space-y-6">
            <!-- Badge pill SMK Wikrama Bogor -->
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white border border-slate-200 rounded-full text-xs font-semibold text-slate-700 shadow-xs">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/>
                </svg>
                <span>SMK Wikrama Bogor</span>
            </div>

            <!-- Judul Besar 2 Baris -->
            <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-slate-900 leading-[1.18] tracking-tight">
                Cita Rasa Kuliner Hotel<br>
                <span class="text-[#6B0020]">Berstandar Industri</span> di Lingkungan Sekolah
            </h1>

            <!-- Paragraf Deskripsi -->
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-xl">
                Pesan makanan &amp; minuman kreasi siswa Jurusan Perhotelan SMK Wikrama. Praktis via Pre-Order (PO) ambil saat istirahat atau nikmati langsung di cafe.
            </p>

            <!-- Dua Tombol Aksi -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                <a href="#menu" id="heroBtnMenu" class="bg-[#6B0020] hover:bg-[#520018] text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-md transition-all flex items-center justify-center gap-2.5 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 3v7a2 2 0 002 2v9M10 3v7M8 3v7M18 21V3c-2 2-3 5-3 8h3"/></svg>
                    Lihat Menu &amp; Pre-Order
                </a>
                <button type="button" id="heroBtnGuest" class="bg-white hover:bg-slate-50 text-slate-800 font-bold text-sm px-5 py-3.5 rounded-xl border border-slate-200 shadow-xs transition-all flex items-center justify-center gap-2.5 whitespace-nowrap">
                    <span class="text-amber-500">⚡</span>
                    <span>Lanjutkan sebagai Tamu / Guest</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-orange-100 text-orange-600 shrink-0">Tanpa Ribet</span>
                </button>
            </div>

            <!-- Tiga Statistik -->
            <div class="border-t border-slate-200/80 pt-6 mt-8 max-w-lg grid grid-cols-3 gap-4">
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">100%</p>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Halal &amp; Higienis HACCP</p>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#B84A00] tracking-tight">07.00</p>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Freshly Baked Daily</p>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">15 Menit</p>
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-1">Jalur Cepat Ambil PO</p>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Kartu Putih Besar -->
        <div class="flex justify-center lg:justify-end">
            <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-4 sm:p-5 w-full max-w-[500px]">
                <div class="relative rounded-2xl overflow-hidden aspect-[4/3] bg-red-800">
                    <img src="{{ asset('images/hero-croissant.jpg') }}" alt="Croissant dan Kopi Latte Kuliner Wikrama" class="w-full h-full object-cover">
                </div>
                <!-- Card Notifikasi Bawah Foto -->
                <div class="mt-4 flex items-center gap-3.5 bg-white rounded-2xl border border-slate-100 p-3.5 shadow-sm">
                    <div class="w-10 h-10 rounded-full bg-[#FFF0E8] text-[#EA580C] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                    </div>
                    <div>
                        <p id="heroPoStatusTitle" class="text-xs sm:text-sm font-bold text-slate-900">Pre-Order Sesi 1 Dibuka!</p>
                        <p id="heroPoStatusSubtitle" class="text-[11px] sm:text-xs text-slate-500">Ambil saat istirahat pukul 09.45 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
