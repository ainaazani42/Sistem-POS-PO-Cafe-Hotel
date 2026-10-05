@php
    $langkah = [
        ['Pilih Menu & Pre-Order', 'Tentukan hidangan dan pilih jam istirahat pengambilan (Sesi 1 atau Sesi 2).'],
        ['Dapatkan Kode Tiket PO', 'Sistem mengeluarkan nomor antrean digital & ringkasan pesanan otomatis.'],
        ['Ambil di Counter Jalur Cepat', 'Datang ke Counter Cafe Wikrama tanpa perlu antre panjang berdesakan.'],
        ['Bayar Tunai di Kasir', 'Selesaikan pembayaran langsung secara cash saat serah terima hidangan.'],
    ];
@endphp

<!-- ALUR PRE-ORDER -->
<section id="alur" class="bg-[#F8F9FB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 lg:pb-16 pt-3">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
            @foreach ($langkah as $i => [$judul, $desc])
                <div class="flex items-start gap-3.5">
                    <span class="w-8 h-8 shrink-0 rounded-lg bg-[#FFEAEF] text-[#6B0020] flex items-center justify-center font-extrabold text-sm shadow-xs">{{ $i + 1 }}</span>
                    <div>
                        <p class="text-sm font-bold text-slate-900 tracking-tight">{{ $judul }}</p>
                        <p class="text-[11px] sm:text-xs text-slate-500 mt-1 leading-relaxed">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

