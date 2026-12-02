<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wikrama Cafe Hotel - Pre-Order & Kasir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#6B0020',
                        'brand-dark': '#520018',
                        accent: '#B84A00',
                        'navy-dark': '#2A3045',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        section[id] { scroll-margin-top: 4.5rem; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-[#6B0020]/10 selection:text-[#6B0020]">

    <x-landing.navbar />
    <x-landing.hero />
    <x-landing.menu-unggulan :menus="$menus" :featured="$featured" />
    <x-landing.alur-preorder />
    <x-landing.akses />
    <x-landing.lokasi />
    <x-landing.footer />
    <x-landing.cart-fab />
    <x-landing.active-order />
    <x-cart.drawer />

    <!-- MODAL LUPA SANDI -->
    <div id="forgotPasswordModal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs transition-opacity" role="dialog" aria-modal="true" aria-labelledby="modalForgotTitle">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 transform transition-all space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-pink-100 text-[#6B0020] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <div>
                <h3 id="modalForgotTitle" class="text-lg font-bold text-slate-900 tracking-tight">Lupa Kata Sandi Akun?</h3>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                    Untuk menjaga keamanan data sekolah, pengaturan ulang (reset) kata sandi siswa &amp; guru dilakukan langsung oleh staf pengelola POS Wikrama Cafe.
                </p>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs text-slate-700 space-y-2">
                <p class="font-bold text-slate-900">Silakan hubungi:</p>
                <p>📍 <b>Lokasi:</b> Gedung Teaching Factory Lantai 1 (Lobi Edotel Wikrama)</p>
                <p>💬 <b>WhatsApp Hotline:</b> 0812-8800-WIKRAMA</p>
                <p>📞 <b>Telp Internal:</b> Ext. 104 (Unit Kuliner)</p>
            </div>
            <div class="pt-2">
                <button type="button" id="closeForgotModalBtn" class="w-full bg-[#6B0020] hover:bg-[#520018] text-white text-xs font-bold py-3 rounded-xl transition">
                    Mengerti &amp; Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL BUKTI PESANAN / TIKET PO -->
    <div id="orderReceiptModal" class="fixed inset-0 z-[80] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="modalReceiptTitle">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-slate-100 my-8 space-y-5">
            <div class="text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 id="modalReceiptTitle" class="text-xl font-extrabold text-slate-900 tracking-tight">Pre-Order Berhasil Diterbitkan!</h3>
                <p class="text-xs text-slate-500 mt-1">Simpan kode tiket ini untuk ditunjukkan saat pengambilan hidangan.</p>
            </div>

            <!-- Tiket Card -->
            <div class="bg-gradient-to-br from-[#6B0020] to-[#450014] text-white rounded-2xl p-5 text-center shadow-md">
                <p class="text-[10px] font-bold tracking-[0.2em] text-white/70 uppercase">Nomor Antrean Pre-Order</p>
                <p id="receiptAntrianNo" class="text-5xl font-extrabold tracking-tight mt-1">A001</p>
                <p id="receiptKodeTrx" class="text-xs font-semibold text-white/90 mt-2 bg-white/15 inline-block px-3 py-1 rounded-full">PO-XXXXXX</p>
            </div>

            <!-- Rincian Pesanan -->
            <div class="space-y-3 text-xs">
                <div class="flex justify-between py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Nama Pemesan:</span>
                    <span id="receiptNama" class="font-bold text-slate-800">-</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Sesi Pengambilan:</span>
                    <span id="receiptSesi" class="font-bold text-slate-800">-</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Total Pembayaran:</span>
                    <span id="receiptTotal" class="font-extrabold text-[#6B0020] text-sm">-</span>
                </div>
            </div>

            <!-- SOP Tunai -->
            <div class="bg-[#FFF3EC] border border-orange-100 rounded-xl p-3.5 text-xs text-slate-700 leading-relaxed">
                <p class="font-bold text-[#B84A00]">💵 SOP Pembayaran Tunai (Cash):</p>
                <p class="mt-0.5">Selesaikan pembayaran langsung secara <b>TUNAI (Cash)</b> di kasir Counter Cafe Wikrama saat serah terima hidangan.</p>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <button type="button" id="copyReceiptKodeBtn" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold py-3 rounded-xl transition">
                    Salin Kode Tiket
                </button>
                <button type="button" id="closeReceiptModalBtn" class="bg-[#6B0020] hover:bg-[#520018] text-white text-xs font-bold py-3 rounded-xl transition">
                    Selesai &amp; Tutup
                </button>
            </div>
        </div>
    </div>

    <x-cart.scripts :menus="$menus" />

</body>
</html>
