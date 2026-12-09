<x-layouts.app title="Unduh Aplikasi Android" metaDescription="Unduh aplikasi Android resmi KAPAU 99 untuk Pelanggan (pesan hidangan & reservasi meja) dan KAPAU 99 Admin (panel pengelola lengkap dengan notifikasi pesanan masuk real-time).">
    <section
        class="pt-28 sm:pt-36 pb-20 sm:pb-28 bg-gading"
        x-data="{
            deferredPrompt: null,
            pwaInstalled: false,
            init() {
                window.addEventListener('beforeinstallprompt', (e) => {
                    e.preventDefault();
                    this.deferredPrompt = e;
                });
                window.addEventListener('appinstalled', () => {
                    this.pwaInstalled = true;
                    this.deferredPrompt = null;
                });
            },
            async installPwa() {
                if (this.deferredPrompt) {
                    this.deferredPrompt.prompt();
                    const { outcome } = await this.deferredPrompt.userChoice;
                    if (outcome === 'accepted') this.pwaInstalled = true;
                    this.deferredPrompt = null;
                } else {
                    window.dispatchEvent(new CustomEvent('notify', {
                        detail: { message: 'Gunakan menu browser (Bagikan / Tambah ke Layar Utama) untuk memasang versi web.' }
                    }));
                }
            }
        }"
    >
        <div class="max-w-[1200px] mx-auto px-5 sm:px-8 lg:px-12 space-y-16">
            <!-- Header Editorial -->
            <div class="max-w-3xl space-y-4">
                <p class="text-[11px] uppercase tracking-[0.28em] text-champagne-dark font-semibold">
                    Aplikasi Resmi &middot; Android APK &amp; Web App
                </p>
                <h1 class="font-serif text-4xl sm:text-6xl text-kopi leading-[1.06]">
                    Pasang KAPAU 99 Langsung di Ponsel Anda
                </h1>
                <p class="text-sm sm:text-base text-kopi-muted leading-relaxed max-w-2xl">
                    Tersedia dua aplikasi Android resmi (.APK) yang terhubung penuh dengan server kami: satu untuk pelanggan memesan hidangan &amp; reservasi meja, dan satu lagi khusus pengelola &amp; dapur dengan notifikasi pesanan masuk secara langsung.
                </p>
            </div>

            <!-- Dua Kartu Aplikasi: Pelanggan & Admin -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
                <!-- 1. Aplikasi Pelanggan -->
                <article class="bg-kertas border border-garis rounded-2xl p-7 sm:p-9 flex flex-col justify-between gap-8 shadow-xs">
                    <div class="space-y-6">
                        <div class="flex items-start justify-between gap-2.5 sm:gap-4">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <img
                                    src="{{ asset('app-icons/kapau99-192.png') }}"
                                    alt="Ikon Aplikasi KAPAU 99"
                                    class="w-13 h-13 sm:w-16 sm:h-16 rounded-2xl border border-champagne/40 shadow-xs shrink-0"
                                >
                                <div class="min-w-0">
                                    <span class="inline-block text-[10px] uppercase tracking-[0.18em] sm:tracking-[0.22em] text-grab font-semibold">
                                        Untuk Pelanggan
                                    </span>
                                    <h2 class="font-serif text-2xl sm:text-3xl text-kopi leading-tight mt-0.5 whitespace-nowrap">
                                        KAPAU 99
                                    </h2>
                                    <p class="text-[11px] sm:text-xs text-kopi-dim tabular-nums mt-0.5">
                                        Android 7.0+ &middot; v{{ $customerApp['version'] }} &middot; {{ $customerApp['size_label'] }}
                                    </p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-grab-soft border border-grab-border text-grab text-[10px] font-semibold uppercase tracking-[0.14em] shrink-0">
                                Gratis
                            </span>
                        </div>

                        <p class="text-sm text-kopi-muted leading-relaxed">
                            Pengalaman lengkap situs KAPAU 99 dalam genggaman — pesan rendang, gulai tambusu, hingga dendeng batokok secepat pesan antar modern tanpa membuka browser.
                        </p>

                        <ul class="space-y-2.5 text-sm text-kopi border-t border-garis pt-5">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Katalog menu lengkap dengan pilih porsi cepat, catatan dapur, dan keranjang tersimpan</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Reservasi 4 meja (4 kursi/meja) lengkap dengan denah ruang makan 2D</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Masuk cepat dengan akun Google atau verifikasi 2 langkah Gmail OTP</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Notifikasi otomatis di HP saat pesanan diproses dapur atau siap diambil</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Integrasi langsung WhatsApp konfirmasi &amp; peta rute Google Maps Puncak Cisarua</span>
                            </li>
                        </ul>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-garis">
                        @if($customerApp['available'])
                            <a
                                href="{{ $customerApp['download_url'] }}"
                                class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-xl bg-marun hover:bg-[#581717] text-gading text-xs font-semibold uppercase tracking-[0.18em] transition-colors"
                            >
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                <span>Unduh APK Pelanggan ({{ $customerApp['size_label'] }})</span>
                            </a>
                        @else
                            <div class="w-full px-5 py-3.5 rounded-xl bg-krem border border-garis text-center text-xs text-kopi-muted">
                                Paket APK sedang dipersiapkan. Gunakan tombol Pasang Versi Web di bawah.
                            </div>
                        @endif

                        <button
                            type="button"
                            x-on:click="installPwa()"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-garis-kuat bg-white hover:border-kopi text-kopi text-xs font-medium transition-colors cursor-pointer"
                        >
                            <span x-text="pwaInstalled ? 'Terpasang di Layar Utama' : 'Pasang Tanpa APK (iPhone / Chrome Web App)'"></span>
                        </button>
                    </div>
                </article>

                <!-- 2. Aplikasi Admin / Pengelola -->
                <article class="bg-[#18130F] text-gading border border-[#2F251D] rounded-2xl p-7 sm:p-9 flex flex-col justify-between gap-8 shadow-sm">
                    <div class="space-y-6">
                        <div class="flex items-start justify-between gap-2.5 sm:gap-4">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <img
                                    src="{{ asset('app-icons/kapau99-admin-192.png') }}"
                                    alt="Ikon Aplikasi KAPAU 99 Admin"
                                    class="w-13 h-13 sm:w-16 sm:h-16 rounded-2xl border border-[#C6A266]/45 shadow-xs shrink-0"
                                >
                                <div class="min-w-0">
                                    <span class="inline-block text-[10px] uppercase tracking-[0.18em] sm:tracking-[0.22em] text-[#C6A266] font-semibold">
                                        Pengelola &amp; Dapur
                                    </span>
                                    <h2 class="font-serif text-[1.4rem] sm:text-3xl text-gading leading-tight mt-0.5 whitespace-nowrap">
                                        KAPAU 99 Admin
                                    </h2>
                                    <p class="text-[11px] sm:text-xs text-gading/55 tabular-nums mt-0.5">
                                        Android 7.0+ &middot; v{{ $adminApp['version'] }} &middot; {{ $adminApp['size_label'] }}
                                    </p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#C6A266]/15 border border-[#C6A266]/40 text-[#DEC08A] text-[10px] font-semibold uppercase tracking-[0.14em] shrink-0">
                                Notif Live
                            </span>
                        </div>

                        <p class="text-sm text-gading/70 leading-relaxed">
                            Seluruh kendali Executive Suite persis seperti versi web desktop — kini dilengkapi sistem pemantau latar belakang Android agar setiap pesanan masuk langsung berbunyi di HP admin.
                        </p>

                        <ul class="space-y-2.5 text-sm text-gading/85 border-t border-gading/12 pt-5">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#C6A266] mt-2 shrink-0"></span>
                                <span><strong class="text-gading font-semibold">Notifikasi Pesanan Masuk Real-Time</strong> dengan bunyi &amp; getar, tetap aktif meski layar HP mati</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#C6A266] mt-2 shrink-0"></span>
                                <span>Ikhtisar omzet harian, grafik pendapatan 7 hari, dan 5 hidangan terlaris</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#C6A266] mt-2 shrink-0"></span>
                                <span>Kelola pesanan &amp; ubah status dapur (Baru, Diproses, Siap, Selesai) dalam 1 ketukan</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#C6A266] mt-2 shrink-0"></span>
                                <span>Tambah/edit menu &amp; unggah foto hidangan langsung dari galeri HP</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#C6A266] mt-2 shrink-0"></span>
                                <span>Kelola reservasi tamu, 4 meja ruang makan, jam buka, dan pengaturan toko lengkap</span>
                            </li>
                        </ul>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-gading/12">
                        @if($adminApp['available'])
                            <a
                                href="{{ $adminApp['download_url'] }}"
                                class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-xl bg-[#C6A266] hover:bg-[#D5B57D] text-[#18130F] text-xs font-bold uppercase tracking-[0.18em] transition-colors"
                            >
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                <span>Unduh APK Admin ({{ $adminApp['size_label'] }})</span>
                            </a>
                        @else
                            <div class="w-full px-5 py-3.5 rounded-xl bg-white/6 border border-white/12 text-center text-xs text-gading/70">
                                Paket APK Admin sedang dipersiapkan.
                            </div>
                        @endif

                        <a
                            href="{{ route('admin.login') }}"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-gading/18 bg-white/5 hover:border-[#C6A266]/60 text-gading text-xs font-medium transition-colors"
                        >
                            <span>Buka Panel Admin di Browser &rarr;</span>
                        </a>
                    </div>
                </article>
            </div>

            <!-- Panduan Instalasi 3 Langkah Ringkas -->
            <div class="bg-kertas border border-garis rounded-2xl p-7 sm:p-10 space-y-6">
                <div class="border-b border-garis pb-5">
                    <p class="text-[10px] uppercase tracking-[0.26em] text-champagne-dark font-semibold">Panduan Singkat Android</p>
                    <h2 class="font-serif text-2xl sm:text-3xl text-kopi mt-1">Cara Memasang File .APK di HP</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                    <div class="space-y-2">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gading border border-champagne/60 font-serif text-base font-semibold text-kopi">1</span>
                        <h3 class="font-semibold text-kopi">Unduh File .APK</h3>
                        <p class="text-xs text-kopi-muted leading-relaxed">
                            Ketuk tombol <strong>Unduh APK</strong> di atas. Jika muncul peringatan Chrome tentang file APK, pilih <em>Tetap Download</em>.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gading border border-champagne/60 font-serif text-base font-semibold text-kopi">2</span>
                        <h3 class="font-semibold text-kopi">Izinkan &amp; Pasang</h3>
                        <p class="text-xs text-kopi-muted leading-relaxed">
                            Buka file <code>KAPAU99-*.apk</code> yang selesai diunduh, aktifkan izin <em>Instal aplikasi tidak dikenal</em> untuk browser Anda, lalu tekan <strong>Instal</strong>.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gading border border-champagne/60 font-serif text-base font-semibold text-kopi">3</span>
                        <h3 class="font-semibold text-kopi">Aktifkan Notifikasi</h3>
                        <p class="text-xs text-kopi-muted leading-relaxed">
                            Saat pertama kali dibuka, tekan <strong>Izinkan Notifikasi</strong> agar setiap pesanan masuk atau perubahan status langsung muncul dan berbunyi di HP.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
