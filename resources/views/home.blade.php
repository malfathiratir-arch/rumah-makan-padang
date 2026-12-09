<x-layouts.app
    title="Rumah Makan Kapau, Puncak Cisarua"
    metaDescription="KAPAU 99 menyajikan masakan Nagari Kapau, Bukittinggi di Jl. Raya Puncak KM 79, Leuwimalang, Cisarua, Bogor. Rendang delapan jam, gulai tambusu, dendeng batokok lado mudo, dan teh talua."
>
    <!-- =================================================================
         1. HERO — EDITORIAL MAGAZINE COVER (FOTO BERSIH TANPA OVERLAY TEKS)
    ================================================================== -->
    <section class="pt-28 sm:pt-36 pb-16 sm:pb-24 bg-gading">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
            <!-- Masthead Copy -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-end pb-10 sm:pb-14">
                <div class="lg:col-span-7">
                    <h1 class="font-serif text-[2.75rem] sm:text-6xl lg:text-[4.5rem] leading-[1.03] text-kopi">
                        Rendang dimasak delapan jam.
                        <span class="block italic text-kopi-muted mt-1">Tidak ada jalan pintas.</span>
                    </h1>
                </div>

                <div class="lg:col-span-5 space-y-6 lg:pb-2">
                    <p class="text-[15px] text-kopi-muted leading-[1.75] max-w-md">
                        Masakan Nagari Kapau dari kuali besar — santan perasan pertama, cabai hijau digiling di atas batu, disajikan hangat di jalur Puncak, Cisarua.
                    </p>
                    <div class="flex flex-wrap items-center gap-6">
                        <a href="{{ route('reservation.index') }}" class="btn-primary">
                            Reservasi Meja
                        </a>
                        <a href="{{ route('menu.index') }}" class="link-editorial">
                            Lihat Daftar Menu
                        </a>
                    </div>
                </div>
            </div>

            <!-- Foto Utama Bernapas Penuh Tanpa Teks Menumpuk -->
            <figure class="space-y-3.5">
                <div class="overflow-hidden bg-krem border border-garis">
                    <img
                        data-hero-photo
                        src="{{ asset('images/hero.webp') }}"
                        alt="Sajian lengkap Nasi Kapau 99 di meja travertine hangat: rendang daging delapan jam, gulai, sambal lado mudo, daun singkong, dan nasi beras Solok beralas daun pisang"
                        class="w-full aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/10] object-cover object-center"
                        fetchpriority="high"
                    >
                </div>
                <figcaption class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-kopi-dim tracking-[0.04em] pt-1">
                    <span>{{ $siteSettings['address'] }}</span>
                    <span class="tabular-nums">{{ $siteSettings['opening_days'] ?? 'Setiap Hari' }} · {{ $settingsService->openingHoursDisplay() }}</span>
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- =================================================================
         2. ASAL DAPUR — ESAI PENDEK & FOTO KUALI TEMBAGA
    ================================================================== -->
    <section class="section-space bg-gading border-t border-garis">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-5 space-y-6 lg:pt-6" data-reveal>
                    <p class="eyebrow">Nagari Kapau, Bukittinggi</p>
                    <h2 class="font-serif text-4xl sm:text-[2.95rem] leading-[1.08] text-kopi">
                        Disendok langsung dari kuali besar, bukan dipanaskan ulang.
                    </h2>
                    <div class="space-y-4 text-[15px] text-kopi-muted leading-[1.8] pt-2">
                        <p>
                            Di kaki Gunung Marapi, masakan Kapau menjaga satu kebiasaan lama: semua lauk dimasak dalam porsi kuali besar lalu disendok hangat memakai sendok tempurung bertangkai panjang.
                        </p>
                        <p>
                            Gulai nangka muda selalu ditemani kol dan kacang panjang, tambusu diisi kocokan telur bebek pilihan, dan rendang dibiarkan menyusut sampai bumbu menghitam melekat pada serat sengkel.
                        </p>
                    </div>
                    <p class="font-serif italic text-xl text-kopi pt-4 border-t border-garis">
                        Api pertama di dapur kami menyala pukul 04.30 setiap pagi.
                    </p>
                </div>

                <div class="lg:col-span-6 lg:col-start-7" data-reveal>
                    <figure class="space-y-3">
                        <div class="overflow-hidden bg-krem border border-garis">
                            <img
                                data-parallax-img
                                src="{{ asset('images/story-kitchen.webp') }}"
                                alt="Kuali tembaga, cobek batu, rempah kunyit, serai, cabai segar, dan santan murni di dapur pagi KAPAU 99"
                                class="w-full aspect-[4/3] object-cover"
                                loading="lazy"
                            >
                        </div>
                        <figcaption class="text-xs text-kopi-dim leading-relaxed">
                            Kuali tembaga, santan perasan pertama, dan rempah segar sebelum digiling di atas batu.
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         3. PILIHAN KUALI HARI INI — FORMAT BUKU MENU CETAK + FOTO STUDIO
    ================================================================== -->
    <section id="andalan" class="section-space bg-krem border-t border-garis">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <!-- Kolom Foto Editorial Kiri (Sticky di Desktop) -->
                <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-28" data-reveal>
                    <figure class="space-y-2.5">
                        <div class="overflow-hidden bg-gading border border-garis-kuat/70">
                            <img
                                src="{{ asset('images/menu/rendang.webp') }}"
                                alt="Rendang Daging Kapau dalam mangkuk keramik buatan tangan"
                                class="w-full aspect-[4/3] object-cover"
                                loading="lazy"
                            >
                        </div>
                        <figcaption class="flex items-center justify-between text-[11px] text-kopi-dim">
                            <span>Rendang Daging Kapau</span>
                            <span>Masak delapan jam</span>
                        </figcaption>
                    </figure>

                    <figure class="hidden lg:block space-y-2.5">
                        <div class="overflow-hidden bg-gading border border-garis-kuat/70">
                            <img
                                src="{{ asset('images/gallery/plating.webp') }}"
                                alt="Penyajian hidangan Nasi Kapau dengan nasi beras Solok dan sambal lado mudo"
                                class="w-full aspect-[16/10] object-cover"
                                loading="lazy"
                            >
                        </div>
                        <figcaption class="text-[11px] text-kopi-dim">
                            Nasi beras Solok beralas daun pisang dengan pilihan lauk harian.
                        </figcaption>
                    </figure>
                </div>

                <!-- Kolom Daftar Buku Menu Cetak Kanan -->
                <div class="lg:col-span-6 lg:col-start-7" data-reveal>
                    <div class="pb-8 border-b border-garis-kuat flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div class="space-y-2">
                            <p class="eyebrow">Hidangan Pilihan</p>
                            <h2 class="font-serif text-4xl sm:text-5xl text-kopi leading-none">
                                Dari Kuali Pagi Ini
                            </h2>
                        </div>
                        <span class="text-xs text-kopi-dim">Harga dalam Rupiah</span>
                    </div>

                    <div class="divide-y divide-garis-kuat/70">
                        @forelse($signatureDishes as $dish)
                            <article class="py-6 flex items-start justify-between gap-6 group">
                                <div class="space-y-1.5 max-w-md">
                                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-0.5">
                                        <h3 class="font-serif text-2xl sm:text-[1.65rem] text-kopi leading-snug group-hover:text-marun transition-colors">
                                            {{ $dish->name }}
                                        </h3>
                                        @if($dish->is_spicy)
                                            <span class="font-serif italic text-sm text-marun">· {{ strtolower($dish->spice_label) }}</span>
                                        @endif
                                    </div>
                                    <p class="text-[13.5px] text-kopi-muted leading-relaxed">
                                        {{ $dish->description }}
                                    </p>
                                </div>

                                <div class="text-right shrink-0 space-y-2 pt-0.5">
                                    <p class="font-serif text-xl text-kopi tabular-nums">{{ $dish->formatted_price }}</p>
                                    <button
                                        type="button"
                                        onclick="window.Livewire?.dispatch('cart-add', { menuItemId: {{ $dish->id }}, quantity: 1 })"
                                        class="text-[11px] uppercase tracking-[0.18em] text-kopi-muted hover:text-marun border-b border-transparent hover:border-marun pb-0.5 transition-colors cursor-pointer"
                                    >
                                        + Pesan
                                    </button>
                                </div>
                            </article>
                        @empty
                            <p class="py-8 text-sm text-kopi-muted">
                                Daftar hidangan terbaru sedang disiapkan dapur kami. Lihat seluruh menu yang tersedia di bawah.
                            </p>
                        @endforelse
                    </div>

                    <div class="pt-9 border-t border-garis-kuat flex flex-wrap items-center justify-between gap-4">
                        <a href="{{ route('menu.index') }}" class="link-editorial">
                            Buka Seluruh Daftar Menu ({{ $availableMenuCount }} Hidangan) &rarr;
                        </a>
                        <a href="{{ route('order.index') }}" class="text-xs text-kopi-muted hover:text-kopi">
                            Lanjut ke Pemesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         4. RUANG, REMPAH & RACIKAN — EDITORIAL PHOTO ESSAY
    ================================================================== -->
    <section class="section-space bg-gading border-t border-garis">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12 space-y-16 lg:space-y-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end" data-reveal>
                <div class="lg:col-span-6 space-y-2">
                    <p class="eyebrow">Ruang &amp; Dapur</p>
                    <h2 class="font-serif text-4xl sm:text-5xl text-kopi leading-[1.06]">
                        Suasana tenang untuk rasa yang berani.
                    </h2>
                </div>
                <p class="lg:col-span-5 lg:col-start-8 text-[14.5px] text-kopi-muted leading-relaxed">
                    Ruang makan kami hanya menampung sedikit meja agar setiap jamuan berlangsung tanpa tergesa — dari makan siang rekan kerja hingga santap malam keluarga.
                </p>
            </div>

            <!-- Baris 1: Ruang Makan + Rempah Giling Batu -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                <figure class="lg:col-span-7 space-y-3" data-reveal>
                    <div class="overflow-hidden bg-krem border border-garis">
                        <img
                            src="{{ asset('images/gallery/interior.webp') }}"
                            alt="Ruang makan utama KAPAU 99 yang tenang bermandikan cahaya pagi alami"
                            class="w-full aspect-[16/11] object-cover"
                            loading="lazy"
                        >
                    </div>
                    <figcaption class="text-xs text-kopi-dim">
                        Ruang makan utama — cahaya alami, kayu hangat, dan jarak antar meja yang lapang.
                    </figcaption>
                </figure>

                <div class="lg:col-span-5 space-y-8 lg:pt-12" data-reveal>
                    <figure class="space-y-3">
                        <div class="overflow-hidden bg-krem border border-garis">
                            <img
                                src="{{ asset('images/gallery/spices.webp') }}"
                                alt="Rempah segar Minangkabau: kunyit tua, serai, cabai merah, cabai hijau, dan cobek batu"
                                class="w-full aspect-[4/3] object-cover"
                                loading="lazy"
                            >
                        </div>
                        <figcaption class="text-xs text-kopi-dim">
                            Kunyit tua, lengkuas, serai, dan cabai yang digiling kasar di batu setiap subuh.
                        </figcaption>
                    </figure>

                    <div class="space-y-2.5 border-t border-garis pt-5">
                        <h3 class="font-serif text-2xl text-kopi">Bumbu basah, bukan bubuk kering.</h3>
                        <p class="text-sm text-kopi-muted leading-relaxed">
                            Cabai hijau Bukittinggi dikukus singkat sebelum ditumbuk kasar agar aromanya bersih, lalu disiram minyak kelapa hangat sesaat sebelum disajikan.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Jamuan Meja + Teh Talua -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center pt-4">
                <div class="lg:col-span-5 space-y-8 order-2 lg:order-1" data-reveal>
                    <figure class="space-y-3">
                        <div class="overflow-hidden bg-krem border border-garis">
                            <img
                                src="{{ asset('images/gallery/dining.webp') }}"
                                alt="Penataan meja jamuan KAPAU 99 dengan keramik buatan tangan dan linen gading"
                                class="w-full aspect-[4/3] object-cover"
                                loading="lazy"
                            >
                        </div>
                        <figcaption class="text-xs text-kopi-dim">
                            Penataan meja untuk makan siang maupun jamuan keluarga.
                        </figcaption>
                    </figure>

                    <div class="space-y-2.5 border-t border-garis pt-5">
                        <h3 class="font-serif text-2xl text-kopi">Ditutup segelas Teh Talua.</h3>
                        <p class="text-sm text-kopi-muted leading-relaxed">
                            Kuning telur ayam kampung dikocok tangan bersama gula aren hingga berbusa halus, dituangi seduhan teh hitam pekat dan perasan jeruk nipis segar.
                        </p>
                    </div>
                </div>

                <figure class="lg:col-span-6 lg:col-start-7 order-1 lg:order-2 space-y-3" data-reveal>
                    <div class="overflow-hidden bg-krem border border-garis">
                        <img
                            src="{{ asset('images/menu/teh-talua.webp') }}"
                            alt="Segelas Teh Talua asli Minang berlapis busa lembut dengan irisan jeruk nipis"
                            class="w-full aspect-[4/3] object-cover"
                            loading="lazy"
                        >
                    </div>
                    <figcaption class="flex items-center justify-between text-xs text-kopi-dim">
                        <span>Teh Talua Asli Minang</span>
                        <span class="tabular-nums">Rp24.000</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- =================================================================
         5. CATATAN TAMU — SATU PITA GELAP HANGAT YANG BERSAHAJA
    ================================================================== -->
    <section
        class="section-space bg-gelap text-gading"
        x-data="{
            active: 0,
            items: @js($testimonials),
            prev() { this.active = (this.active - 1 + this.items.length) % this.items.length; },
            next() { this.active = (this.active + 1) % this.items.length; }
        }"
    >
        <div class="max-w-4xl mx-auto px-5 sm:px-8 lg:px-12 space-y-12">
            <div class="flex items-center justify-between border-b border-gading/15 pb-5 text-[11px] uppercase tracking-[0.24em] text-gading/55">
                <span>Catatan Tamu</span>
                <span class="tabular-nums" x-text="'0' + (active + 1) + ' / 0' + items.length"></span>
            </div>

            <div class="min-h-[190px] flex items-center">
                <template x-for="(item, idx) in items" :key="idx">
                    <blockquote
                        x-show="active === idx"
                        x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        class="space-y-7 w-full"
                    >
                        <p class="font-serif italic text-3xl sm:text-4xl lg:text-[2.65rem] leading-[1.26] text-gading">
                            &ldquo;<span x-text="item.quote"></span>&rdquo;
                        </p>
                        <footer class="text-xs text-gading/65 tracking-[0.06em]">
                            <span class="text-gading font-medium" x-text="item.author"></span>
                            <span class="mx-2 text-gading/35">·</span>
                            <span x-text="item.context"></span>
                        </footer>
                    </blockquote>
                </template>
            </div>

            <div class="flex items-center gap-8 pt-2 text-[11px] uppercase tracking-[0.22em] text-gading/65">
                <button type="button" x-on:click="prev()" class="hover:text-gading transition-colors cursor-pointer">&larr; Sebelumnya</button>
                <button type="button" x-on:click="next()" class="hover:text-gading transition-colors cursor-pointer">Berikutnya &rarr;</button>
            </div>
        </div>
    </section>

    <!-- =================================================================
         6. KUNJUNGI KAMI — INFORMASI RINGKAS & PETA TERANG
    ================================================================== -->
    <section class="section-space bg-gading">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                <div class="lg:col-span-5 space-y-8" data-reveal>
                    <div class="space-y-3">
                        <p class="eyebrow">Kunjungi Kami</p>
                        <h2 class="font-serif text-4xl sm:text-5xl text-kopi leading-[1.06]">
                            Meja Menunggu di Jalur Puncak.
                        </h2>
                    </div>

                    <dl class="divide-y divide-garis border-y border-garis text-sm">
                        <div class="py-4 grid grid-cols-3 gap-4">
                            <dt class="text-[11px] uppercase tracking-[0.2em] text-kopi-dim pt-0.5">Alamat</dt>
                            <dd class="col-span-2 text-kopi leading-relaxed">{{ $siteSettings['address'] }}</dd>
                        </div>
                        <div class="py-4 grid grid-cols-3 gap-4">
                            <dt class="text-[11px] uppercase tracking-[0.2em] text-kopi-dim pt-0.5">Jam Buka</dt>
                            <dd class="col-span-2 text-kopi tabular-nums">
                                {{ $siteSettings['opening_days'] }}<br>
                                {{ $settingsService->openingHoursDisplay() }}
                            </dd>
                        </div>
                        <div class="py-4 grid grid-cols-3 gap-4">
                            <dt class="text-[11px] uppercase tracking-[0.2em] text-kopi-dim pt-0.5">Kontak</dt>
                            <dd class="col-span-2 text-kopi tabular-nums">
                                {{ $siteSettings['phone_display'] }} ·
                                <a href="https://wa.me/{{ $settingsService->whatsappNumber() }}" target="_blank" rel="noopener" class="underline underline-offset-4 hover:text-marun">
                                    WhatsApp
                                </a>
                            </dd>
                        </div>
                        <div class="py-4 grid grid-cols-3 gap-4">
                            <dt class="text-[11px] uppercase tracking-[0.2em] text-kopi-dim pt-0.5">Pengantaran</dt>
                            <dd class="col-span-2 text-kopi-muted leading-relaxed">
                                Khusus pesanan besar (min. {{ $settingsService->deliveryMinPortions() }} porsi atau {{ $settingsService->formattedDeliveryMinAmount() }}) untuk acara, kantor, atau syukuran.
                            </dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <a href="{{ route('reservation.index') }}" class="btn-primary">Reservasi Meja</a>
                        <a href="{{ route('order.index') }}" class="btn-outline">Pesan Ambil di Tempat</a>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-3" data-reveal>
                    <div class="border border-garis bg-krem overflow-hidden">
                        <iframe
                            title="Peta Lokasi KAPAU 99"
                            src="{{ $siteSettings['maps_embed_url'] }}"
                            class="w-full h-[380px] sm:h-[440px] saturate-[0.6] sepia-[0.14]"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                    <div class="flex items-center justify-between text-xs text-kopi-dim">
                        <span>Leuwimalang, Cisarua · Kabupaten Bogor</span>
                        <a href="{{ $siteSettings['maps_link_url'] }}" target="_blank" rel="noopener" class="text-kopi hover:text-marun underline underline-offset-4">
                            Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
