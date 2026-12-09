<x-layouts.app
    title="Masuk atau Daftar"
    metaDescription="Masuk dengan akun Google atau buat akun pelanggan KAPAU 99 untuk memesan hidangan Nagari Kapau dengan cepat."
>
    @php
        $initialTab = session('auth_tab')
            ?? ($errors->hasAny(['name', 'email', 'password']) ? 'daftar' : $activeTab);
    @endphp

    <section class="pt-24 sm:pt-28 pb-20 bg-[#F6F4EF] min-h-screen flex items-center">
        <div class="max-w-[1060px] mx-auto w-full px-4 sm:px-8">
            <div class="bg-white rounded-3xl border border-garis shadow-xs overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <!-- Sisi Kiri: Visual Editorial & Ringkasan Keranjang -->
                <aside class="lg:col-span-5 relative bg-gelap text-gading p-7 sm:p-10 flex flex-col justify-between min-h-[240px] lg:min-h-[600px] overflow-hidden">
                    <img
                        src="{{ asset('images/hero.webp') }}"
                        alt="Sajian KAPAU 99"
                        class="absolute inset-0 w-full h-full object-cover opacity-50"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-gelap/95 via-gelap/65 to-gelap/35"></div>

                    <div class="relative z-10 space-y-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/12 border border-white/15 text-[11px] font-medium text-gading">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            Pemesanan KAPAU 99
                        </span>
                        <h1 class="font-serif text-3xl sm:text-4xl text-gading leading-tight">
                            Masuk dulu sebelum memesan.
                        </h1>
                        <p class="text-xs sm:text-sm text-gading/75 leading-relaxed">
                            Gunakan akun Google atau daftar singkat agar nomor pesanan, catatan dapur, dan riwayat belanja Anda tersimpan rapi.
                        </p>
                    </div>

                    <div class="relative z-10 pt-8 space-y-3">
                        @if($cartSummary['total_portions'] > 0)
                            <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-4 space-y-1.5">
                                <p class="text-[10px] uppercase tracking-[0.2em] text-emerald-300 font-semibold">Keranjang Tersimpan</p>
                                <div class="flex items-baseline justify-between gap-2">
                                    <span class="text-xs text-gading/85 tabular-nums">{{ $cartSummary['total_portions'] }} porsi hidangan</span>
                                    <span class="font-serif text-2xl text-gading tabular-nums">{{ $cartSummary['formatted_total'] }}</span>
                                </div>
                                <p class="text-[11px] text-gading/65">Otomatis dilanjutkan ke halaman pembayaran setelah Anda masuk.</p>
                            </div>
                        @else
                            <div class="border-t border-white/15 pt-4 text-xs text-gading/70 space-y-1">
                                <p class="font-medium text-gading">Jl. Raya Puncak - Cianjur KM 79</p>
                                <p>Leuwimalang, Cisarua &middot; {{ $settingsService->openingHoursDisplay() }}</p>
                            </div>
                        @endif
                    </div>
                </aside>

                <!-- Sisi Kanan: Tombol Google + Tab Masuk / Daftar -->
                <div class="lg:col-span-7 p-6 sm:p-10 lg:p-12 space-y-6" x-data="{ tab: '{{ $initialTab }}' }">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-[11px] uppercase tracking-[0.2em] text-kopi-dim font-semibold">Akun Pelanggan</p>
                            <h2 class="font-serif text-3xl text-kopi mt-0.5" x-text="tab === 'masuk' ? 'Selamat Datang Kembali' : 'Buat Akun Baru'"></h2>
                        </div>
                        <a href="{{ route('menu.index') }}" class="text-xs font-medium text-kopi-dim hover:text-grab transition-colors shrink-0">
                            &larr; Menu
                        </a>
                    </div>

                    @if(session('status'))
                        <div class="rounded-xl border border-grab-border bg-grab-soft px-4 py-3 text-xs sm:text-sm text-grab-hover font-medium">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if(session('auth_error'))
                        <div class="rounded-xl border border-marun/30 bg-marun/8 px-4 py-3 text-xs sm:text-sm text-marun">
                            {{ session('auth_error') }}
                        </div>
                    @endif

                    <!-- Tombol Utama: Lanjutkan dengan Google -->
                    <div class="space-y-2.5">
                        <a
                            href="{{ route('auth.google.redirect', ['redirect' => $redirectTo]) }}"
                            class="w-full inline-flex items-center justify-center gap-3 px-5 py-3.5 rounded-xl bg-white border-2 border-kopi/80 hover:bg-kopi hover:text-gading text-kopi text-sm font-semibold transition-all shadow-2xs"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.56-5.17 3.56-8.65z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.88-3c-1.07.72-2.44 1.15-4.05 1.15-3.12 0-5.76-2.1-6.7-4.93H1.3v3.09A12 12 0 0 0 12 24z"/>
                                <path fill="#FBBC05" d="M5.3 14.31A7.2 7.2 0 0 1 4.92 12c0-.8.14-1.58.38-2.31V6.6H1.3A12 12 0 0 0 0 12c0 1.94.46 3.77 1.3 5.4l4-3.09z"/>
                                <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.3 6.6l4 3.09c.94-2.83 3.58-4.93 6.7-4.93z"/>
                            </svg>
                            <span>Lanjutkan dengan Google</span>
                        </a>

                        @if(! $googleConfigured)
                            <p class="text-[11px] text-kopi-dim text-center">
                                Login Google sedang dalam aktivasi server &mdash; Anda bisa langsung <strong>Masuk / Daftar dengan Email</strong> di bawah ini.
                            </p>
                        @endif
                    </div>

                    <div class="relative flex items-center py-1">
                        <div class="flex-1 border-t border-garis"></div>
                        <span class="px-3 text-[11px] uppercase tracking-[0.18em] text-kopi-dim bg-white">atau dengan email</span>
                        <div class="flex-1 border-t border-garis"></div>
                    </div>

                    <!-- Switcher Tab Masuk / Daftar -->
                    <div class="grid grid-cols-2 p-1 rounded-xl bg-[#F2EFE9] border border-garis">
                        <button
                            type="button"
                            x-on:click="tab = 'masuk'"
                            :class="tab === 'masuk' ? 'bg-white text-grab shadow-2xs border border-grab-border' : 'text-kopi-muted hover:text-kopi border border-transparent'"
                            class="py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer"
                        >
                            Masuk
                        </button>
                        <button
                            type="button"
                            x-on:click="tab = 'daftar'"
                            :class="tab === 'daftar' ? 'bg-white text-grab shadow-2xs border border-grab-border' : 'text-kopi-muted hover:text-kopi border border-transparent'"
                            class="py-2 rounded-lg text-xs font-semibold transition-all cursor-pointer"
                        >
                            Daftar Akun Baru
                        </button>
                    </div>

                    <!-- Form Masuk -->
                    <form
                        x-show="tab === 'masuk'"
                        method="POST"
                        action="{{ route('customer.login.submit') }}"
                        class="space-y-4"
                    >
                        @csrf
                        <input type="hidden" name="redirect" value="{{ $redirectTo }}">

                        @error('login_email')
                            <div class="rounded-xl border border-marun/30 bg-marun/8 px-3.5 py-2.5 text-xs text-marun">
                                {{ $message }}
                            </div>
                        @enderror

                        <div>
                            <label for="login_email" class="block text-xs font-semibold text-kopi mb-1.5">Alamat Email</label>
                            <input
                                id="login_email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="nama@gmail.com"
                                class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                            >
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="login_password" class="block text-xs font-semibold text-kopi">Kata Sandi</label>
                                <a href="{{ route('password.forgot') }}" class="text-xs font-semibold text-grab hover:text-grab-hover transition-colors">
                                    Lupa kata sandi?
                                </a>
                            </div>
                            <input
                                id="login_password"
                                type="password"
                                name="password"
                                required
                                placeholder="Masukkan kata sandi"
                                class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                            >
                        </div>

                        <label class="inline-flex items-center gap-2 text-xs text-kopi-muted cursor-pointer">
                            <input type="checkbox" name="remember" value="1" checked class="accent-grab">
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit" class="btn-grab w-full cursor-pointer">
                            Masuk &amp; Lanjut Pesan
                        </button>
                    </form>

                    <!-- Form Daftar Baru -->
                    <form
                        x-show="tab === 'daftar'"
                        x-cloak
                        method="POST"
                        action="{{ route('customer.register') }}"
                        class="space-y-4"
                    >
                        @csrf
                        <input type="hidden" name="redirect" value="{{ $redirectTo }}">

                        <div>
                            <label for="reg_name" class="block text-xs font-semibold text-kopi mb-1.5">Nama Lengkap</label>
                            <input
                                id="reg_name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                placeholder="Contoh: Raka Pradana"
                                class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                            >
                            @error('name') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="reg_email" class="block text-xs font-semibold text-kopi mb-1.5">Alamat Email</label>
                            <input
                                id="reg_email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="nama@gmail.com"
                                class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                            >
                            @error('email') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="reg_password" class="block text-xs font-semibold text-kopi mb-1.5">Kata Sandi</label>
                                <input
                                    id="reg_password"
                                    type="password"
                                    name="password"
                                    required
                                    minlength="6"
                                    placeholder="Minimal 6 karakter"
                                    class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                                >
                            </div>
                            <div>
                                <label for="reg_password_confirmation" class="block text-xs font-semibold text-kopi mb-1.5">Ulangi Kata Sandi</label>
                                <input
                                    id="reg_password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    minlength="6"
                                    placeholder="Ulangi kata sandi"
                                    class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                                >
                            </div>
                        </div>
                        @error('password') <p class="text-xs text-marun">{{ $message }}</p> @enderror

                        <button type="submit" class="btn-grab w-full cursor-pointer">
                            Daftar &amp; Kirim Kode ke Gmail
                        </button>
                        <p class="text-[11px] text-center text-kopi-dim">
                            Verifikasi 2 langkah: kode 6 digit akan dikirim ke Gmail Anda sebelum mulai memesan.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
