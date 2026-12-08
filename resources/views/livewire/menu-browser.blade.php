@php
    // Satu foto studio terbaik per bab kategori agar buku menu seragam & editorial
    $chapterPhotos = [
        'lauk-daging' => ['src' => 'images/menu/rendang.webp', 'caption' => 'Rendang Daging Kapau dimasak delapan jam'],
        'ayam' => ['src' => 'images/menu/ayam-gulai.webp', 'caption' => 'Ayam kampung dalam santan kunyit & daun kunyit'],
        'ikan-seafood' => ['src' => 'images/menu/gulai-kepala-ikan.webp', 'caption' => 'Gulai kepala kakap merah dengan daun ruku-ruku'],
        'sayur' => ['src' => 'images/menu/daun-singkong.webp', 'caption' => 'Daun singkong rebus, gulai nangka, dan beras Solok'],
        'sambal' => ['src' => 'images/menu/sambal-ijo.webp', 'caption' => 'Sambal lado mudo giling batu kasar'],
        'minuman' => ['src' => 'images/menu/teh-talua.webp', 'caption' => 'Teh Talua kocok tangan dengan jeruk nipis'],
    ];
@endphp

<div class="space-y-12">
    <!-- Bar Filter Minimalis: Tab Teks + Garis Pencarian -->
    <div class="space-y-6">
        <div class="relative border-b border-garis">
            <div class="overflow-x-auto no-scrollbar pr-10 md:pr-0">
                <nav class="flex items-center gap-7 sm:gap-8 min-w-max" aria-label="Kategori Menu">
                    <button
                        type="button"
                        wire:click="selectCategory('')"
                        class="pb-3.5 text-[11px] uppercase tracking-[0.22em] transition-colors cursor-pointer -mb-px border-b whitespace-nowrap {{ $categorySlug === '' ? 'text-kopi font-semibold border-kopi' : 'text-kopi-dim hover:text-kopi border-transparent' }}"
                    >
                        Semua
                    </button>
                    @foreach($categories as $category)
                        @php $active = $categorySlug === $category->slug; @endphp
                        <button
                            type="button"
                            wire:key="cat-tab-{{ $category->id }}"
                            wire:click="selectCategory('{{ $category->slug }}')"
                            class="pb-3.5 text-[11px] uppercase tracking-[0.22em] transition-colors cursor-pointer -mb-px border-b whitespace-nowrap {{ $active ? 'text-kopi font-semibold border-kopi' : 'text-kopi-dim hover:text-kopi border-transparent' }}"
                        >
                            {{ $category->name }}
                        </button>
                    @endforeach
                </nav>
            </div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-gading via-gading/85 to-transparent md:hidden" aria-hidden="true"></div>
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="relative flex-1 max-w-sm flex items-center">
                <svg class="w-3.5 h-3.5 text-kopi-dim absolute left-0 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
                <input
                    type="search"
                    wire:model.live.debounce.250ms="search"
                    placeholder="Cari rendang, tambusu, sambal..."
                    class="input-underline"
                    aria-label="Cari hidangan"
                >
            </div>

            <div class="flex flex-wrap items-center gap-5 text-[11px] uppercase tracking-[0.18em]">
                <button
                    type="button"
                    wire:click="toggleSignature"
                    class="pb-0.5 border-b transition-colors cursor-pointer {{ $onlySignature ? 'text-marun border-marun font-medium' : 'text-kopi-dim border-transparent hover:text-kopi' }}"
                >
                    Andalan
                </button>
                <button
                    type="button"
                    wire:click="toggleSpicy"
                    class="pb-0.5 border-b transition-colors cursor-pointer {{ $onlySpicy ? 'text-marun border-marun font-medium' : 'text-kopi-dim border-transparent hover:text-kopi' }}"
                >
                    Pedas
                </button>

                @if($hasActiveFilters)
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="text-kopi-dim hover:text-marun transition-colors cursor-pointer"
                    >
                        Reset
                    </button>
                @endif

                <span class="text-kopi-dim tabular-nums pl-2 border-l border-garis">
                    {{ $totalFound }} sajian
                </span>
            </div>
        </div>
    </div>

    <!-- Buku Menu Cetak per Bab Kategori -->
    @if($totalFound === 0)
        <div class="py-20 text-center border-y border-garis space-y-4">
            <p class="font-serif text-3xl text-kopi">Hidangan tidak ditemukan.</p>
            <p class="text-sm text-kopi-muted">Coba kata kunci lain atau tampilkan kembali seluruh daftar menu.</p>
            <div class="pt-2">
                <button type="button" wire:click="resetFilters" class="link-editorial cursor-pointer">
                    Tampilkan Semua Menu
                </button>
            </div>
        </div>
    @else
        <div class="divide-y divide-garis">
            @foreach($categories as $index => $category)
                @if($groupedItems->has($category->id))
                    @php
                        $categoryItems = $groupedItems->get($category->id);
                        $chapter = $chapterPhotos[$category->slug] ?? ['src' => 'images/hero.webp', 'caption' => $category->name];
                    @endphp
                    <section wire:key="cat-section-{{ $category->id }}" class="py-14 first:pt-4 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                        <!-- Kolom Kiri: Judul Bab + Foto Editorial Seragam (4 Kolom) -->
                        <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-28">
                            <div class="space-y-2">
                                <span class="text-[11px] uppercase tracking-[0.24em] text-champagne-dark tabular-nums">0{{ $index + 1 }}</span>
                                <h2 class="font-serif text-4xl text-kopi leading-none">{{ $category->name }}</h2>
                                @if($category->description)
                                    <p class="text-xs text-kopi-muted leading-relaxed pt-1">{{ $category->description }}</p>
                                @endif
                            </div>

                            <figure class="space-y-2">
                                <div class="overflow-hidden bg-krem border border-garis">
                                    <img
                                        src="{{ asset($chapter['src']) }}"
                                        alt="{{ $category->name }} — KAPAU 99"
                                        class="w-full aspect-[4/3] object-cover"
                                        loading="lazy"
                                    >
                                </div>
                                <figcaption class="text-[11px] text-kopi-dim">{{ $chapter['caption'] }}</figcaption>
                            </figure>
                        </div>

                        <!-- Kolom Kanan: Daftar Menu Cetak Bersih (8 Kolom) -->
                        <div class="lg:col-span-8 divide-y divide-garis border-t border-garis lg:border-t-0">
                            @foreach($categoryItems as $item)
                                @php $qty = $cartQuantities[$item->id] ?? 0; @endphp
                                <article
                                    wire:key="menu-item-{{ $item->id }}"
                                    class="py-6 first:pt-2 flex flex-col sm:flex-row sm:items-start justify-between gap-4 sm:gap-8 group"
                                >
                                    <div class="flex items-start gap-4 flex-1 min-w-0">
                                        @if($item->image_path && str_starts_with($item->image_path, 'menu/'))
                                            <img
                                                src="{{ $item->image_url }}"
                                                alt="{{ $item->name }}"
                                                class="w-20 h-16 object-cover border border-garis shrink-0 mt-1"
                                                loading="lazy"
                                            >
                                        @endif

                                        <div class="space-y-1.5 min-w-0">
                                            <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-0.5">
                                                <h3 class="font-serif text-2xl text-kopi leading-snug group-hover:text-marun transition-colors">
                                                    {{ $item->name }}
                                                </h3>
                                                @if($item->is_signature)
                                                    <span class="text-[10px] uppercase tracking-[0.2em] text-champagne-dark">Andalan</span>
                                                @endif
                                                @if($item->is_spicy)
                                                    <span class="font-serif italic text-sm text-marun">· {{ strtolower($item->spice_label) }}</span>
                                                @endif
                                            </div>
                                            <p class="text-[13.5px] text-kopi-muted leading-relaxed max-w-xl">
                                                {{ $item->description }}
                                            </p>
                                            @if($item->subtitle)
                                                <p class="text-[11px] text-kopi-dim pt-0.5">{{ $item->subtitle }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0 pt-0.5">
                                        <span class="font-serif text-xl text-kopi tabular-nums">
                                            {{ $item->formatted_price }}
                                        </span>

                                        @if($qty > 0)
                                            <div class="inline-flex items-center border border-kopi bg-kertas">
                                                <button
                                                    type="button"
                                                    wire:click="decrementItem({{ $item->id }})"
                                                    class="w-8 h-8 text-kopi hover:text-marun cursor-pointer"
                                                    aria-label="Kurangi {{ $item->name }}"
                                                >−</button>
                                                <span class="w-8 text-center text-xs font-medium text-kopi tabular-nums">{{ $qty }}</span>
                                                <button
                                                    type="button"
                                                    wire:click="incrementItem({{ $item->id }})"
                                                    class="w-8 h-8 text-kopi hover:text-marun cursor-pointer"
                                                    aria-label="Tambah {{ $item->name }}"
                                                >+</button>
                                            </div>
                                        @else
                                            <button
                                                type="button"
                                                wire:click="addToCart({{ $item->id }})"
                                                class="px-3.5 py-1.5 border border-garis-kuat hover:border-kopi hover:bg-kopi hover:text-gading text-[11px] uppercase tracking-[0.18em] text-kopi transition-colors cursor-pointer"
                                            >
                                                + Tambah
                                            </button>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    @endif

    <!-- Bilah Ringkas Keranjang Melayang Bergaya Editorial Gelap -->
    @if($cartSummary['total_portions'] > 0)
        <div class="sticky bottom-5 z-30">
            <div class="bg-gelap text-gading px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border border-gading/15">
                <div class="flex items-center gap-6">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.24em] text-gading/55 tabular-nums">
                            {{ $cartSummary['total_portions'] }} Porsi Dipilih
                        </p>
                        <p class="font-serif text-2xl text-gading tabular-nums leading-tight mt-0.5">
                            {{ $cartSummary['formatted_total'] }}
                        </p>
                    </div>
                    <p class="hidden md:block pl-6 border-l border-gading/15 text-xs text-gading/65 max-w-sm">
                        @if($cartSummary['is_delivery_eligible'])
                            Memenuhi syarat pengantaran pesanan besar.
                        @else
                            Ambil / Makan di Tempat. Antar aktif mulai {{ $cartSummary['min_portions'] }} porsi atau {{ $cartSummary['formatted_min_amount'] }}.
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <button
                        type="button"
                        x-on:click="$dispatch('open-cart-drawer')"
                        class="text-[11px] uppercase tracking-[0.2em] text-gading/75 hover:text-gading cursor-pointer"
                    >
                        Tinjau
                    </button>
                    <a href="{{ route('order.index') }}" class="btn-primary py-2.5 px-6">
                        Lanjut Pesan &rarr;
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
