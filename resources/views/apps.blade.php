<x-layouts.app title="Unduh Aplikasi Android" metaDescription="Unduh satu aplikasi Android resmi KAPAU 99 yang lengkap dan fleksibel untuk pelanggan (pesan menu & reservasi meja) sekaligus pengelola (panel admin lengkap & notifikasi pesanan masuk real-time).">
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
        <div class="max-w-[1120px] mx-auto px-5 sm:px-8 lg:px-12 space-y-14">
            <!-- Header Editorial -->
            <div class="max-w-3xl space-y-4">
                <p class="text-[11px] uppercase tracking-[0.28em] text-champagne-dark font-semibold">
                    Satu Aplikasi Lengkap &middot; Android APK &amp; Web App
                </p>
                <h1 class="font-serif text-4xl sm:text-6xl text-kopi leading-[1.06]">
                    Pasang KAPAU 99 Langsung di Ponsel Anda
                </h1>
                <p class="text-sm sm:text-base text-kopi-muted leading-relaxed max-w-2xl">
                    Cukup unduh <strong>satu aplikasi KAPAU 99</strong> — lengkap dan fleksibel persis seperti situs web. Pelanggan dapat langsung memesan &amp; reservasi meja, sedangkan pengelola cukup masuk lewat menu <strong>Pengelola</strong> untuk membuka seluruh panel admin beserta notifikasi pesanan masuk secara langsung.
                </p>
            </div>

            <!-- Kartu Utama Aplikasi Terpadu -->
            <article class="bg-kertas border border-garis rounded-2xl overflow-hidden shadow-xs">
                <!-- Banner Atas + Tombol Unduh Utama -->
                <div class="p-6 sm:p-10 bg-[#18130F] text-gading flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                    <div class="flex items-center gap-4 sm:gap-5">
                        <img
                            src="{{ asset('app-icons/kapau99-192.png') }}"
                            alt="Ikon Aplikasi KAPAU 99"
                            class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl border border-[#C6A266]/55 shadow-md shrink-0"
                        >
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#C6A266]/20 border border-[#C6A266]/45 text-[#DEC08A] text-[10px] font-semibold uppercase tracking-[0.16em]">
                                    All-in-One
                                </span>
                                <span class="text-[11px] text-gading/60 tabular-nums">
                                    Android 7.0+ &middot; v{{ $app['version'] }} &middot; {{ $app['size_label'] }}
                                </span>
                            </div>
                            <h2 class="font-serif text-3xl sm:text-4xl text-gading leading-tight">
                                KAPAU 99
                            </h2>
                            <p class="text-xs sm:text-sm text-gading/70 max-w-lg">
                                Pelanggan &amp; Panel Pengelola dalam satu aplikasi ringan — navigasi &amp; tampilan otomatis menyesuaikan peran Anda.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row lg:flex-col gap-2.5 shrink-0 lg:min-w-[290px]">
                        @if($app['available'])
                            <a
                                href="{{ $app['download_url'] }}"
                                class="inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-xl bg-[#C6A266] hover:bg-[#D5B57D] text-[#18130F] text-xs font-bold uppercase tracking-[0.16em] transition-colors"
                            >
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                <span>Unduh APK ({{ $app['size_label'] }})</span>
                            </a>
                        @else
                            <div class="px-5 py-3.5 rounded-xl bg-white/10 border border-white/15 text-center text-xs text-gading/75">
                                Paket APK sedang disiapkan.
                            </div>
                        @endif

                        <button
                            type="button"
                            x-on:click="installPwa()"
                            class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-gading/20 bg-white/5 hover:border-[#C6A266]/60 text-gading text-xs font-medium transition-colors cursor-pointer"
                        >
                            <span x-text="pwaInstalled ? 'Terpasang di Layar Utama' : 'Pasang Tanpa APK (iPhone / Web App)'"></span>
                        </button>
                    </div>
                </div>

                <!-- Dua Mode Fleksibel dalam 1 Aplikasi -->
                <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-garis">
                    <!-- Mode Pelanggan -->
                    <div class="p-6 sm:p-9 space-y-5">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.24em] text-grab font-semibold">Mode Pelanggan</p>
                                <h3 class="font-serif text-2xl sm:text-3xl text-kopi mt-0.5">Pesan &amp; Reservasi Cepat</h3>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-grab-soft border border-grab-border text-grab text-[10px] font-semibold uppercase tracking-[0.14em] shrink-0">
                                Umum
                            </span>
                        </div>

                        <ul class="space-y-3 text-sm text-kopi">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Katalog hidangan lengkap ala pesan antar: tambah cepat, catatan dapur per menu, dan keranjang tersimpan</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Reservasi 4 meja (4 kursi/meja) lengkap dengan denah ruang makan 2D interaktif</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Masuk langsung dengan akun Google atau verifikasi 2 langkah Gmail OTP &amp; Lupa Kata Sandi</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Notifikasi otomatis di HP ketika pesanan sedang dimasak dapur atau siap diambil</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-champagne mt-2 shrink-0"></span>
                                <span>Terhubung langsung ke WhatsApp konfirmasi &amp; peta rute Google Maps Puncak Cisarua</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Mode Pengelola / Admin -->
                    <div class="p-6 sm:p-9 bg-[#FAF6EE]/65 space-y-5">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.24em] text-marun font-semibold">Mode Pengelola &amp; Dapur</p>
                                <h3 class="font-serif text-2xl sm:text-3xl text-kopi mt-0.5">Executive Suite + Alarm Order</h3>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-marun/10 border border-marun/25 text-marun text-[10px] font-semibold uppercase tracking-[0.14em] shrink-0">
                                Notif Live
                            </span>
                        </div>

                        <ul class="space-y-3 text-sm text-kopi">
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-marun mt-2 shrink-0"></span>
                                <span><strong>Notifikasi Pesanan Masuk Real-Time</strong> berbunyi &amp; bergetar di HP — tetap aktif walau berpindah ke menu pelanggan atau layar HP terkunci</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-marun mt-2 shrink-0"></span>
                                <span>Beralih fleksibel antara situs publik dan Panel Pengelola dalam 1 aplikasi tanpa pindah APK</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-marun mt-2 shrink-0"></span>
                                <span>Ikhtisar omzet harian, grafik 7 hari, 5 hidangan terlaris, dan ubah status pesanan dalam 1 ketukan</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-marun mt-2 shrink-0"></span>
                                <span>Tambah/ubah menu &amp; unggah foto hidangan langsung dari galeri HP, kelola reservasi, 4 meja, dan pengaturan toko</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-marun mt-2 shrink-0"></span>
                                <span>Akses aman: cukup ketuk menu <strong>Pengelola</strong> di bagian bawah/menu, lalu masuk dengan akun admin Anda</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </article>

            <!-- Panduan Instalasi 3 Langkah Ringkas -->
            <div class="bg-kertas border border-garis rounded-2xl p-7 sm:p-10 space-y-6">
                <div class="border-b border-garis pb-5">
                    <p class="text-[10px] uppercase tracking-[0.26em] text-champagne-dark font-semibold">Panduan Singkat Android</p>
                    <h2 class="font-serif text-2xl sm:text-3xl text-kopi mt-1">Cara Memasang KAPAU99.apk di HP</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                    <div class="space-y-2">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gading border border-champagne/60 font-serif text-base font-semibold text-kopi">1</span>
                        <h3 class="font-semibold text-kopi">Unduh KAPAU99.apk</h3>
                        <p class="text-xs text-kopi-muted leading-relaxed">
                            Ketuk tombol <strong>Unduh APK</strong> di atas. Jika Chrome menampilkan konfirmasi keamanan APK, pilih <em>Tetap Download</em>.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gading border border-champagne/60 font-serif text-base font-semibold text-kopi">2</span>
                        <h3 class="font-semibold text-kopi">Izinkan &amp; Pasang</h3>
                        <p class="text-xs text-kopi-muted leading-relaxed">
                            Buka file <code>KAPAU99.apk</code> yang selesai diunduh, aktifkan izin <em>Instal aplikasi tidak dikenal</em> untuk browser, lalu tekan <strong>Instal</strong>.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gading border border-champagne/60 font-serif text-base font-semibold text-kopi">3</span>
                        <h3 class="font-semibold text-kopi">Izinkan Notifikasi</h3>
                        <p class="text-xs text-kopi-muted leading-relaxed">
                            Tekan <strong>Izinkan Notifikasi</strong> saat aplikasi dibuka agar pelanggan mendapat update status pesanan dan admin menerima alarm pesanan baru secara langsung.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
