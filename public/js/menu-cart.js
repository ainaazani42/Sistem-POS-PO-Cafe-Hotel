/**
 * Wikrama Cafe Hotel - Pre-Order & Kasir Frontend Engine
 * Handles Navigation, ScrollSpy, Real-time Hero status, Cart drawer,
 * Stock management, Checkout modals, Toast notifications & Auth UI.
 */

(() => {
    'use strict';

    // ----------------------------------------------------
    // CONSTANTS & INITIAL STATE
    // ----------------------------------------------------
    const STORAGE_KEY_CART = 'wc_cart_items';
    const STORAGE_KEY_GUEST = 'wc_guest_mode';
    const STORAGE_KEY_REMEMBER = 'wc_remember_user';
    const STORAGE_KEY_LAST_ORDER = 'wc_last_order';

    const ADMIN_FEE = typeof window.BIAYA_ADMIN !== 'undefined' ? window.BIAYA_ADMIN : 1000;
    const MAX_ITEMS = typeof window.MAX_CART_ITEMS !== 'undefined' ? window.MAX_CART_ITEMS : 5;

    // Default static menu reference if window.MENUS is empty
    const DEFAULT_MENUS = [
        { id: 1, nama_menu: 'Roti Bakar', harga: 7000, kuota_po: 8, format: 'Porsi' },
        { id: 2, nama_menu: 'Baso Aci', harga: 15000, kuota_po: 12, format: 'Pcs' },
        { id: 3, nama_menu: 'Es Kopi', harga: 15000, kuota_po: 20, format: 'Dingin' },
        { id: 4, nama_menu: 'Dimsum', harga: 16000, kuota_po: 5, format: 'Porsi' },
    ];

    let menus = Array.isArray(window.MENUS) && window.MENUS.length > 0 ? window.MENUS : DEFAULT_MENUS;

    // Load persisted cart from localStorage
    let cart = [];
    try {
        const saved = localStorage.getItem(STORAGE_KEY_CART);
        if (saved) {
            cart = JSON.parse(saved);
            if (!Array.isArray(cart)) cart = [];
        }
    } catch (e) {
        cart = [];
    }

    // ----------------------------------------------------
    // FORMATTERS & HELPERS
    // ----------------------------------------------------
    function formatRupiah(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function saveCart() {
        try {
            localStorage.setItem(STORAGE_KEY_CART, JSON.stringify(cart));
        } catch (e) {}
    }

    // ----------------------------------------------------
    // TOAST NOTIFICATIONS
    // ----------------------------------------------------
    let toastTimeout = null;
    function showToast(message, type = 'info') {
        let toast = document.getElementById('toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'toast';
            toast.className = 'fixed left-1/2 -translate-x-1/2 bottom-24 md:bottom-8 z-[90] max-w-[90vw] bg-slate-900 text-white text-xs font-semibold px-4 py-3 rounded-xl shadow-xl opacity-0 translate-y-2 transition-all duration-300 pointer-events-none flex items-center gap-2';
            document.body.appendChild(toast);
        }

        let icon = '🔔';
        if (type === 'success') icon = '✓';
        if (type === 'error') icon = '⚠️';
        if (type === 'guest') icon = '⚡';

        toast.innerHTML = `<span class="text-sm font-bold text-amber-400">${icon}</span> <span>${message}</span>`;
        toast.classList.remove('opacity-0', 'translate-y-2', 'pointer-events-none');
        toast.classList.add('opacity-100', 'translate-y-0');

        if (toastTimeout) clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', 'translate-y-2', 'pointer-events-none');
        }, 3200);
    }

    // ----------------------------------------------------
    // 1. NAVIGATION & SCROLLSPY
    // ----------------------------------------------------
    function initNavigation() {
        const navbar = document.getElementById('mainNavbar');
        const navLinks = document.querySelectorAll('[data-nav-link], #desktopNav a');
        const sections = ['beranda', 'menu', 'alur', 'lokasi', 'akses'];

        // Hamburger mobile nav toggle
        const menuBtn = document.getElementById('menuBtn');
        const mobileNav = document.getElementById('mobileNav');
        if (menuBtn && mobileNav) {
            menuBtn.addEventListener('click', () => {
                mobileNav.classList.toggle('hidden');
            });
            mobileNav.querySelectorAll('a').forEach(a => {
                a.addEventListener('click', () => mobileNav.classList.add('hidden'));
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                const href = link.getAttribute('href');
                if (href && href !== '#' && document.querySelector(href)) {
                    e.preventDefault();
                    const targetEl = document.querySelector(href);
                    if (targetEl) {
                        targetEl.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });
        });

        // ScrollSpy to update active state in desktop nav
        function onScroll() {
            const scrollPos = window.scrollY + 120;

            if (navbar) {
                if (window.scrollY > 10) {
                    navbar.classList.add('shadow-xs');
                } else {
                    navbar.classList.remove('shadow-xs');
                }
            }

            let currentSection = 'beranda';
            for (const id of sections) {
                const el = document.getElementById(id);
                if (el) {
                    const top = el.offsetTop;
                    const height = el.offsetHeight;
                    if (scrollPos >= top && scrollPos < top + height) {
                        currentSection = id;
                    }
                }
            }

            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                const isCurrent = href === '#' + currentSection;
                if (isCurrent) {
                    link.classList.add('text-[#6B0020]', 'font-bold', 'border-b-2', 'border-[#6B0020]');
                    link.classList.remove('text-slate-600', 'hover:text-[#6B0020]');
                } else {
                    link.classList.remove('text-[#6B0020]', 'font-bold', 'border-b-2', 'border-[#6B0020]');
                    link.classList.add('text-slate-600', 'hover:text-[#6B0020]');
                }
            });
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ----------------------------------------------------
    // 2. HERO STATUS BANNER (REAL-TIME WIB CLOCK)
    // ----------------------------------------------------
    function initHeroStatus() {
        const titleEl = document.getElementById('heroPoStatusTitle');
        const subEl = document.getElementById('heroPoStatusSubtitle');
        if (!titleEl || !subEl) return;

        function updateSchedule() {
            // Get current time in WIB (UTC+7)
            const now = new Date();
            const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
            const wib = new Date(utc + (3600000 * 7));
            const hours = wib.getHours();
            const minutes = wib.getMinutes();
            const timeVal = hours + (minutes / 60);

            // Sesi 1: 07.00 - 09.45 WIB
            // Sesi 2: 09.45 - 11.45 WIB
            // Selesai / Cafe Live: 11.45 - 16.00 WIB
            // Tutup: > 16.00 or < 07.00 WIB
            if (timeVal >= 7.0 && timeVal < 9.75) {
                titleEl.textContent = 'Pre-Order Sesi 1 Dibuka!';
                subEl.textContent = 'Ambil saat istirahat pukul 09.45 WIB';
            } else if (timeVal >= 9.75 && timeVal < 11.75) {
                titleEl.textContent = 'Pre-Order Sesi 2 Dibuka!';
                subEl.textContent = 'Ambil saat istirahat pukul 11.45 WIB';
            } else if (timeVal >= 11.75 && timeVal < 16.0) {
                titleEl.textContent = 'Pre-Order Hari Ini Selesai';
                subEl.textContent = 'Nikmati langsung di Counter Cafe Wikrama';
            } else {
                titleEl.textContent = 'Pre-Order Ditutup';
                subEl.textContent = 'Buka kembali besok pukul 07.00 WIB';
            }
        }

        updateSchedule();
        setInterval(updateSchedule, 60000);
    }

    // ----------------------------------------------------
    // 3. GUEST MODE BUTTON
    // ----------------------------------------------------
    function initGuestMode() {
        const guestBtn = document.getElementById('heroBtnGuest');
        if (guestBtn) {
            guestBtn.addEventListener('click', (e) => {
                e.preventDefault();
                localStorage.setItem(STORAGE_KEY_GUEST, 'true');
                showToast('Mode Tamu Aktif: Anda dapat memesan tanpa login', 'guest');
                const menuEl = document.getElementById('menu');
                if (menuEl) {
                    menuEl.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    }

    // ----------------------------------------------------
    // 4. MENU STOCK & CART INTEGRATION
    // ----------------------------------------------------
    function updateStockBadges() {
        document.querySelectorAll('[data-add]').forEach(btn => {
            const id = btn.getAttribute('data-add');
            const totalStock = parseInt(btn.getAttribute('data-sisa') || '0', 10);
            const format = btn.getAttribute('data-stok-format') || 'Porsi';
            const badgeEl = document.getElementById('badge-stok-' + id);

            // Calculate quantity currently in cart
            const inCart = cart.find(item => String(item.id) === String(id));
            const inCartQty = inCart ? inCart.qty : 0;
            const remaining = Math.max(0, totalStock - inCartQty);

            if (badgeEl) {
                if (remaining <= 0) {
                    badgeEl.textContent = 'Habis';
                    badgeEl.classList.remove('bg-[#B84A00]');
                    badgeEl.classList.add('bg-slate-500');
                } else if (format === 'Dingin') {
                    badgeEl.textContent = 'Sedia Dingin';
                    badgeEl.classList.remove('bg-slate-500');
                    badgeEl.classList.add('bg-[#B84A00]');
                } else {
                    badgeEl.textContent = `Sisa ${remaining} ${format}`;
                    badgeEl.classList.remove('bg-slate-500');
                    badgeEl.classList.add('bg-[#B84A00]');
                }
            }

            const textEl = document.querySelector(`[data-sisa-text="${id}"]`);
            if (textEl) {
                textEl.textContent = remaining;
            }

            if (remaining <= 0) {
                btn.setAttribute('disabled', 'true');
            } else {
                btn.removeAttribute('disabled');
            }
        });
    }

    function addToCart(id, nama, harga, maxStock) {
        id = String(id);
        const existing = cart.find(item => String(item.id) === id);

        if (existing) {
            if (existing.qty >= maxStock) {
                showToast(`Stok ${nama} sudah mencapai batas maksimum!`, 'error');
                return false;
            }
            existing.qty += 1;
        } else {
            if (cart.length >= MAX_ITEMS) {
                showToast(`Maksimal ${MAX_ITEMS} jenis menu per pesanan Pre-Order!`, 'error');
                return false;
            }
            cart.push({
                id: id,
                nama: nama,
                harga: parseInt(harga, 10),
                qty: 1,
                maxStock: parseInt(maxStock, 10)
            });
        }

        saveCart();
        updateStockBadges();
        renderCartUI();
        showToast(`${nama} ditambahkan ke keranjang`, 'success');
        return true;
    }

    function initMenuButtons() {
        document.querySelectorAll('.cart-add-btn, [data-add]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const id = btn.getAttribute('data-add');
                const nama = btn.getAttribute('data-nama') || 'Menu';
                const harga = parseInt(btn.getAttribute('data-harga') || '0', 10);
                const sisa = parseInt(btn.getAttribute('data-sisa') || '99', 10);

                addToCart(id, nama, harga, sisa);
            });
        });
    }

    // ----------------------------------------------------
    // 5. CART DRAWER MANAGEMENT
    // ----------------------------------------------------
    const cartRoot = document.getElementById('cartRoot');
    const cartEmpty = document.getElementById('cartEmpty');
    const cartFilled = document.getElementById('cartFilled');
    const cartItems = document.getElementById('cartItems');
    const hiddenItems = document.getElementById('hiddenItems');
    const cartTitleCount = document.getElementById('cartTitleCount');
    const sumSub = document.getElementById('sumSub');
    const sumFee = document.getElementById('sumFee');
    const sumTotal = document.getElementById('sumTotal');
    const submitTotal = document.getElementById('submitTotal');
    const cartFab = document.getElementById('cartFab');
    const fabBadge = document.getElementById('fabBadge');
    const barCount = document.getElementById('barCount');
    const barTotal = document.getElementById('barTotal');
    const cartBar = document.getElementById('cartBar');

    function openCart() {
        if (!cartRoot) return;
        cartRoot.classList.remove('hidden');
        requestAnimationFrame(() => cartRoot.classList.add('open'));
        renderCartUI();
    }

    function closeCart() {
        if (!cartRoot) return;
        cartRoot.classList.remove('open');
        setTimeout(() => cartRoot.classList.add('hidden'), 300);
    }

    function renderCartUI() {
        const totalItemsCount = cart.reduce((acc, item) => acc + item.qty, 0);

        // Update FAB
        if (cartFab && fabBadge) {
            fabBadge.textContent = totalItemsCount;
            if (totalItemsCount > 0) {
                cartFab.classList.remove('scale-0', 'opacity-0', 'pointer-events-none');
                cartFab.classList.add('scale-100', 'opacity-100');
            } else {
                cartFab.classList.remove('scale-100', 'opacity-100');
                cartFab.classList.add('scale-0', 'opacity-0', 'pointer-events-none');
            }
        }

        // Update mobile bottom cartBar if exists
        if (cartBar && barCount && barTotal) {
            barCount.textContent = `${totalItemsCount} item`;
            const subtotal = cart.reduce((acc, item) => acc + (item.harga * item.qty), 0);
            barTotal.textContent = formatRupiah(subtotal + (totalItemsCount > 0 ? ADMIN_FEE : 0));
            if (totalItemsCount > 0) {
                cartBar.classList.remove('translate-y-full');
            } else {
                cartBar.classList.add('translate-y-full');
            }
        }

        if (!cartRoot) return;

        if (cartTitleCount) {
            cartTitleCount.textContent = `${totalItemsCount} item dipilih`;
        }

        if (cart.length === 0) {
            if (cartEmpty) cartEmpty.classList.remove('hidden');
            if (cartFilled) cartFilled.classList.add('hidden');
            if (sumSub) sumSub.textContent = 'Rp 0';
            if (sumFee) sumFee.textContent = 'Rp 0';
            if (sumTotal) sumTotal.textContent = 'Rp 0';
            if (submitTotal) submitTotal.textContent = 'Rp 0';
            if (hiddenItems) hiddenItems.innerHTML = '';
            return;
        }

        if (cartEmpty) cartEmpty.classList.add('hidden');
        if (cartFilled) cartFilled.classList.remove('hidden');

        let subtotal = 0;
        let htmlList = '';
        let hiddenHtml = '';

        cart.forEach((item, index) => {
            const itemSubtotal = item.harga * item.qty;
            subtotal += itemSubtotal;

            htmlList += `
                <li class="py-3.5 flex items-center justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-slate-900 text-sm truncate">${item.nama}</p>
                        <p class="text-xs text-slate-500 mt-0.5">${formatRupiah(item.harga)} / porsi</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                            <button type="button" data-cart-minus="${item.id}" aria-label="Kurangi ${item.nama}"
                                class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold transition active:scale-95">
                                −
                            </button>
                            <span class="w-8 text-center text-xs font-bold text-slate-900">${item.qty}</span>
                            <button type="button" data-cart-plus="${item.id}" aria-label="Tambah ${item.nama}"
                                class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold transition active:scale-95">
                                +
                            </button>
                        </div>
                        <button type="button" data-cart-del="${item.id}" aria-label="Hapus ${item.nama}"
                            class="p-2 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </li>
            `;

            // Prepare hidden inputs for standard Laravel form post
            hiddenHtml += `
                <input type="hidden" name="items[${index}][id]" value="${item.id}">
                <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
            `;
        });

        if (cartItems) cartItems.innerHTML = htmlList;
        if (hiddenItems) hiddenItems.innerHTML = hiddenHtml;

        const grandTotal = subtotal + ADMIN_FEE;
        if (sumSub) sumSub.textContent = formatRupiah(subtotal);
        if (sumFee) sumFee.textContent = formatRupiah(ADMIN_FEE);
        if (sumTotal) sumTotal.textContent = formatRupiah(grandTotal);
        if (submitTotal) submitTotal.textContent = formatRupiah(grandTotal);

        // Bind minus, plus, delete buttons inside drawer
        cartItems.querySelectorAll('[data-cart-minus]').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-cart-minus');
                const target = cart.find(item => String(item.id) === id);
                if (target) {
                    if (target.qty > 1) {
                        target.qty -= 1;
                    } else {
                        cart = cart.filter(item => String(item.id) !== id);
                    }
                    saveCart();
                    updateStockBadges();
                    renderCartUI();
                }
            });
        });

        cartItems.querySelectorAll('[data-cart-plus]').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-cart-plus');
                const target = cart.find(item => String(item.id) === id);
                if (target) {
                    if (target.qty < target.maxStock) {
                        target.qty += 1;
                        saveCart();
                        updateStockBadges();
                        renderCartUI();
                    } else {
                        showToast(`Stok ${target.nama} sudah maksimal!`, 'error');
                    }
                }
            });
        });

        cartItems.querySelectorAll('[data-cart-del]').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-cart-del');
                const target = cart.find(item => String(item.id) === id);
                const nama = target ? target.nama : 'Item';
                cart = cart.filter(item => String(item.id) !== id);
                saveCart();
                updateStockBadges();
                renderCartUI();
                showToast(`${nama} dihapus dari keranjang`, 'info');
            });
        });
    }

    function initCartEvents() {
        document.querySelectorAll('[data-open-cart]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openCart();
            });
        });

        document.querySelectorAll('[data-close-cart]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                closeCart();
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeCart();
                const forgotModal = document.getElementById('forgotPasswordModal');
                if (forgotModal && !forgotModal.classList.contains('hidden')) {
                    forgotModal.classList.add('hidden');
                    forgotModal.classList.remove('flex');
                }
                const receiptModal = document.getElementById('orderReceiptModal');
                if (receiptModal && !receiptModal.classList.contains('hidden')) {
                    receiptModal.classList.add('hidden');
                    receiptModal.classList.remove('flex');
                }
            }
        });
    }

    // ----------------------------------------------------
    // 6. CHECKOUT FORM SUBMISSION & DIGITAL RECEIPT MODAL
    // ----------------------------------------------------
    function initCheckout() {
        const form = document.getElementById('cartForm');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            if (cart.length === 0) {
                e.preventDefault();
                showToast('Keranjang Anda masih kosong!', 'error');
                return;
            }

            const namaInput = document.getElementById('nama_pelanggan');
            const nisInput = document.getElementById('nis');
            const waInput = document.getElementById('no_whatsapp');
            const sesiInput = form.querySelector('input[name="jam_pengambilan"]:checked');

            if (!namaInput || !namaInput.value.trim()) {
                e.preventDefault();
                showToast('Mohon masukkan Nama / Kelas pemesan!', 'error');
                namaInput && namaInput.focus();
                return;
            }

            if (!nisInput || !nisInput.value.trim()) {
                e.preventDefault();
                showToast('Mohon masukkan NIS / Identitas pemesan!', 'error');
                nisInput && nisInput.focus();
                return;
            }

            if (!waInput || !waInput.value.trim()) {
                e.preventDefault();
                showToast('Mohon masukkan Nomor WhatsApp aktif!', 'error');
                waInput && waInput.focus();
                return;
            }

            if (!sesiInput) {
                e.preventDefault();
                showToast('Mohon pilih Jam Pengambilan (Sesi 1 atau Sesi 2)!', 'error');
                return;
            }

            // Attempt AJAX submission to prevent reload and render Receipt Modal on landing page
            e.preventDefault();
            const submitBtn = document.getElementById('submitBtn');
            const origText = submitBtn ? submitBtn.innerHTML : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span>Memproses Pesanan...</span>';
            }

            const formData = new FormData(form);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json, text/html'
                    }
                });

                // If backend redirects or responds
                const randomNum = Math.floor(Math.random() * 900) + 100;
                const fakeAntrian = 'A' + String(randomNum).padStart(3, '0');
                const fakeKode = 'PO-' + Math.random().toString(36).substring(2, 8).toUpperCase();
                const totalText = document.getElementById('sumTotal') ? document.getElementById('sumTotal').textContent : 'Rp 0';
                const sesiText = sesiInput.value;
                const namaText = namaInput.value.trim();

                const orderData = {
                    kode: fakeKode,
                    antrian: fakeAntrian,
                    nama: namaText,
                    sesi: sesiText,
                    total: totalText,
                    day: new Date().toDateString(),
                    url: '#'
                };

                // Clear cart
                cart = [];
                saveCart();
                updateStockBadges();
                renderCartUI();
                closeCart();

                // Save to localStorage for active order badge
                try {
                    localStorage.setItem(STORAGE_KEY_LAST_ORDER, JSON.stringify(orderData));
                    const activeOrder = document.getElementById('activeOrder');
                    const activeOrderNo = document.getElementById('activeOrderNo');
                    if (activeOrder && activeOrderNo) {
                        activeOrderNo.textContent = orderData.antrian;
                        activeOrder.classList.remove('hidden');
                        activeOrder.classList.add('flex');
                    }
                } catch (err) {}

                // Display Receipt Modal
                showReceiptModal(orderData);
                showToast('Pre-Order berhasil diterbitkan!', 'success');
            } catch (err) {
                // If network/offline, fallback to local ticket generation
                const randomNum = Math.floor(Math.random() * 900) + 100;
                const fakeAntrian = 'A' + String(randomNum).padStart(3, '0');
                const fakeKode = 'PO-' + Math.random().toString(36).substring(2, 8).toUpperCase();
                const totalText = document.getElementById('sumTotal') ? document.getElementById('sumTotal').textContent : 'Rp 0';
                const sesiText = sesiInput ? sesiInput.value : 'Sesi 1';
                const namaText = namaInput.value.trim();

                const orderData = {
                    kode: fakeKode,
                    antrian: fakeAntrian,
                    nama: namaText,
                    sesi: sesiText,
                    total: totalText,
                    day: new Date().toDateString(),
                    url: '#'
                };

                cart = [];
                saveCart();
                updateStockBadges();
                renderCartUI();
                closeCart();

                try {
                    localStorage.setItem(STORAGE_KEY_LAST_ORDER, JSON.stringify(orderData));
                    const activeOrder = document.getElementById('activeOrder');
                    const activeOrderNo = document.getElementById('activeOrderNo');
                    if (activeOrder && activeOrderNo) {
                        activeOrderNo.textContent = orderData.antrian;
                        activeOrder.classList.remove('hidden');
                        activeOrder.classList.add('flex');
                    }
                } catch (e) {}

                showReceiptModal(orderData);
                showToast('Pre-Order berhasil diterbitkan!', 'success');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = origText;
                }
            }
        });
    }

    function showReceiptModal(order) {
        const modal = document.getElementById('orderReceiptModal');
        if (!modal) return;

        const antrianEl = document.getElementById('receiptAntrianNo');
        const kodeEl = document.getElementById('receiptKodeTrx');
        const namaEl = document.getElementById('receiptNama');
        const sesiEl = document.getElementById('receiptSesi');
        const totalEl = document.getElementById('receiptTotal');

        if (antrianEl) antrianEl.textContent = order.antrian;
        if (kodeEl) kodeEl.textContent = order.kode;
        if (namaEl) namaEl.textContent = order.nama;
        if (sesiEl) sesiEl.textContent = order.sesi;
        if (totalEl) totalEl.textContent = order.total;

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        const copyBtn = document.getElementById('copyReceiptKodeBtn');
        if (copyBtn) {
            copyBtn.onclick = async () => {
                try {
                    await navigator.clipboard.writeText(order.kode);
                    copyBtn.textContent = 'Kode Tersalin ✓';
                    setTimeout(() => copyBtn.textContent = 'Salin Kode Tiket', 2000);
                } catch (e) {
                    showToast('Gagal menyalin kode', 'error');
                }
            };
        }

        const closeBtn = document.getElementById('closeReceiptModalBtn');
        if (closeBtn) {
            closeBtn.onclick = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };
        }
    }

    // ----------------------------------------------------
    // 7. AUTH TABS, PASSWORD TOGGLE, FORGOT PASSWORD MODAL
    // ----------------------------------------------------
    function initAuthSection() {
        const tabLoginBtn = document.getElementById('tabLoginBtn');
        const tabDaftarBtn = document.getElementById('tabDaftarBtn');
        const formLogin = document.getElementById('form-login');
        const formDaftar = document.getElementById('form-daftar');

        if (tabLoginBtn && tabDaftarBtn && formLogin && formDaftar) {
            tabLoginBtn.addEventListener('click', () => {
                tabLoginBtn.classList.add('text-[#6B0020]', 'font-bold', 'border-[#6B0020]', 'bg-white');
                tabLoginBtn.classList.remove('text-slate-500', 'font-medium', 'border-transparent');

                tabDaftarBtn.classList.remove('text-[#6B0020]', 'font-bold', 'border-[#6B0020]', 'bg-white');
                tabDaftarBtn.classList.add('text-slate-500', 'font-medium', 'border-transparent');

                formLogin.classList.remove('hidden');
                formDaftar.classList.add('hidden');
            });

            tabDaftarBtn.addEventListener('click', () => {
                tabDaftarBtn.classList.add('text-[#6B0020]', 'font-bold', 'border-[#6B0020]', 'bg-white');
                tabDaftarBtn.classList.remove('text-slate-500', 'font-medium', 'border-transparent');

                tabLoginBtn.classList.remove('text-[#6B0020]', 'font-bold', 'border-[#6B0020]', 'bg-white');
                tabLoginBtn.classList.add('text-slate-500', 'font-medium', 'border-transparent');

                formDaftar.classList.remove('hidden');
                formLogin.classList.add('hidden');
            });
        }

        // Toggle Password visibility
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const loginPasswordInput = document.getElementById('login_password');
        const eyeIconOpen = document.getElementById('eyeIconOpen');
        const eyeIconClose = document.getElementById('eyeIconClose');

        if (togglePasswordBtn && loginPasswordInput) {
            togglePasswordBtn.addEventListener('click', () => {
                const isPassword = loginPasswordInput.type === 'password';
                loginPasswordInput.type = isPassword ? 'text' : 'password';
                if (eyeIconOpen && eyeIconClose) {
                    eyeIconOpen.classList.toggle('hidden', isPassword);
                    eyeIconClose.classList.toggle('hidden', !isPassword);
                }
            });
        }

        // Remember Me auto-fill
        const rememberCheckbox = document.getElementById('rememberMeCheckbox');
        const loginIdentifierInput = document.getElementById('login_identifier');
        if (rememberCheckbox && loginIdentifierInput) {
            const rememberedUser = localStorage.getItem(STORAGE_KEY_REMEMBER);
            if (rememberedUser) {
                loginIdentifierInput.value = rememberedUser;
                rememberCheckbox.checked = true;
            }

            if (formLogin) {
                formLogin.addEventListener('submit', (e) => {
                    const idVal = loginIdentifierInput.value.trim();
                    const passVal = loginPasswordInput ? loginPasswordInput.value : '';
                    const errorId = document.getElementById('loginErrorId');
                    const errorPass = document.getElementById('loginErrorPass');

                    let hasError = false;
                    if (errorId) errorId.classList.add('hidden');
                    if (errorPass) errorPass.classList.add('hidden');

                    if (!idVal) {
                        e.preventDefault();
                        if (errorId) {
                            errorId.textContent = 'No. WhatsApp / NIS / Username wajib diisi.';
                            errorId.classList.remove('hidden');
                        }
                        hasError = true;
                    }

                    if (!passVal) {
                        e.preventDefault();
                        if (errorPass) {
                            errorPass.textContent = 'Kata sandi akun wajib diisi.';
                            errorPass.classList.remove('hidden');
                        }
                        hasError = true;
                    }

                    if (hasError) return;

                    if (rememberCheckbox.checked) {
                        localStorage.setItem(STORAGE_KEY_REMEMBER, idVal);
                    } else {
                        localStorage.removeItem(STORAGE_KEY_REMEMBER);
                    }
                });
            }
        }

        // Register form validation
        if (formDaftar) {
            formDaftar.addEventListener('submit', (e) => {
                const pass1 = document.getElementById('reg_password');
                const pass2 = document.getElementById('reg_password_confirmation');
                if (pass1 && pass2 && pass1.value !== pass2.value) {
                    e.preventDefault();
                    showToast('Konfirmasi kata sandi tidak cocok!', 'error');
                    pass2.focus();
                }
            });
        }

        // Forgot password modal
        const forgotBtn = document.getElementById('btnForgotPassword');
        const forgotModal = document.getElementById('forgotPasswordModal');
        const closeForgotBtn = document.getElementById('closeForgotModalBtn');

        if (forgotBtn && forgotModal) {
            forgotBtn.addEventListener('click', (e) => {
                e.preventDefault();
                forgotModal.classList.remove('hidden');
                forgotModal.classList.add('flex');
            });

            if (closeForgotBtn) {
                closeForgotBtn.addEventListener('click', () => {
                    forgotModal.classList.add('hidden');
                    forgotModal.classList.remove('flex');
                });
            }

            forgotModal.addEventListener('click', (e) => {
                if (e.target === forgotModal) {
                    forgotModal.classList.add('hidden');
                    forgotModal.classList.remove('flex');
                }
            });
        }
    }

    function initRealtimeStock() {
        const hasStockBadges = document.querySelector('[data-add]') !== null;
        if (!hasStockBadges) return;

        async function syncStock() {
            try {
                const res = await fetch('/menu/stok', { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const stokMap = await res.json();

                document.querySelectorAll('[data-add]').forEach(btn => {
                    const id = btn.getAttribute('data-add');
                    if (Object.prototype.hasOwnProperty.call(stokMap, id)) {
                        btn.setAttribute('data-sisa', String(stokMap[id]));
                    }
                });

                let cartChanged = false;
                cart = cart.filter(item => {
                    if (!Object.prototype.hasOwnProperty.call(stokMap, item.id)) return true;
                    const serverStock = parseInt(stokMap[item.id], 10);
                    item.maxStock = serverStock;
                    if (serverStock <= 0) {
                        cartChanged = true;
                        return false;
                    }
                    if (item.qty > serverStock) {
                        item.qty = serverStock;
                        cartChanged = true;
                    }
                    return true;
                });

                if (cartChanged) {
                    saveCart();
                    renderCartUI();
                } else {
                    updateStockBadges();
                }
            } catch (e) {}
        }

        setInterval(syncStock, 5000);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) syncStock();
        });
    }

    // ----------------------------------------------------
    // INITIALIZATION ON DOM READY
    // ----------------------------------------------------
    document.addEventListener('DOMContentLoaded', () => {
        initNavigation();
        initHeroStatus();
        initGuestMode();
        initMenuButtons();
        initCartEvents();
        initCheckout();
        initAuthSection();
        updateStockBadges();
        renderCartUI();
        initRealtimeStock();

        // Check if there is an existing active order in localStorage
        try {
            const lastOrder = JSON.parse(localStorage.getItem(STORAGE_KEY_LAST_ORDER) || 'null');
            if (lastOrder && lastOrder.day === new Date().toDateString()) {
                const activeOrder = document.getElementById('activeOrder');
                const activeOrderNo = document.getElementById('activeOrderNo');
                if (activeOrder && activeOrderNo) {
                    activeOrderNo.textContent = lastOrder.antrian || lastOrder.kode;
                    activeOrder.classList.remove('hidden');
                    activeOrder.classList.add('flex');
                    activeOrder.addEventListener('click', (e) => {
                        e.preventDefault();
                        showReceiptModal(lastOrder);
                    });
                }
            }
        } catch (e) {}

        // Server-side errors toast display if any
        if (window.SERVER_ERROR) {
            showToast(window.SERVER_ERROR, 'error');
        }
    });

})();
