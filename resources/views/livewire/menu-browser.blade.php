<div class="space-y-12">
    <!-- Tab Kategori Teks Bersih Bergaris Emas Champagne (Tanpa Ikon 3D) -->
    <div class="border-b border-garis overflow-x-auto no-scrollbar">
        <nav class="flex items-center gap-8 min-w-max" aria-label="Kategori Menu">
            <button
                type="button"
                wire:click="selectCategory('')"
                class="relative pb-4 text-xs uppercase tracking-[0.22em] transition-colors cursor-pointer {{ $categorySlug === '' ? 'text-kopi font-semibold border-b-2 border-champagne -mb-px' : 'text-kopi-muted hover:text-kopi border-b-2 border-transparent -mb-px' }}"
            >
                Semua Menu
            </button>

            @foreach($categories as $category)
                @php $active = $categorySlug === $category->slug; @endphp
                <button
                    type="button"
                    wire:key="cat-tab-{{ $category->id }}"
                    wire:click="selectCategory('{{ $category->slug }}')"
                    class="relative pb-4 text-xs uppercase tracking-[0.22em] transition-colors cursor-pointer {{ $active ? 'text-kopi font-semibold border-b-2 border-champagne -mb-px' : 'text-kopi-muted hover:text-kopi border-b-2 border-transparent -mb-px' }}"
                >
                    {{ $category->name }}
                    <span class="ml-1 text-[11px] tabular-nums {{ $active ? 'text-champagne' : 'text-kopi-dim' }}">({{ $category->available_items_count }})</span>
                </button>
            @endforeach
        </nav>
    </div>

    <!-- Bar Pencarian & Filter Halus -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="relative flex-1 max-w-md flex items-center">
            <svg class="w-4 h-4 text-champagne absolute left-3.5 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-3.5-3.5"/>
            </svg>
            <input
                type="search"
                wire:model.live.debounce.250ms="search"
                placeholder="Cari rendang, gulai tambusu, teh talua..."
                class="input-editorial input-search"
                aria-label="Cari hidangan"
            >
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button
                type="button"
                wire:click="toggleSignature"
                class="px-4 py-2 rounded-lg border text-xs uppercase tracking-[0.18em] transition-colors cursor-pointer {{ $onlySignature ? 'border-marun bg-marun text-gading' : 'border-garis bg-white text-kopi-muted hover:border-champagne hover:text-kopi' }}"
            >
                Andalan
            </button>
            <button
                type="button"
                wire:click="toggleSpicy"
                class="px-4 py-2 rounded-lg border text-xs uppercase tracking-[0.18em] transition-colors cursor-pointer {{ $onlySpicy ? 'border-marun bg-marun text-gading' : 'border-garis bg-white text-kopi-muted hover:border-champagne hover:text-kopi' }}"
            >
                Pedas
            </button>

            @if($hasActiveFilters)
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="px-3 py-2 text-xs text-kopi-dim hover:text-marun transition-colors cursor-pointer"
                >
                    Atur Ulang
                </button>
            @endif

            <span class="text-xs text-kopi-dim tabular-nums pl-2">
                {{ $totalFound }} hidangan
            </span>
        </div>
    </div>

    <!-- Daftar Hidangan Dikelompokkan per Kategori -->
    @if($totalFound === 0)
        <div class="py-20 text-center card-luxury space-y-4">
            <p class="font-serif text-3xl text-kopi">Hidangan tidak ditemukan</p>
            <p class="text-sm text-kopi-muted max-w-md mx-auto">
                Tidak ada menu yang cocok dengan kata kunci atau filter aktif saat ini.
            </p>
            <div class="pt-2">
                <button type="button" wire:click="resetFilters" class="btn-outline text-xs cursor-pointer">
                    Tampilkan Semua Menu
                </button>
            </div>
        </div>
    @else
        <div class="space-y-20">
            @foreach($categories as $index => $category)
                @if($groupedItems->has($category->id))
                    @php $categoryItems = $groupedItems->get($category->id); @endphp
                    <section wire:key="cat-section-{{ $category->id }}" class="space-y-8">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-champagne/30 pb-4">
                            <div class="space-y-1">
                                <p class="eyebrow">0{{ $index + 1 }} · Kategori</p>
                                <h2 class="font-serif text-3xl sm:text-4xl text-kopi">{{ $category->name }}</h2>
                                @if($category->description)
                                    <p class="text-sm text-kopi-muted pt-0.5 max-w-2xl">{{ $category->description }}</p>
                                @endif
                            </div>
                            <span class="text-xs uppercase tracking-[0.2em] text-kopi-dim tabular-nums">
                                {{ $categoryItems->count() }} Pilihan
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                            @foreach($categoryItems as $item)
                                @php $qty = $cartQuantities[$item->id] ?? 0; @endphp
                                <article
                                    wire:key="menu-item-{{ $item->id }}"
                                    class="group card-luxury overflow-hidden flex flex-col transition-editorial hover:-translate-y-0.5 hover:shadow-[0_18px_42px_-20px_rgba(43,33,24,0.2)]"
                                >
                                    <div class="relative aspect-[4/3] bg-krem overflow-hidden">
                                        <img
                                            src="{{ $item->image_url }}"
                                            alt="{{ $item->name }}"
                                            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                                            loading="lazy"
                                        >
                                        @if($item->is_signature || $item->is_spicy)
                                            <div class="absolute top-3.5 left-3.5 flex flex-wrap items-center gap-1.5">
                                                @if($item->is_signature)
                                                    <span class="px-2.5 py-0.5 rounded bg-marun text-[10px] font-medium uppercase tracking-[0.2em] text-gading">
                                                        Andalan
                                                    </span>
                                                @endif
                                                @if($item->is_spicy)
                                                    <span class="px-2.5 py-0.5 rounded bg-white/92 backdrop-blur-xs border border-champagne/45 text-[10px] font-medium uppercase tracking-[0.18em] text-marun">
                                                        {{ $item->spice_label }}
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex-1 p-6 flex flex-col justify-between gap-5">
                                        <div>
                                            <h3 class="font-serif text-2xl text-kopi leading-snug group-hover:text-marun transition-colors">
                                                {{ $item->name }}
                                            </h3>
                                            @if($item->subtitle)
                                                <p class="text-[11px] uppercase tracking-[0.16em] text-champagne-dark mt-1">
                                                    {{ $item->subtitle }}
                                                </p>
                                            @endif
                                            <p class="text-sm text-kopi-muted leading-relaxed mt-2.5">
                                                {{ $item->description }}
                                            </p>
                                        </div>

                                        <div class="pt-4 border-t border-garis flex items-center justify-between gap-4">
                                            <span class="font-serif text-2xl font-medium text-kopi tabular-nums">
                                                {{ $item->formatted_price }}
                                            </span>

                                            @if($qty > 0)
                                                <div class="inline-flex items-center border border-champagne rounded-lg bg-gading">
                                                    <button
                                                        type="button"
                                                        wire:click="decrementItem({{ $item->id }})"
                                                        class="w-9 h-9 text-kopi hover:text-marun transition-colors cursor-pointer"
                                                        aria-label="Kurangi {{ $item->name }}"
                                                    >−</button>
                                                    <span class="w-8 text-center text-xs font-semibold text-marun tabular-nums">{{ $qty }}</span>
                                                    <button
                                                        type="button"
                                                        wire:click="incrementItem({{ $item->id }})"
                                                        class="w-9 h-9 text-kopi hover:text-marun transition-colors cursor-pointer"
                                                        aria-label="Tambah {{ $item->name }}"
                                                    >+</button>
                                                </div>
                                            @else
                                                <button
                                                    type="button"
                                                    wire:click="addToCart({{ $item->id }})"
                                                    class="px-4 py-2 rounded-lg border border-champagne/60 hover:border-marun hover:bg-marun hover:text-gading text-xs font-medium uppercase tracking-[0.16em] text-kopi transition-colors cursor-pointer"
                                                >
                                                    + Tambah
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endforeach
        </div>
    @endif

    <!-- Bilah Ringkas Keranjang Melayang -->
    @if($cartSummary['total_portions'] > 0)
        <div class="sticky bottom-5 z-30">
            <div class="bg-white/95 backdrop-blur-md border border-champagne/55 rounded-xl px-5 sm:px-7 py-4 shadow-[0_18px_42px_-16px_rgba(43,33,24,0.24)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-5">
                    <div>
                        <p class="eyebrow tabular-nums">
                            {{ $cartSummary['total_portions'] }} Porsi Dipilih
                        </p>
                        <p class="font-serif text-2xl font-semibold text-kopi tabular-nums">
                            {{ $cartSummary['formatted_total'] }}
                        </p>
                    </div>
                    <div class="hidden md:block pl-5 border-l border-garis text-xs text-kopi-muted max-w-sm">
                        @if($cartSummary['is_delivery_eligible'])
                            <span class="text-marun font-medium">Memenuhi syarat antar pesanan besar.</span>
                        @else
                            Ambil / Makan di Tempat. Antar aktif mulai {{ $cartSummary['min_portions'] }} porsi atau {{ $cartSummary['formatted_min_amount'] }}.
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        x-on:click="$dispatch('open-cart-drawer')"
                        class="btn-outline py-2.5 px-4 text-xs cursor-pointer"
                    >
                        Lihat Keranjang
                    </button>
                    <a href="{{ route('order.index') }}" class="btn-primary py-2.5 px-5 text-xs">
                        Lanjut Pesan &rarr;
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
