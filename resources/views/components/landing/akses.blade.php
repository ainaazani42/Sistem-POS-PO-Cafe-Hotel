<!-- AKSES / LOGIN -->
<section id="akses" class="bg-[#F8F9FB] border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3 py-1 rounded-full bg-pink-100 text-[#6B0020]">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                Portal Masuk Siswa &amp; Guru
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">Akses Sistem Pre-Order &amp; Kasir Cafe</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-2">Masuk dengan akun terdaftar atau pesan cepat tanpa akun melalui mode Tamu.</p>
        </div>

        <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
            <!-- Banner SOP Pembayaran Penting -->
            <div class="bg-[#FFF3EC] border-b border-orange-100 px-5 sm:px-7 py-3 flex items-center gap-3 text-xs text-slate-700 leading-relaxed">
                <span class="shrink-0 text-orange-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>
                    </svg>
                </span>
                <p>
                    <span class="font-bold text-[#B84A00]">SOP Pembayaran Penting:</span> Pembayaran seluruh pesanan Pre-Order dilakukan secara <u class="font-bold text-slate-900">TUNAI (Cash)</u> langsung di kasir Counter Cafe saat pengambilan hidangan.
                </p>
            </div>

            <!-- Tab Headers -->
            <div class="grid grid-cols-2 bg-slate-50/50 border-b border-slate-100 text-sm font-semibold">
                <button type="button" id="tabLoginBtn" data-tab="login"
                    class="tab-btn py-3.5 flex items-center justify-center gap-2 text-[#6B0020] font-bold border-b-2 border-[#6B0020] bg-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    <span>Masuk (Login)</span>
                </button>
                <button type="button" id="tabDaftarBtn" data-tab="daftar"
                    class="tab-btn py-3.5 flex items-center justify-center gap-2 text-slate-500 font-medium border-b-2 border-transparent hover:text-slate-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>Daftar Akun Baru (Siswa/Guru)</span>
                </button>
            </div>

            <!-- Form Login -->
            <form id="form-login" data-panel="login" action="{{ route('user.login.store') }}" method="POST" class="p-6 sm:p-8 space-y-5">
                @csrf
                <div>
                    <label for="login_identifier" class="block text-xs font-bold text-slate-700 mb-2">Email / NIS</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="14" x="3" y="5" rx="2"/><path d="M7 15h4M15 15h2M7 11h2M7 7h10"/>
                            </svg>
                        </div>
                        <input id="login_identifier" name="email" type="text" value="{{ old('email') }}" required
                            placeholder="Contoh: nama@gmail.com atau 12108500"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                    </div>
                    <p id="loginErrorId" class="hidden text-xs text-red-600 mt-1.5 font-medium"></p>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="login_password" class="text-xs font-bold text-slate-700">Kata Sandi (Password)</label>
                        <button type="button" id="btnForgotPassword" class="text-xs font-semibold text-[#6B0020] hover:underline">Lupa sandi?</button>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                        </div>
                        <input id="login_password" name="password" type="password" required placeholder="Masukkan kata sandi akun"
                            class="w-full pl-10 pr-10 py-3 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                        <button type="button" id="togglePasswordBtn" aria-label="Lihat kata sandi" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <svg id="eyeIconOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg id="eyeIconClose" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                    <p id="loginErrorPass" class="hidden text-xs text-red-600 mt-1.5 font-medium"></p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" id="rememberMeCheckbox" name="remember" value="1" class="rounded border-slate-300 text-[#6B0020] focus:ring-[#6B0020]">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                    <span class="text-slate-400">Terhubung ke Database Sekolah</span>
                </div>

                @if ($errors->has('user_login'))
                    <p class="text-xs font-semibold text-red-600 bg-red-50 p-2.5 rounded-lg">{{ $errors->first('user_login') }}</p>
                @endif

                <button type="submit" id="btnSubmitLogin"
                    class="w-full bg-[#6B0020] hover:bg-[#520018] text-white font-bold text-sm py-3.5 rounded-xl shadow-md transition-all flex items-center justify-center gap-2 active:scale-[0.99]">
                    <span>Masuk ke Akun Pre-Order →</span>
                </button>
            </form>

            <!-- Form Register -->
            <form id="form-daftar" data-panel="daftar" action="{{ route('user.register.store') }}" method="POST" class="hidden p-6 sm:p-8 space-y-4">
                @csrf
                <div>
                    <label for="reg_nama" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input id="reg_nama" name="name" type="text" required placeholder="Nama sesuai data sekolah"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reg_nis" class="block text-xs font-bold text-slate-700 mb-1.5">NIS / No. Identitas</label>
                        <input id="reg_nis" name="nis" type="text" required placeholder="Contoh: 12108500"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                    </div>
                    <div>
                        <label for="reg_peran" class="block text-xs font-bold text-slate-700 mb-1.5">Peran</label>
                        <select id="reg_peran" name="peran" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                            <option value="Siswa">Siswa</option>
                            <option value="Guru">Guru / Tenaga Pendidik</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reg_email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                        <input id="reg_email" name="email" type="email" required placeholder="nama@smkwikrama.sch.id"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                    </div>
                    <div>
                        <label for="reg_wa" class="block text-xs font-bold text-slate-700 mb-1.5">No. WhatsApp</label>
                        <input id="reg_wa" name="no_whatsapp" type="tel" placeholder="081234567890"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reg_password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                        <input id="reg_password" name="password" type="password" required minlength="8" placeholder="Minimal 8 karakter"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                    </div>
                    <div>
                        <label for="reg_password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                        <input id="reg_password_confirmation" name="password_confirmation" type="password" required minlength="8" placeholder="Ulangi kata sandi"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#6B0020]/20 focus:border-[#6B0020] transition">
                    </div>
                </div>
                <button type="submit" id="btnSubmitRegister"
                    class="w-full bg-[#6B0020] hover:bg-[#520018] text-white font-bold text-sm py-3.5 rounded-xl shadow-md transition-all flex items-center justify-center gap-2 active:scale-[0.99] mt-2">
                    <span>Daftar Akun Baru →</span>
                </button>
            </form>
        </div>
    </div>
</section>

