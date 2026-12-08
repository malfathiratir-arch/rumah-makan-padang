<x-layouts.app
    title="Nasi Padang Premium dari Dapur Kapau"
    metaDescription="KAPAU 99 menyajikan masakan Minang dan Nasi Kapau kelas atas di Kebayoran Baru. Rendang dimasak delapan jam, gulai tunjang, dendeng batokok lado mudo, dan teh talua asli Minang."
>
    <!-- =================================================================
         1. HERO — FOTO FULL-WIDTH MEJA MEWAH + OVERLAY GRADASI TIPIS
    ================================================================== -->
    <section class="relative min-h-[88vh] lg:min-h-[92vh] flex items-end lg:items-center overflow-hidden bg-gelap">
        <img
            data-hero-photo
            src="{{ asset('images/hero.webp') }}"
            alt="Hidangan Nasi Padang Kapau 99 di meja marmer travertine hangat dengan rendang, gulai, sambal lado mudo, dan nasi beralas daun pisang"
            class="absolute inset-0 w-full h-full object-cover object-center"
            fetchpriority="high"
        >
        <!-- Overlay gradasi halus agar teks terbaca tajam sambil menjaga kehangatan foto -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#1D150F]/80 via-[#1D150F]/46 to-[#1D150F]/15"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#1D150F]/55 via-transparent to-[#1D150F]/25"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 w-full pt-32 pb-16 sm:pb-20 lg:py-28">
            <div class="max-w-2xl space-y-6 sm:space-y-7">
                <div data-hero-reveal class="inline-flex items-center gap-3">
                    <span class="w-9 h-px bg-champagne"></span>
                    <span class="text-[11px] font-semibold uppercase tracking-[0.32em] text-gading/90">
                        Nagari Kapau · Bukittinggi
                    </span>
                </div>

                <h1 data-hero-reveal class="font-serif text-5xl sm:text-6xl lg:text-[4.6rem] leading-[1.03] font-medium text-gading">
                    Rendang dimasak delapan jam.
                    <span class="block italic font-normal text-krem mt-1">Tidak ada jalan pintas.</span>
                </h1>

                <p data-hero-reveal class="text-base sm:text-lg text-gading/88 leading-relaxed max-w-xl font-light">
                    Santan perasan pertama, cabai digiling kasar di atas batu, dan hidangan yang disendok langsung dari kuali hangat — disajikan dalam ruang makan yang tenang.
                </p>

                <div data-hero-reveal class="pt-3 flex flex-wrap items-center gap-4">
                    <a href="{{ route('menu.index') }}" class="btn-primary">
                        Pesan Sekarang
                    </a>
                    <a href="{{ route('reservation.index') }}" class="btn-outline-light">
                        Reservasi Meja
                    </a>
                </div>

                <div data-hero-reveal class="pt-7 mt-4 border-t border-gading/20 grid grid-cols-2 sm:grid-cols-3 gap-6 text-xs text-gading/80">
                    <div>
                        <p class="uppercase tracking-[0.22em] text-champagne">Jam Buka</p>
                        <p class="mt-1 tabular-nums text-gading">{{ $settingsService->openingHoursDisplay() }}</p>
                    </div>
                    <div>
                        <p class="uppercase tracking-[0.22em] text-champagne">Layanan</p>
                        <p class="mt-1 text-gading">Makan di Tempat & Ambil</p>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <p class="uppercase tracking-[0.22em] text-champagne">Pesanan Besar</p>
                        <p class="mt-1 tabular-nums text-gading">Antar min. {{ $settingsService->deliveryMinPortions() }} porsi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         2. CERITA BRAND — DUA KOLOM ASIMETRIS (LATAR PUTIH GADING)
    ================================================================== -->
    <section class="section-space bg-gading">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <!-- Foto Dapur & Rempah (7 Kolom) -->
                <div class="lg:col-span-7" data-reveal>
                    <div class="overflow-hidden rounded-xl border border-champagne/25 shadow-[0_18px_45px_-24px_rgba(43,33,24,0.22)] bg-krem">
                        <img
                            src="{{ asset('images/story-kitchen.webp') }}"
                            alt="Kuali tembaga, cobek batu, rempah kunyit, serai, cabai segar, dan teko santan murni di dapur KAPAU 99"
                            class="w-full aspect-[4/3] object-cover transition-transform duration-700 hover:scale-[1.02]"
                            loading="lazy"
                        >
                    </div>
                </div>

                <!-- Teks Singkat Berkarakter (5 Kolom) -->
                <div class="lg:col-span-5 space-y-6" data-reveal>
                    <p class="eyebrow">Warisan Dapur</p>
                    <h2 class="font-serif text-4xl sm:text-5xl text-kopi leading-[1.08]">
                        Akar Nagari Kapau, dalam ketenangan ruang modern.
                    </h2>
                    <div class="gold-rule w-16"></div>
                    <div class="space-y-4 text-[15px] text-kopi-muted leading-relaxed">
                        <p>
                            Masakan Kapau lahir di kaki Gunung Marapi dengan disiplin sederhana: lauk dimasak dalam kuali besar dan disendok hangat tanpa dipanaskan berulang.
                        </p>
                        <p>
                            Di KAPAU 99, gulai nangka selalu hadir bersama kol dan kacang panjang, tambusu diisi kocokan telur bebek pilihan, dan rendang dibiarkan menyusut sampai bumbu menghitam melekat pada serat daging.
                        </p>
                    </div>

                    <div class="pt-6 border-t border-champagne/30 grid grid-cols-3 gap-5">
                        <div>
                            <p class="font-serif text-3xl text-kopi tabular-nums">8 Jam</p>
                            <p class="text-xs text-kopi-dim mt-1">Masak rendang</p>
                        </div>
                        <div>
                            <p class="font-serif text-3xl text-kopi tabular-nums">100%</p>
                            <p class="text-xs text-kopi-dim mt-1">Santan segar</p>
                        </div>
                        <div>
                            <p class="font-serif text-3xl text-kopi">Batu</p>
                            <p class="text-xs text-kopi-dim mt-1">Gilingan sambal</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         3. MENU ANDALAN — GRID ASIMETRIS FOTO BESAR (LATAR KREM LEMBUT)
    ================================================================== -->
    <section id="andalan" class="section-space bg-krem border-y border-champagne/25">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14" data-reveal>
                <div class="space-y-3 max-w-xl">
                    <p class="eyebrow">Menu Andalan</p>
                    <h2 class="font-serif text-4xl sm:text-5xl text-kopi leading-[1.06]">
                        Pilihan Utama dari Kuali Pagi Ini
                    </h2>
                </div>
                <a href="{{ route('menu.index') }}" class="btn-outline self-start md:self-auto text-xs">
                    Lihat Seluruh Menu &rarr;
                </a>
            </div>

            @php
                $heroDish = $signatureDishes->first();
                $secondaryDishes = $signatureDishes->slice(1, 4);
            @endphp

            @if($heroDish)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-7">
                    <!-- Satu Kartu Sorotan Besar (Kiri, 6 Kolom, 2 Baris) -->
                    <article data-reveal class="lg:col-span-6 lg:row-span-2 group card-luxury overflow-hidden flex flex-col">
                        <div class="relative flex-1 min-h-[280px] lg:min-h-[380px] overflow-hidden bg-krem">
                            <img
                                src="{{ $heroDish->image_url }}"
                                alt="{{ $heroDish->name }}"
                                class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                loading="lazy"
                            >
                            <div class="absolute top-5 left-5 flex items-center gap-2">
                                <span class="px-3 py-1 rounded bg-marun text-[10px] font-medium uppercase tracking-[0.22em] text-gading">
                                    Andalan Utama
                                </span>
                            </div>
                        </div>

                        <div class="p-7 sm:p-8 flex flex-col justify-between gap-5 bg-white">
                            <div class="space-y-2.5">
                                <div class="flex items-baseline justify-between gap-4">
                                    <h3 class="font-serif text-3xl text-kopi group-hover:text-marun transition-colors">
                                        {{ $heroDish->name }}
                                    </h3>
                                    <span class="font-serif text-2xl font-medium text-kopi tabular-nums shrink-0">
                                        {{ $heroDish->formatted_price }}
                                    </span>
                                </div>
                                <p class="text-sm text-kopi-muted leading-relaxed">
                                    {{ $heroDish->description }}
                                </p>
                            </div>
                            <div class="pt-3 border-t border-garis flex items-center justify-between">
                                <span class="text-xs text-kopi-dim">{{ $heroDish->subtitle }}</span>
                                <button
                                    type="button"
                                    onclick="window.Livewire?.dispatch('cart-add', { menuItemId: {{ $heroDish->id }}, quantity: 1 })"
                                    class="btn-primary py-2.5 px-5 text-xs cursor-pointer"
                                >
                                    + Tambah ke Pesanan
                                </button>
                            </div>
                        </div>
                    </article>

                    <!-- Empat Kartu Lebih Kecil di Kanan (6 Kolom, Grid 2x2) -->
                    <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-7">
                        @foreach($secondaryDishes as $dish)
                            <article data-reveal class="group card-luxury overflow-hidden flex flex-col">
                                <div class="relative aspect-[4/3] overflow-hidden bg-krem">
                                    <img
                                        src="{{ $dish->image_url }}"
                                        alt="{{ $dish->name }}"
                                        class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                        loading="lazy"
                                    >
                                    @if($dish->is_spicy)
                                        <span class="absolute top-3.5 left-3.5 px-2.5 py-0.5 rounded bg-marun/90 text-[10px] font-medium uppercase tracking-[0.18em] text-gading">
                                            {{ $dish->spice_label }}
                                        </span>
                                    @endif
                                </div>
                                <div class="p-5 flex-1 flex flex-col justify-between gap-4 bg-white">
                                    <div>
                                        <h3 class="font-serif text-2xl text-kopi leading-snug group-hover:text-marun transition-colors">
                                            {{ $dish->name }}
                                        </h3>
                                        <p class="text-xs text-kopi-muted mt-1.5 line-clamp-2 leading-relaxed">
                                            {{ $dish->description }}
                                        </p>
                                    </div>
                                    <div class="pt-3 border-t border-garis flex items-center justify-between gap-2">
                                        <span class="font-serif text-xl font-medium text-kopi tabular-nums">
                                            {{ $dish->formatted_price }}
                                        </span>
                                        <button
                                            type="button"
                                            onclick="window.Livewire?.dispatch('cart-add', { menuItemId: {{ $dish->id }}, quantity: 1 })"
                                            class="text-xs font-medium uppercase tracking-[0.16em] text-marun hover:text-kopi transition-colors cursor-pointer"
                                        >
                                            + Tambah
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- =================================================================
         4. DARI DAPUR KAMI — SATU-SATUNYA SECTION 3D (ANIMASI PROSES TERANG)
    ================================================================== -->
    <section id="dari-dapur-kami" class="section-space bg-gading">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 space-y-24">
            <div class="max-w-2xl space-y-3" data-reveal>
                <p class="eyebrow">Dari Dapur Kami</p>
                <h2 class="font-serif text-4xl sm:text-5xl text-kopi leading-[1.06]">
                    Setiap Rasa Dimulai dari Proses yang Tidak Tergesa.
                </h2>
                <p class="text-[15px] text-kopi-muted leading-relaxed pt-1">
                    Gulir perlahan atau pilih tahapan di samping untuk melihat perjalanan bumbu kami dari cobek batu hingga tersaji hangat di meja.
                </p>
            </div>

            <!-- PROSES 01: MEMASAK RENDANG (5 TAHAPAN) -->
            <div data-process-rendang-3d class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Panggung 3D Terang Stylized (Kiri, 7 Kolom) -->
                <div class="lg:col-span-7 space-y-3">
                    <div class="relative rounded-xl border border-champagne/35 bg-[#F5EFE4] overflow-hidden shadow-[0_16px_40px_-24px_rgba(43,33,24,0.16)] h-[360px] sm:h-[440px]">
                        <div data-process-canvas class="w-full h-full"></div>

                        <!-- Fallback Rangkaian Foto untuk HP Lemah / Tanpa WebGL -->
                        <div data-process-fallback class="absolute inset-0 p-5 grid grid-cols-3 gap-3 bg-[#F5EFE4]">
                            <figure class="flex flex-col gap-2">
                                <img src="{{ asset('images/gallery/spices.webp') }}" alt="Rempah segar digiling" class="w-full flex-1 object-cover rounded-lg" loading="lazy">
                                <figcaption class="text-[11px] text-kopi-muted">01. Rempah segar digiling</figcaption>
                            </figure>
                            <figure class="flex flex-col gap-2">
                                <img src="{{ asset('images/story-kitchen.webp') }}" alt="Santan dituang ke kuali" class="w-full flex-1 object-cover rounded-lg" loading="lazy">
                                <figcaption class="text-[11px] text-kopi-muted">02. Dimasak di kuali tembaga</figcaption>
                            </figure>
                            <figure class="flex flex-col gap-2">
                                <img src="{{ asset('images/menu/rendang.webp') }}" alt="Rendang menghitam matang" class="w-full flex-1 object-cover rounded-lg" loading="lazy">
                                <figcaption class="text-[11px] text-kopi-muted">03. Menghitam 8 jam</figcaption>
                            </figure>
                        </div>

                        <div class="pointer-events-none absolute top-4 left-4 px-3.5 py-1.5 rounded-full bg-white/85 backdrop-blur-xs border border-champagne/35 text-[10px] font-semibold uppercase tracking-[0.22em] text-kopi">
                            Proses 01 · Rendang Kapau
                        </div>
                    </div>

                    <!-- Garis Progres Champagne -->
                    <div class="h-1 w-full bg-krem rounded-full overflow-hidden">
                        <div data-process-progress class="h-full bg-champagne transition-all duration-200" style="width: 12%"></div>
                    </div>
                </div>

                <!-- 5 Tahapan Teks Memasak Rendang (Kanan, 5 Kolom) -->
                <div class="lg:col-span-5 space-y-3">
                    <div class="pb-2">
                        <p class="eyebrow">Tahapan Memasak Rendang</p>
                        <h3 class="font-serif text-3xl text-kopi mt-1">Delapan Jam di Atas Bara Kecil</h3>
                    </div>

                    @php
                        $rendangSteps = [
                            ['num' => '01', 'title' => 'Rempah segar digiling', 'desc' => 'Cabai merah, kunyit, lengkuas, jahe, dan serai ditumbuk kasar di atas batu agar minyak atsirinya pecah alami.'],
                            ['num' => '02', 'title' => 'Santan dituang ke kuali', 'desc' => 'Santan perasan pertama dari kelapa tua dituangkan ke kuali tembaga bersama daun kunyit dan daun jeruk.'],
                            ['num' => '03', 'title' => 'Daging diaduk perlahan', 'desc' => 'Potongan sengkel sapi dimasukkan dan diaduk teratur dengan sendok kayu agar santan tidak pecah.'],
                            ['num' => '04', 'title' => 'Uap rempah mengepul', 'desc' => 'Api dikecilkan hingga kuah menyusut menjadi kalio keemasan dan aroma serai serta kelapa memenuhi dapur.'],
                            ['num' => '05', 'title' => 'Rendang menghitam dan matang', 'desc' => 'Memasuki jam kedelapan, minyak kelapa keluar sendiri dan dedak bumbu menghitam kering membalut daging.'],
                        ];
                    @endphp

                    <div class="space-y-2.5">
                        @foreach($rendangSteps as $idx => $step)
                            <button
                                type="button"
                                data-process-step="{{ $idx }}"
                                class="w-full text-left p-4 rounded-xl border transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'border-champagne bg-white shadow-[0_10px_28px_-16px_rgba(43,33,24,0.16)]' : 'border-transparent opacity-60 hover:opacity-100' }}"
                            >
                                <div class="flex items-start gap-3.5">
                                    <span class="text-xs font-semibold tracking-[0.2em] text-champagne tabular-nums pt-0.5">{{ $step['num'] }}</span>
                                    <div>
                                        <p class="font-serif text-xl text-kopi leading-snug">{{ $step['title'] }}</p>
                                        <p class="text-xs text-kopi-muted leading-relaxed mt-1">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="gold-rule"></div>

            <!-- PROSES 02: MERACIK MINUMAN TEH TALUA / ES JERUK (4 TAHAPAN) -->
            <div data-process-beverage-3d class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- 4 Tahapan Teks Minuman (Kiri, 5 Kolom) -->
                <div class="lg:col-span-5 order-2 lg:order-1 space-y-3">
                    <div class="pb-2">
                        <p class="eyebrow">Tahapan Meracik Minuman</p>
                        <h3 class="font-serif text-3xl text-kopi mt-1">Teh Talua &amp; Segarnya Jeruk Nipis</h3>
                    </div>

                    @php
                        $drinkSteps = [
                            ['num' => '01', 'title' => 'Gelas kaca tinggi disiapkan', 'desc' => 'Gelas bening disiapkan agar gradasi warna teh pekat dan lapisan busa krem terlihat bersih.'],
                            ['num' => '02', 'title' => 'Kuning telur dikocok berbuih', 'desc' => 'Kuning telur ayam kampung dikocok bersama gula aren hingga pucat lembut dan mengembang halus.'],
                            ['num' => '03', 'title' => 'Seduhan teh pekat dituang', 'desc' => 'Teh hitam seduhan mendidih dituang perlahan, mengangkat lapisan busa ke permukaan membentuk dua lapis.'],
                            ['num' => '04', 'title' => 'Es batu & perasan jeruk nipis', 'desc' => 'Untuk sajian dingin, es batu bening dijatuhkan lembut bersama irisan jeruk nipis untuk rasa bersih tanpa amis.'],
                        ];
                    @endphp

                    <div class="space-y-2.5">
                        @foreach($drinkSteps as $idx => $step)
                            <button
                                type="button"
                                data-process-step="{{ $idx }}"
                                class="w-full text-left p-4 rounded-xl border transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'border-champagne bg-white shadow-[0_10px_28px_-16px_rgba(43,33,24,0.16)]' : 'border-transparent opacity-60 hover:opacity-100' }}"
                            >
                                <div class="flex items-start gap-3.5">
                                    <span class="text-xs font-semibold tracking-[0.2em] text-champagne tabular-nums pt-0.5">{{ $step['num'] }}</span>
                                    <div>
                                        <p class="font-serif text-xl text-kopi leading-snug">{{ $step['title'] }}</p>
                                        <p class="text-xs text-kopi-muted leading-relaxed mt-1">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Panggung 3D Terang Stylized Minuman (Kanan, 7 Kolom) -->
                <div class="lg:col-span-7 order-1 lg:order-2 space-y-3">
                    <div class="relative rounded-xl border border-champagne/35 bg-[#F5EFE4] overflow-hidden shadow-[0_16px_40px_-24px_rgba(43,33,24,0.16)] h-[360px] sm:h-[440px]">
                        <div data-process-canvas class="w-full h-full"></div>

                        <!-- Fallback Rangkaian Foto untuk HP Lemah / Tanpa WebGL -->
                        <div data-process-fallback class="absolute inset-0 p-5 grid grid-cols-2 gap-4 bg-[#F5EFE4]">
                            <figure class="flex flex-col gap-2">
                                <img src="{{ asset('images/menu/teh-talua.webp') }}" alt="Teh Talua berlapis busa" class="w-full flex-1 object-cover rounded-lg" loading="lazy">
                                <figcaption class="text-xs text-kopi-muted">Teh Talua kocok berbuih lembut</figcaption>
                            </figure>
                            <figure class="flex flex-col gap-2">
                                <img src="{{ asset('images/menu/jeruk-nipis.webp') }}" alt="Es jeruk nipis segar" class="w-full flex-1 object-cover rounded-lg" loading="lazy">
                                <figcaption class="text-xs text-kopi-muted">Es batu &amp; perasan jeruk nipis segar</figcaption>
                            </figure>
                        </div>

                        <div class="pointer-events-none absolute top-4 left-4 px-3.5 py-1.5 rounded-full bg-white/85 backdrop-blur-xs border border-champagne/35 text-[10px] font-semibold uppercase tracking-[0.22em] text-kopi">
                            Proses 02 · Teh Talua &amp; Es Jeruk
                        </div>
                    </div>

                    <div class="h-1 w-full bg-krem rounded-full overflow-hidden">
                        <div data-process-progress class="h-full bg-champagne transition-all duration-200" style="width: 15%"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================================================================
         5. GALERI SUASANA — CAROUSEL FOTO HORIZONTAL (LATAR KREM)
    ================================================================== -->
    <section
        class="section-space bg-krem border-y border-champagne/25"
        x-data="{
            scrollTrack(dir) {
                const el = this.$refs.track;
                if (!el) return;
                el.scrollBy({ left: dir * Math.min(520, el.clientWidth * 0.85), behavior: 'smooth' });
            }
        }"
    >
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-12" data-reveal>
                <div class="space-y-3">
                    <p class="eyebrow">Galeri Suasana</p>
                    <h2 class="font-serif text-4xl sm:text-5xl text-kopi">
                        Ruang, Penyajian, dan Detail Rempah
                    </h2>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        x-on:click="scrollTrack(-1)"
                        class="w-11 h-11 rounded-full border border-champagne/55 bg-white text-kopi hover:bg-marun hover:text-gading hover:border-marun inline-flex items-center justify-center transition-colors cursor-pointer"
                        aria-label="Geser galeri ke kiri"
                    >
                        &larr;
                    </button>
                    <button
                        type="button"
                        x-on:click="scrollTrack(1)"
                        class="w-11 h-11 rounded-full border border-champagne/55 bg-white text-kopi hover:bg-marun hover:text-gading hover:border-marun inline-flex items-center justify-center transition-colors cursor-pointer"
                        aria-label="Geser galeri ke kanan"
                    >
                        &rarr;
                    </button>
                </div>
            </div>

            @php
                $galleryItems = [
                    ['src' => 'images/gallery/interior.webp', 'title' => 'Ruang Makan Utama', 'caption' => 'Cahaya pagi alami, kayu jati hangat, dan jarak antar meja yang lega.'],
                    ['src' => 'images/gallery/plating.webp', 'title' => 'Penyajian Meja', 'caption' => 'Lauk pauk hangat ditata dalam mangkuk keramik dan beralas daun pisang segar.'],
                    ['src' => 'images/gallery/spices.webp', 'title' => 'Rempah Pilihan', 'caption' => 'Bunga lawang, kayu manis, kunyit tua, dan cabai segar setiap pagi.'],
                    ['src' => 'images/gallery/dining.webp', 'title' => 'Jamuan Keluarga', 'caption' => 'Meja tenang untuk makan siang rekan kerja hingga santap malam keluarga.'],
                ];
            @endphp

            <div
                x-ref="track"
                class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar pb-2"
            >
                @foreach($galleryItems as $item)
                    <figure class="snap-start shrink-0 w-[84vw] sm:w-[430px] lg:w-[460px] group">
                        <div class="overflow-hidden rounded-xl border border-champagne/25 bg-white shadow-[0_14px_34px_-20px_rgba(43,33,24,0.18)]">
                            <img
                                src="{{ asset($item['src']) }}"
                                alt="{{ $item['title'] }} — KAPAU 99"
                                class="w-full aspect-[4/3] object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                loading="lazy"
                            >
                        </div>
                        <figcaption class="mt-4 px-1 flex items-baseline justify-between gap-4">
                            <div>
                                <p class="font-serif text-2xl text-kopi">{{ $item['title'] }}</p>
                                <p class="text-xs text-kopi-muted mt-1 leading-relaxed">{{ $item['caption'] }}</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <!-- =================================================================
         6. TESTIMONI — SATU-SATUNYA HIGHLIGHT GELAP, SERIF MIRING BESAR
    ================================================================== -->
    <section
        class="section-space bg-gelap text-gading"
        x-data="{
            active: 0,
            items: @js($testimonials),
            timer: null,
            start() {
                this.timer = setInterval(() => {
                    this.active = (this.active + 1) % this.items.length;
                }, 6500);
            },
            select(i) {
                this.active = i;
                clearInterval(this.timer);
                this.start();
            }
        }"
        x-init="start()"
    >
        <div class="max-w-4xl mx-auto px-5 sm:px-8 lg:px-10 text-center space-y-10">
            <p class="eyebrow">Catatan Tamu</p>

            <div class="relative min-h-[220px] sm:min-h-[200px] flex items-center justify-center">
                <template x-for="(item, idx) in items" :key="idx">
                    <blockquote
                        x-show="active === idx"
                        x-transition:enter="transition ease-out duration-700"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-300 absolute inset-0 flex flex-col justify-center"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="space-y-8"
                    >
                        <p class="font-serif italic text-3xl sm:text-4xl lg:text-[2.75rem] leading-[1.24] text-gading font-normal">
                            &ldquo;<span x-text="item.quote"></span>&rdquo;
                        </p>
                        <footer class="space-y-1">
                            <p class="text-xs uppercase tracking-[0.26em] text-champagne font-medium" x-text="item.author"></p>
                            <p class="text-xs text-gading/60" x-text="item.context"></p>
                        </footer>
                    </blockquote>
                </template>
            </div>

            <!-- Indikator Garis Champagne Tipis -->
            <div class="flex items-center justify-center gap-3 pt-2">
                <template x-for="(item, idx) in items" :key="'dot-'+idx">
                    <button
                        type="button"
                        x-on:click="select(idx)"
                        :aria-label="'Tampilkan testimoni ' + (idx + 1)"
                        :class="active === idx ? 'w-10 bg-champagne' : 'w-5 bg-gading/25 hover:bg-gading/50'"
                        class="h-0.5 rounded-full transition-all duration-500 cursor-pointer"
                    ></button>
                </template>
            </div>
        </div>
    </section>

    <!-- =================================================================
         7. LOKASI, JAM BUKA & AJAKAN RESERVASI (LATAR PUTIH GADING)
    ================================================================== -->
    <section class="section-space bg-gading">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">
                <div class="lg:col-span-5 card-luxury p-8 sm:p-10 flex flex-col justify-between space-y-8" data-reveal>
                    <div class="space-y-5">
                        <p class="eyebrow">Kunjungi Rumah Makan</p>
                        <h2 class="font-serif text-4xl text-kopi leading-tight">
                            Duduk Tenang, atau Ambil Hangat dari Kuali.
                        </h2>
                        <div class="gold-rule w-14"></div>

                        <div class="space-y-5 pt-2 text-sm text-kopi-muted">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-champagne">Alamat</p>
                                <p class="text-kopi mt-1 leading-relaxed">{{ $siteSettings['address'] }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-champagne">Jam Operasional</p>
                                <p class="text-kopi mt-1">{{ $siteSettings['opening_days'] }}</p>
                                <p class="text-marun font-medium tabular-nums mt-0.5">{{ $settingsService->openingHoursDisplay() }}</p>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-champagne">Kebijakan Pengantaran</p>
                                <p class="text-kopi-muted mt-1 leading-relaxed">
                                    Pengantaran khusus pesanan besar (min. {{ $settingsService->deliveryMinPortions() }} porsi atau {{ $settingsService->formattedDeliveryMinAmount() }}). Untuk acara, kantor, atau syukuran.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-5 border-t border-garis">
                        <a href="{{ route('order.index') }}" class="btn-primary flex-1">Pesan</a>
                        <a href="{{ route('reservation.index') }}" class="btn-outline flex-1">Reservasi Meja</a>
                    </div>
                </div>

                <!-- Peta Lokasi Gaya Terang Bersih -->
                <div class="lg:col-span-7 card-luxury overflow-hidden flex flex-col min-h-[400px]" data-reveal>
                    <iframe
                        title="Peta Lokasi KAPAU 99"
                        src="{{ $siteSettings['maps_embed_url'] }}"
                        class="w-full flex-1 min-h-[340px] saturate-[0.75] sepia-[0.12]"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                    <div class="px-6 py-4 bg-white border-t border-garis flex items-center justify-between text-xs">
                        <span class="text-kopi-muted">Kebayoran Baru, Jakarta Selatan</span>
                        <a href="{{ $siteSettings['maps_link_url'] }}" target="_blank" rel="noopener" class="text-marun font-medium hover:underline uppercase tracking-[0.18em]">
                            Buka di Google Maps &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
