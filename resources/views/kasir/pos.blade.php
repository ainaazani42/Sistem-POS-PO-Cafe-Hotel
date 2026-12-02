@extends('kasir.layout')

@section('title', 'Kasir POS')
@section('heading', 'Sistem Kasir & PO Cafe Hotel Wikrama')
@section('subheading', 'Transaksi walk-in tunai • otomatis diteruskan ke Kitchen Display')

@php
    $kategoriLabel = ['makanan' => 'Makanan Berat', 'minuman' => 'Minuman Segar', 'snack' => 'Snack & Pastry'];
    $kategoriIkon = ['makanan' => '🍛', 'minuman' => '🧋', 'snack' => '🥐'];
    $kategoriWarna = ['makanan' => 'from-orange-100 to-amber-50', 'minuman' => 'from-sky-100 to-cyan-50', 'snack' => 'from-rose-100 to-pink-50'];
@endphp

@section('content')
    <main class="flex-1 flex flex-col lg:flex-row lg:h-[calc(100vh-4rem)] lg:overflow-hidden">

        <!-- Katalog menu -->
        <section class="flex-1 min-w-0 flex flex-col lg:overflow-hidden">
            <div class="px-4 lg:px-6 pt-5 pb-3 space-y-3">
                <div class="relative">
                    <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" /><path d="M21 21l-4.35-4.35" /></svg>
                    <input id="cariMenu" type="search" placeholder="Cari menu makanan, minuman, snack..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
                </div>
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                    <button type="button" data-kategori="semua" class="kat-btn shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border text-xs font-bold transition bg-maroon text-white border-maroon">▦ Semua Menu</button>
                    @foreach ($kategoriLabel as $kode => $label)
                        <button type="button" data-kategori="{{ $kode }}" class="kat-btn shrink-0 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border text-xs font-bold transition bg-white text-slate-700 border-slate-200 hover:border-slate-300">{{ $kategoriIkon[$kode] }} {{ $label }}</button>
                    @endforeach
                    <span id="jumlahMenu" class="shrink-0 ml-auto pl-3 border-l border-slate-200 text-xs font-semibold text-slate-500">{{ $menus->count() }} Menu Tersedia</span>
                </div>
            </div>

            <div class="flex-1 lg:overflow-y-auto px-4 lg:px-6 pb-6">
                <div id="gridMenu" class="grid grid-cols-2 sm:grid-cols-3 2xl:grid-cols-4 gap-4">
                    @foreach ($menus as $menu)
                        <article data-menu data-id="{{ $menu->id }}" data-kategori="{{ $menu->kategori }}" data-nama="{{ strtolower($menu->nama_menu) }}"
                            class="group bg-white rounded-2xl border border-slate-200/80 shadow-sm p-2.5 flex flex-col hover:shadow-md hover:border-slate-300 transition">
                            <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-gradient-to-br {{ $kategoriWarna[$menu->kategori] ?? 'from-slate-100 to-slate-50' }} flex items-center justify-center text-5xl">
                                @if ($menu->gambar_url)
                                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                                @else
                                    <span class="group-hover:scale-110 transition">{{ $kategoriIkon[$menu->kategori] ?? '🍽️' }}</span>
                                @endif
                                @php $sisaPo = max(0, $menu->kuota_po - $menu->terjual_po); @endphp
                                <span class="absolute top-2 left-2 text-[10px] font-bold rounded-full px-2 py-0.5 bg-white/90 {{ $sisaPo > 0 ? 'text-emerald-700' : 'text-amber-700' }}">
                                    {{ $sisaPo > 0 ? 'Kuota PO: ' . $sisaPo : 'PO Habis' }}
                                </span>
                            </div>
                            <div class="px-1 pt-2.5 flex-1">
                                <h3 class="text-sm font-bold text-slate-900 leading-snug line-clamp-2">{{ $menu->nama_menu }}</h3>
                                <p class="text-[11px] text-slate-500 truncate">{{ $kategoriLabel[$menu->kategori] ?? ucfirst($menu->kategori) }}</p>
                            </div>
                            <div class="px-1 pt-2 flex items-center justify-between gap-2">
                                <span class="text-sm font-extrabold text-maroon">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                <button type="button" data-tambah="{{ $menu->id }}" aria-label="Tambah {{ $menu->nama_menu }}"
                                    class="w-8 h-8 rounded-lg bg-maroon hover:bg-maroon-dark text-white text-lg font-bold flex items-center justify-center shadow-sm active:scale-90 transition">+</button>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div id="menuKosong" class="{{ $menus->isEmpty() ? '' : 'hidden' }} rounded-2xl border-2 border-dashed border-slate-200 bg-white/60 text-center px-4 py-16">
                    <p class="text-3xl mb-2">🍽️</p>
                    <p class="text-sm font-bold text-slate-500">Menu tidak ditemukan / belum ada menu aktif.</p>
                </div>
            </div>
        </section>

        <!-- Ringkasan pesanan -->
        <aside class="w-full lg:w-[380px] xl:w-[400px] shrink-0 bg-white border-t lg:border-t-0 lg:border-l border-slate-200 flex flex-col lg:h-full">
            <div class="px-5 pt-4 pb-3 border-b border-slate-100">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="flex items-center gap-2 text-lg font-extrabold text-slate-900">
                        <svg class="w-5 h-5 text-maroon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M8 7h8M8 11h8M8 15h5" /></svg>
                        Pesanan <span id="noPesanan">#{{ str_pad($nextNo, 3, '0', STR_PAD_LEFT) }}</span>
                    </h2>
                    <button type="button" id="hapusSemua" class="text-xs font-bold text-red-600 hover:text-red-700">🗑 Hapus</button>
                </div>
                <div class="mt-3 flex items-center justify-between gap-2">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 text-xs font-bold text-slate-700">Dine-in</span>
                    <span id="jamSekarang" class="font-mono text-[11px] text-slate-500">--:-- WIB</span>
                </div>
                <input id="namaPelanggan" type="text" maxlength="100" placeholder="Nama pelanggan (opsional)"
                    class="mt-3 w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
            </div>

            <div id="daftarItem" class="flex-1 lg:overflow-y-auto px-5 py-4 space-y-3 min-h-[160px]"></div>

            <div class="border-t border-slate-100 px-5 pt-3 pb-5 space-y-3">
                <input id="catatan" type="text" maxlength="255" placeholder="Catatan untuk dapur (mis. pedas sedang, less sugar)"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
                <div class="space-y-1 text-xs text-slate-500">
                    <div class="flex justify-between"><span>Subtotal (<span id="jumlahItem">0</span> Item)</span><span id="subtotal" class="font-mono">Rp 0</span></div>
                </div>
                <div class="flex items-end justify-between">
                    <span class="text-sm font-bold text-slate-900">Grand Total</span>
                    <span id="grandTotal" class="text-3xl font-extrabold text-maroon tracking-tight">Rp 0</span>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 space-y-3">
                    <div class="flex items-center justify-between text-[11px] font-bold">
                        <span class="text-slate-700">💵 Metode: Tunai (Cash Only)</span>
                        <span id="statusUang" class="text-amber-600">Masukkan Uang</span>
                    </div>
                    <div id="uangCepat" class="grid grid-cols-3 gap-2"></div>
                    <div class="flex items-center justify-between gap-3">
                        <label for="uangDiterima" class="text-xs text-slate-500">Uang Diterima:</label>
                        <div class="relative w-40">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                            <input id="uangDiterima" type="number" min="0" step="500" inputmode="numeric" placeholder="0"
                                class="w-full pl-9 pr-3 py-2 rounded-lg border border-slate-200 bg-white text-right text-sm font-extrabold focus:outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
                        </div>
                    </div>
                    <div id="kotakKembalian" class="flex items-center justify-between rounded-lg border px-3 py-2.5 bg-emerald-50 border-emerald-200 text-emerald-700">
                        <span id="labelKembalian" class="text-xs font-bold">✓ Kembalian:</span>
                        <span id="kembalian" class="text-lg font-extrabold">Rp 0</span>
                    </div>
                </div>

                <button type="button" id="bayarBtn" disabled
                    class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-maroon hover:bg-maroon-dark disabled:bg-slate-300 disabled:shadow-none text-white text-base font-extrabold py-4 shadow-lg shadow-maroon/25 transition active:scale-[0.99]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    <span id="bayarLabel">Bayar & Cetak Struk (F9)</span>
                </button>
            </div>
        </aside>
    </main>

    <!-- Modal transaksi berhasil -->
    <div id="modalSukses" class="hidden fixed inset-0 z-[60] bg-slate-900/50 flex items-center justify-center p-4">
        <div class="w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6 text-center">
            <span class="mx-auto w-14 h-14 rounded-full bg-emerald-100 text-emerald-600 text-2xl flex items-center justify-center">✓</span>
            <h3 class="mt-3 text-lg font-extrabold text-slate-900">Pembayaran Berhasil</h3>
            <p id="suksesKode" class="text-xs font-mono text-slate-500"></p>
            <div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3">
                <p class="text-[11px] font-bold text-emerald-700">KEMBALIAN</p>
                <p id="suksesKembalian" class="text-3xl font-extrabold text-emerald-700">Rp 0</p>
            </div>
            <p class="mt-3 text-xs text-slate-500">Pesanan sudah diteruskan ke Kitchen Display.</p>
            <div class="mt-5 grid grid-cols-2 gap-2">
                <a id="suksesStruk" href="#" target="_blank" class="rounded-xl border border-slate-200 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">🖨 Cetak Ulang</a>
                <button type="button" id="pesananBaru" class="rounded-xl bg-maroon hover:bg-maroon-dark py-3 text-sm font-bold text-white">Pesanan Baru</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const MENU = @json($menuData);
        const URL_CHECKOUT = @json(route('kasir.pos.store'));
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;

        const cart = new Map();
        let uangManual = false, kategoriAktif = 'semua', memproses = false;
        const $ = id => document.getElementById(id);
        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        const hitung = () => {
            let subtotal = 0, qty = 0;
            cart.forEach((q, id) => { subtotal += MENU[id].harga * q; qty += q; });
            return { subtotal, qty, total: subtotal };
        };

        function saranUang(total) {
            if (!total) return [];
            const s = new Set([total]);
            [10000, 20000, 50000, 100000].forEach(k => s.add(Math.ceil(total / k) * k));
            return [...s].sort((a, b) => a - b).slice(0, 3);
        }

        function render() {
            const { subtotal, qty, total } = hitung();
            const list = $('daftarItem');
            if (!cart.size) {
                list.innerHTML = `<div class="h-full flex flex-col items-center justify-center text-center py-10 text-slate-400">
                    <span class="text-4xl mb-2">🧾</span><p class="text-sm font-bold">Belum ada item</p><p class="text-xs">Klik tombol + pada menu untuk menambah pesanan.</p></div>`;
            } else {
                list.innerHTML = [...cart].map(([id, q]) => {
                    const m = MENU[id];
                    return `<div class="rounded-xl bg-slate-50 border border-slate-100 p-3">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-sm font-bold text-slate-900 leading-snug">${esc(m.nama)}</p>
                            <p class="shrink-0 text-sm font-extrabold text-slate-900">${rupiah(m.harga * q)}</p>
                        </div>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="font-mono text-[11px] text-slate-500">@ ${rupiah(m.harga)}</span>
                            <div class="flex items-center rounded-lg border border-slate-200 bg-white">
                                <button type="button" data-kurang="${id}" class="w-8 h-8 text-slate-600 hover:text-maroon font-bold">−</button>
                                <span class="w-7 text-center text-sm font-bold">${q}</span>
                                <button type="button" data-tambah="${id}" class="w-7 h-7 mr-0.5 rounded-md bg-maroon text-white font-bold">+</button>
                            </div>
                        </div>
                    </div>`;
                }).join('');
            }

            $('jumlahItem').textContent = qty;
            $('subtotal').textContent = rupiah(subtotal);
            $('grandTotal').textContent = rupiah(total);

            const saran = saranUang(total);
            const uangInput = $('uangDiterima');
            if (!uangManual) uangInput.value = total || '';
            const uang = Number(uangInput.value || 0);
            $('uangCepat').innerHTML = saran.map((v, i) => `<button type="button" data-uang="${v}"
                class="rounded-lg border px-2 py-2 text-[11px] font-bold leading-tight transition ${uang === v ? 'bg-maroon-soft border-maroon/40 text-maroon' : 'bg-white border-slate-200 text-slate-700 hover:border-slate-300'}">
                ${i === 0 ? 'Pas<br>(' + rupiah(v) + ')' : rupiah(v)}</button>`).join('');

            const kembali = uang - total, cukup = total > 0 && kembali >= 0;
            $('kembalian').textContent = rupiah(Math.abs(kembali));
            $('labelKembalian').textContent = cukup || !total ? '✓ Kembalian:' : '⚠ Uang Kurang:';
            $('kotakKembalian').className = 'flex items-center justify-between rounded-lg border px-3 py-2.5 ' + (cukup || !total ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-red-50 border-red-200 text-red-700');
            $('statusUang').textContent = !total ? 'Masukkan Item' : (cukup ? 'Uang Pas Tersedia' : 'Uang Kurang');
            $('statusUang').className = cukup ? 'text-emerald-600' : 'text-amber-600';
            $('bayarBtn').disabled = !cukup || memproses;
        }

        function ubah(id, delta) {
            const q = (cart.get(id) ?? 0) + delta;
            q > 0 ? cart.set(id, Math.min(q, 99)) : cart.delete(id);
            render();
        }

        document.addEventListener('click', e => {
            const t = e.target.closest('[data-tambah],[data-kurang],[data-uang]');
            if (!t) return;
            if (t.dataset.tambah) ubah(Number(t.dataset.tambah), 1);
            if (t.dataset.kurang) ubah(Number(t.dataset.kurang), -1);
            if (t.dataset.uang) { uangManual = true; $('uangDiterima').value = t.dataset.uang; render(); }
        });
        $('uangDiterima').addEventListener('input', () => { uangManual = true; render(); });
        $('hapusSemua').addEventListener('click', () => { if (cart.size && confirm('Hapus semua item pesanan?')) reset(); });

        // Filter kategori & pencarian
        function saring() {
            const q = $('cariMenu').value.trim().toLowerCase();
            let n = 0;
            document.querySelectorAll('[data-menu]').forEach(el => {
                const tampil = (kategoriAktif === 'semua' || el.dataset.kategori === kategoriAktif) && el.dataset.nama.includes(q);
                el.classList.toggle('hidden', !tampil);
                n += tampil;
            });
            $('jumlahMenu').textContent = n + ' Menu Tersedia';
            $('menuKosong').classList.toggle('hidden', n > 0);
        }
        $('cariMenu').addEventListener('input', saring);
        document.querySelectorAll('.kat-btn').forEach(b => b.addEventListener('click', () => {
            kategoriAktif = b.dataset.kategori;
            document.querySelectorAll('.kat-btn').forEach(x => {
                const on = x === b;
                ['bg-maroon', 'text-white', 'border-maroon'].forEach(c => x.classList.toggle(c, on));
                ['bg-white', 'text-slate-700', 'border-slate-200'].forEach(c => x.classList.toggle(c, !on));
            });
            saring();
        }));

        function reset() {
            cart.clear(); uangManual = false;
            $('namaPelanggan').value = ''; $('catatan').value = '';
            render();
        }

        async function bayar() {
            const { total } = hitung();
            const uang = Number($('uangDiterima').value || 0);
            if (memproses || !cart.size || uang < total) return;
            memproses = true; $('bayarLabel').textContent = 'Memproses...'; render();
            const struk = window.open('', '_blank'); // dibuka saat klik agar tidak diblokir popup blocker
            try {
                const res = await fetch(URL_CHECKOUT, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify({
                        items: [...cart].map(([id, qty]) => ({ id, qty })),
                        uang_diterima: uang,
                        nama_pelanggan: $('namaPelanggan').value.trim() || null,
                        catatan: $('catatan').value.trim() || null,
                    }),
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Transaksi gagal disimpan.');
                if (struk) struk.location = data.struk_url;
                $('suksesKode').textContent = data.kode;
                $('suksesKembalian').textContent = rupiah(data.kembalian);
                $('suksesStruk').href = data.struk_url;
                $('noPesanan').textContent = '#' + String(data.next_no).padStart(3, '0');
                $('modalSukses').classList.remove('hidden');
                reset();
            } catch (err) {
                if (struk) struk.close();
                alert(err.message);
            } finally {
                memproses = false; $('bayarLabel').textContent = 'Bayar & Cetak Struk (F9)'; render();
            }
        }
        $('bayarBtn').addEventListener('click', bayar);
        $('pesananBaru').addEventListener('click', () => $('modalSukses').classList.add('hidden'));
        document.addEventListener('keydown', e => {
            if (e.key === 'F9') { e.preventDefault(); bayar(); }
            if (e.key === 'Escape') $('modalSukses').classList.add('hidden');
        });

        (function jam() { $('jamSekarang').textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB'; setTimeout(jam, 15000); })();
        render();
    </script>
@endpush
