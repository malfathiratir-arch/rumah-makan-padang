<div wire:keydown.escape.window="closeItemModal" class="space-y-6">
    <!-- 1. Kartu Merchant & Mode Pemesanan ala GrabFood -->
    <div class="bg-white rounded-2xl border border-garis shadow-xs p-5 sm:p-7 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-2.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-grab-soft border border-grab-border text-[11px] font-semibold text-grab">
                        <span class="w-1.5 h-1.5 rounded-full bg-grab"></span>
                        Buka · {{ $settingsService->openingHoursDisplay() }}
                    </span>
                    <span class="inline-flex items-center gap-1 text-xs font-medium text-kopi">
                        <svg class="w-3.5 h-3.5 text-amber-500 fill-amber-500" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        4.8 <span class="text-kopi-dim font-normal">(105+ ulasan)</span>
                    </span>
                    <span class="hidden sm:inline text-garis-kuat">&middot;</span>
                    <span class="text-xs text-kopi-muted">Siap &plusmn; 20–30 mnt</span>
                </div>

                <div>
                    <h1 class="font-serif text-3xl sm:text-4xl text-kopi leading-tight">
                        KAPAU 99 &mdash; Masakan Nagari Kapau
                    </h1>
                    <p class="text-xs sm:text-sm text-kopi-muted mt-1">
                        {{ $siteSettings['address'] }}
                    </p>
                </div>
            </div>

            <!-- Switcher Mode Layanan ala Grab -->
            <div class="flex items-center gap-1 p-1 rounded-xl bg-[#F2EFE9] border border-garis shrink-0 self-start lg:self-center w-full sm:w-auto">
                <button
                    type="button"
                    wire:click="selectOrderType('pickup')"
                    class="flex-1 sm:flex-none px-2.5 sm:px-3.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold text-center transition-all cursor-pointer whitespace-nowrap {{ $orderType === 'pickup' ? 'bg-white text-grab shadow-2xs border border-grab-border' : 'text-kopi-muted hover:text-kopi border border-transparent' }}"
                >
                    Ambil Sendiri
                </button>
                <button
                    type="button"
                    wire:click="selectOrderType('dine_in')"
                    class="flex-1 sm:flex-none px-2.5 sm:px-3.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold text-center transition-all cursor-pointer whitespace-nowrap {{ $orderType === 'dine_in' ? 'bg-white text-grab shadow-2xs border border-grab-border' : 'text-kopi-muted hover:text-kopi border border-transparent' }}"
                >
                    <span class="sm:hidden">Di Tempat</span>
                    <span class="hidden sm:inline">Makan di Tempat</span>
                </button>
                <button
                    type="button"
                    wire:click="selectOrderType('delivery')"
                    class="flex-1 sm:flex-none px-2.5 sm:px-3.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold text-center transition-all cursor-pointer whitespace-nowrap {{ $orderType === 'delivery' ? 'bg-white text-grab shadow-2xs border border-grab-border' : 'text-kopi-muted hover:text-kopi border border-transparent' }}"
                >
                    Antar <span class="hidden sm:inline font-normal opacity-75">(20+)</span>
                </button>
            </div>
        </div>

        <!-- Info Banner Promo/Aturan Pengantaran -->
        <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-garis/80 text-xs">
            <div class="flex items-center gap-2 text-kopi-muted">
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-grab-soft text-grab shrink-0">
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </span>
                <span>
                    @if($cartSummary['is_delivery_eligible'])
                        <strong class="text-grab">Pengantaran pesanan besar aktif!</strong> ({{ $cartSummary['total_portions'] }} porsi &middot; {{ $cartSummary['formatted_total'] }}).
                    @else
                        Layanan antar aktif mulai <strong class="text-kopi">{{ $cartSummary['min_portions'] }} porsi</strong> atau <strong class="text-kopi">{{ $cartSummary['formatted_min_amount'] }}</strong> (untuk acara &amp; kantor).
                    @endif
                </span>
            </div>

            @auth
                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-grab">
                    <span class="w-1.5 h-1.5 rounded-full bg-grab"></span>
                    Masuk sebagai {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}
                </span>
            @else
                <a href="{{ route('customer.login', ['redirect' => '/menu']) }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-kopi hover:text-grab transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.56-5.17 3.56-8.65z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.88-3c-1.07.72-2.44 1.15-4.05 1.15-3.12 0-5.76-2.1-6.7-4.93H1.3v3.09A12 12 0 0 0 12 24z"/>
                        <path fill="#FBBC05" d="M5.3 14.31A7.2 7.2 0 0 1 4.92 12c0-.8.14-1.58.38-2.31V6.6H1.3A12 12 0 0 0 0 12c0 1.94.46 3.77 1.3 5.4l4-3.09z"/>
                        <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.3 6.6l4 3.09c.94-2.83 3.58-4.93 6.7-4.93z"/>
                    </svg>
                    <span>Masuk untuk pesan lebih cepat &rarr;</span>
                </a>
            @endauth
        </div>
    </div>

    <!-- 2. Bar Pencarian & Tab Kategori Sticky ala GrabFood -->
    <div class="sticky top-18 sm:top-20 z-20 bg-[#F6F4EF]/96 backdrop-blur-sm py-3 -mx-4 px-4 sm:mx-0 sm:px-0 border-b border-garis/80 space-y-3">
        <div class="flex flex-col md:flex-row md:items-center gap-3">
            <!-- Input Pencarian Pill -->
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-kopi-dim absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
                <input
                    type="search"
                    wire:model.live.debounce.250ms="search"
                    placeholder="Cari rendang, ayam pop, tambusu, sambal..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-full bg-white border border-garis text-sm text-kopi placeholder:text-kopi-dim focus:outline-none focus:border-grab transition-colors"
                    aria-label="Cari hidangan"
                >
            </div>

            <!-- Filter Cepat Pill -->
            <div class="flex items-center gap-2 flex-wrap">
                <button
                    type="button"
                    wire:click="toggleSignature"
                    class="px-3.5 py-2 rounded-full text-xs font-semibold border transition-colors cursor-pointer {{ $onlySignature ? 'bg-grab text-white border-grab' : 'bg-white text-kopi-muted border-garis hover:border-grab/60' }}"
                >
                    Menu Andalan
                </button>
                <button
                    type="button"
                    wire:click="toggleSpicy"
                    class="px-3.5 py-2 rounded-full text-xs font-semibold border transition-colors cursor-pointer {{ $onlySpicy ? 'bg-marun text-white border-marun' : 'bg-white text-kopi-muted border-garis hover:border-marun/50' }}"
                >
                    Pedas
                </button>
                @if($hasActiveFilters)
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="px-3 py-2 rounded-full text-xs font-medium text-kopi-dim hover:text-marun cursor-pointer"
                    >
                        Reset
                    </button>
                @endif
                <span class="text-xs text-kopi-dim tabular-nums ml-auto md:ml-2">
                    {{ $totalFound }} menu
                </span>
            </div>
        </div>

        <!-- Tab Kategori Horizontal dengan Fade Cue Mobile -->
        <div class="relative">
            <div class="overflow-x-auto no-scrollbar pr-10 md:pr-0">
                <nav class="flex items-center gap-2 min-w-max pb-0.5" aria-label="Kategori Menu">
                    <button
                        type="button"
                        wire:click="selectCategory('')"
                        class="px-4 py-2 rounded-full text-xs font-semibold transition-all whitespace-nowrap cursor-pointer {{ $categorySlug === '' ? 'bg-kopi text-gading' : 'bg-white border border-garis text-kopi-muted hover:border-kopi/40 hover:text-kopi' }}"
                    >
                        Semua Menu
                    </button>
                    @foreach($categories as $category)
                        @php $active = $categorySlug === $category->slug; @endphp
                        <button
                            type="button"
                            wire:key="grab-cat-tab-{{ $category->id }}"
                            wire:click="selectCategory('{{ $category->slug }}')"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition-all whitespace-nowrap cursor-pointer {{ $active ? 'bg-grab text-white shadow-2xs' : 'bg-white border border-garis text-kopi-muted hover:border-grab/50 hover:text-kopi' }}"
                        >
                            {{ $category->name }}
                            <span class="ml-1 text-[10px] opacity-75 tabular-nums">{{ $category->available_items_count }}</span>
                        </button>
                    @endforeach
                </nav>
            </div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-10 bg-gradient-to-l from-[#F6F4EF] via-[#F6F4EF]/85 to-transparent md:hidden" aria-hidden="true"></div>
        </div>
    </div>

    <!-- 3. Grid Utama: Kiri Daftar Menu Kartu GrabFood (8 kol) + Kanan Keranjang Live Sticky (4 kol) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
        <!-- Daftar Hidangan -->
        <div class="lg:col-span-8 space-y-9">
            @if($totalFound === 0)
                <div class="bg-white rounded-2xl border border-garis p-12 text-center space-y-3">
                    <p class="font-serif text-3xl text-kopi">Hidangan tidak ditemukan</p>
                    <p class="text-sm text-kopi-muted">Coba kata kunci lain atau tampilkan kembali seluruh daftar menu kami.</p>
                    <div class="pt-2">
                        <button type="button" wire:click="resetFilters" class="btn-grab cursor-pointer">
                            Tampilkan Semua Menu
                        </button>
                    </div>
                </div>
            @else
                @foreach($categories as $category)
                    @php $categoryItems = $groupedItems->get($category->id); @endphp
                    @if($categoryItems && $categoryItems->isNotEmpty())
                        <section wire:key="grab-cat-sec-{{ $category->id }}" class="space-y-4">
                            <div class="flex items-baseline justify-between gap-3">
                                <div>
                                    <h2 class="font-serif text-2xl sm:text-3xl text-kopi leading-tight">
                                        {{ $category->name }}
                                    </h2>
                                    @if($category->description)
                                        <p class="text-xs text-kopi-muted mt-0.5">{{ $category->description }}</p>
                                    @endif
                                </div>
                                <span class="text-xs text-kopi-dim tabular-nums shrink-0">{{ $categoryItems->count() }} pilihan</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                @foreach($categoryItems as $item)
                                    @php
                                        $qtyInCart = $cartQuantities[$item->id] ?? 0;
                                        $itemNote = $cartNotes[$item->id] ?? '';
                                    @endphp
                                    <div
                                        wire:key="grab-dish-{{ $item->id }}"
                                        wire:click="openItemModal({{ $item->id }})"
                                        role="button"
                                        tabindex="0"
                                        class="group bg-white rounded-2xl border p-4 flex items-stretch justify-between gap-3.5 transition-all cursor-pointer {{ $qtyInCart > 0 ? 'border-grab/75 ring-1 ring-grab/20' : 'border-garis hover:border-grab/55 hover:shadow-sm' }}"
                                    >
                                        <!-- Info Hidangan (Kiri) -->
                                        <div class="flex-1 min-w-0 flex flex-col justify-between gap-2.5">
                                            <div class="space-y-1">
                                                <div class="flex items-start justify-between gap-2">
                                                    <h3 class="font-semibold text-[15px] text-kopi leading-snug group-hover:text-grab transition-colors line-clamp-2">
                                                        {{ $item->name }}
                                                    </h3>
                                                </div>

                                                <p class="text-xs text-kopi-muted leading-relaxed line-clamp-2">
                                                    {{ $item->description }}
                                                </p>

                                                @if($item->is_signature || $item->is_spicy)
                                                    <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                                        @if($item->is_signature)
                                                            <span class="px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200/80 text-[10px] font-semibold text-amber-800">
                                                                Favorit
                                                            </span>
                                                        @endif
                                                        @if($item->is_spicy)
                                                            <span class="px-2 py-0.5 rounded-md bg-marun/8 text-[10px] font-medium text-marun">
                                                                {{ $item->spice_label }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif

                                                @if($itemNote !== '')
                                                    <p class="text-[11px] text-grab font-medium truncate pt-0.5">
                                                        Catatan: {{ $itemNote }}
                                                    </p>
                                                @endif
                                            </div>

                                            <div class="flex items-center justify-between gap-2 pt-1">
                                                <p class="text-[15px] font-bold text-kopi tabular-nums">
                                                    {{ $item->formatted_price }}
                                                </p>
                                                <span class="text-[10px] text-kopi-dim group-hover:text-grab transition-colors">
                                                    Detail &amp; catatan
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Foto & Tombol Tambah Cepat ala Grab (Kanan) -->
                                        <div class="relative w-[104px] h-[104px] sm:w-[112px] sm:h-[112px] shrink-0">
                                            <img
                                                src="{{ $item->image_url }}"
                                                alt="{{ $item->name }}"
                                                loading="lazy"
                                                class="w-full h-full object-cover rounded-xl bg-krem border border-garis/60"
                                            >

                                            <!-- Kontrol + / Stepper Mengambang di Pojok Bawah Foto -->
                                            <div class="absolute -bottom-2 -right-1.5" x-on:click.stop>
                                                @if($qtyInCart > 0)
                                                    <div class="inline-flex items-center bg-white border border-grab rounded-full shadow-md overflow-hidden">
                                                        <button
                                                            type="button"
                                                            wire:click="decrementItem({{ $item->id }})"
                                                            class="w-7 h-7 inline-flex items-center justify-center text-grab hover:bg-grab-soft font-bold text-sm cursor-pointer"
                                                            aria-label="Kurangi {{ $item->name }}"
                                                        >&minus;</button>
                                                        <span class="min-w-[22px] text-center text-xs font-bold text-kopi tabular-nums">{{ $qtyInCart }}</span>
                                                        <button
                                                            type="button"
                                                            wire:click="incrementItem({{ $item->id }})"
                                                            class="w-7 h-7 inline-flex items-center justify-center text-grab hover:bg-grab-soft font-bold text-sm cursor-pointer"
                                                            aria-label="Tambah {{ $item->name }}"
                                                        >+</button>
                                                    </div>
                                                @else
                                                    <button
                                                        type="button"
                                                        wire:click="addToCart({{ $item->id }})"
                                                        class="w-8 h-8 rounded-full bg-grab hover:bg-grab-hover text-white shadow-md inline-flex items-center justify-center font-bold text-lg leading-none transition-transform active:scale-95 cursor-pointer"
                                                        aria-label="Tambah {{ $item->name }} ke keranjang"
                                                    >+</button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach
            @endif
        </div>

        <!-- Keranjang Live Sticky Kanan (Desktop ala GrabFood Web) -->
        <aside class="hidden lg:block lg:col-span-4 sticky top-24">
            <div class="bg-white rounded-2xl border border-garis shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-garis flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-serif text-2xl text-kopi leading-none">Keranjang Anda</h2>
                        <p class="text-[11px] text-kopi-dim mt-1">
                            Mode: <span class="font-semibold text-grab">{{ $orderType === 'pickup' ? 'Ambil Sendiri' : ($orderType === 'dine_in' ? 'Makan di Tempat' : 'Antar (Pesanan Besar)') }}</span>
                        </p>
                    </div>
                    @if($cartSummary['total_portions'] > 0)
                        <button type="button" wire:click="clearCart" class="text-[11px] font-medium text-kopi-dim hover:text-marun cursor-pointer">
                            Kosongkan
                        </button>
                    @endif
                </div>

                @if($cartSummary['items']->isEmpty())
                    <div class="px-6 py-14 text-center space-y-3">
                        <div class="w-12 h-12 rounded-full bg-gading border border-garis mx-auto flex items-center justify-center text-kopi-dim">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                                <path d="M3 6h18"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-kopi">Belum ada hidangan dipilih</p>
                        <p class="text-xs text-kopi-muted leading-relaxed">
                            Tekan tombol <span class="font-bold text-grab">+</span> pada hidangan untuk langsung menambahkan, atau klik kartu untuk menulis catatan dapur.
                        </p>
                    </div>
                @else
                    <!-- Progres Pengantaran Pesanan Besar -->
                    <div class="px-5 py-3 bg-[#FAF8F4] border-b border-garis space-y-1.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-kopi-muted">
                                @if($cartSummary['is_delivery_eligible'])
                                    <strong class="text-grab">Antar Pesanan Besar Aktif</strong>
                                @else
                                    Target Antar ({{ $cartSummary['min_portions'] }} porsi)
                                @endif
                            </span>
                            <span class="font-semibold text-kopi tabular-nums">{{ $cartSummary['delivery_progress'] }}%</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-garis/80 overflow-hidden">
                            <div class="h-full rounded-full bg-grab transition-all duration-300" style="width: {{ $cartSummary['delivery_progress'] }}%"></div>
                        </div>
                    </div>

                    <!-- Daftar Item Keranjang -->
                    <div class="max-h-[340px] overflow-y-auto divide-y divide-garis px-5">
                        @foreach($cartSummary['items'] as $cartItem)
                            <div wire:key="side-bag-{{ $cartItem['id'] }}" class="py-3.5 flex items-start gap-3">
                                <img src="{{ $cartItem['image_url'] }}" alt="{{ $cartItem['name'] }}" class="w-11 h-11 rounded-lg object-cover bg-krem border border-garis shrink-0">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-xs font-semibold text-kopi leading-snug truncate">{{ $cartItem['name'] }}</p>
                                        <span class="text-xs font-bold text-kopi tabular-nums shrink-0">{{ $cartItem['formatted_subtotal'] }}</span>
                                    </div>
                                    @if(! empty($cartItem['note']))
                                        <p class="text-[11px] text-grab truncate mt-0.5">{{ $cartItem['note'] }}</p>
                                    @endif
                                    <div class="flex items-center justify-between mt-2">
                                        <button
                                            type="button"
                                            wire:click="openItemModal({{ $cartItem['id'] }})"
                                            class="text-[11px] text-kopi-dim hover:text-grab underline underline-offset-2 cursor-pointer"
                                        >
                                            {{ ! empty($cartItem['note']) ? 'Ubah catatan' : '+ Catatan' }}
                                        </button>
                                        <div class="inline-flex items-center border border-garis-kuat rounded-full bg-white">
                                            <button type="button" wire:click="decrementItem({{ $cartItem['id'] }})" class="w-6 h-6 text-xs font-bold text-grab hover:bg-grab-soft rounded-l-full cursor-pointer">&minus;</button>
                                            <span class="w-6 text-center text-[11px] font-bold text-kopi tabular-nums">{{ $cartItem['quantity'] }}</span>
                                            <button type="button" wire:click="incrementItem({{ $cartItem['id'] }})" class="w-6 h-6 text-xs font-bold text-grab hover:bg-grab-soft rounded-r-full cursor-pointer">+</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer Checkout -->
                    <div class="p-5 border-t border-garis bg-[#FAF8F4] space-y-3.5">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-kopi-muted">Total ({{ $cartSummary['total_portions'] }} porsi)</span>
                            <span class="font-serif text-3xl text-kopi font-semibold tabular-nums">{{ $cartSummary['formatted_total'] }}</span>
                        </div>

                        <a href="{{ auth()->check() ? route('order.index') : route('customer.login', ['redirect' => '/pesan']) }}" class="btn-grab w-full">
                            @auth
                                <span>Lanjut ke Pemesanan</span>
                            @else
                                <span>Masuk &amp; Pesan</span>
                            @endauth
                        </a>

                        @guest
                            <p class="text-[11px] text-center text-kopi-dim">
                                Masuk dengan Google atau email terlebih dahulu sebelum memesan.
                            </p>
                        @endguest
                    </div>
                @endif
            </div>
        </aside>
    </div>

    <!-- 4. Bilah Checkout Mengambang Mobile ala GrabFood -->
    @if($cartSummary['total_portions'] > 0)
        <div class="lg:hidden fixed bottom-4 inset-x-4 z-30">
            <div class="bg-grab text-white rounded-2xl shadow-xl px-4 py-3 flex items-center justify-between gap-3">
                <button
                    type="button"
                    x-on:click="$dispatch('open-cart-drawer')"
                    class="flex items-center gap-3 text-left flex-1 min-w-0 cursor-pointer"
                >
                    <span class="w-7 h-7 rounded-lg bg-white/20 text-xs font-bold inline-flex items-center justify-center tabular-nums shrink-0">
                        {{ $cartSummary['total_portions'] }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold leading-tight">Keranjang · {{ $cartSummary['formatted_total'] }}</p>
                        <p class="text-[10px] text-white/80 truncate">Ketuk untuk lihat rincian</p>
                    </div>
                </button>
                <a
                    href="{{ auth()->check() ? route('order.index') : route('customer.login', ['redirect' => '/pesan']) }}"
                    class="px-4 py-2 rounded-xl bg-white text-grab text-xs font-bold shrink-0 hover:bg-gading transition-colors"
                >
                    @auth Pesan &rarr; @else Masuk &amp; Pesan @endauth
                </a>
            </div>
        </div>
    @endif

    <!-- 5. Modal Detail Hidangan & Catatan Dapur ala GrabFood -->
    @if($modalItem)
        <div
            wire:click="closeItemModal"
            class="fixed inset-0 z-50 bg-gelap/55 backdrop-blur-[1px] flex items-end sm:items-center justify-center p-0 sm:p-4"
            role="dialog"
            aria-modal="true"
            aria-label="Detail {{ $modalItem->name }}"
        >
            <div
                x-on:click.stop
                class="w-full sm:max-w-lg bg-white rounded-t-3xl sm:rounded-2xl overflow-hidden shadow-2xl max-h-[92vh] flex flex-col"
            >
                <div class="relative h-52 sm:h-60 bg-krem shrink-0">
                    <img
                        src="{{ $modalItem->image_url }}"
                        alt="{{ $modalItem->name }}"
                        class="w-full h-full object-cover"
                    >
                    <button
                        type="button"
                        wire:click="closeItemModal"
                        class="absolute top-3.5 right-3.5 w-9 h-9 rounded-full bg-white/95 text-kopi hover:bg-white shadow-md inline-flex items-center justify-center text-lg leading-none cursor-pointer"
                        aria-label="Tutup detail hidangan"
                    >&times;</button>
                </div>

                <div class="p-5 sm:p-6 overflow-y-auto space-y-5 flex-1">
                    <div class="space-y-1.5 border-b border-garis pb-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[11px] uppercase tracking-[0.18em] text-kopi-dim">{{ $modalItem->category?->name }}</p>
                                <h3 class="font-serif text-3xl text-kopi leading-tight mt-0.5">{{ $modalItem->name }}</h3>
                            </div>
                            <p class="text-lg font-bold text-kopi tabular-nums shrink-0 pt-1">{{ $modalItem->formatted_price }}</p>
                        </div>

                        <p class="text-sm text-kopi-muted leading-relaxed pt-1">{{ $modalItem->description }}</p>

                        @if($modalItem->subtitle || $modalItem->is_spicy || $modalItem->is_signature)
                            <div class="flex flex-wrap items-center gap-2 pt-2">
                                @if($modalItem->is_signature)
                                    <span class="px-2.5 py-0.5 rounded-md bg-amber-50 border border-amber-200 text-[11px] font-semibold text-amber-800">Menu Andalan</span>
                                @endif
                                @if($modalItem->is_spicy)
                                    <span class="px-2.5 py-0.5 rounded-md bg-marun/8 text-[11px] font-medium text-marun">{{ $modalItem->spice_label }}</span>
                                @endif
                                @if($modalItem->subtitle)
                                    <span class="text-xs text-kopi-dim">{{ $modalItem->subtitle }}</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <label for="modal_note" class="flex items-center justify-between text-xs font-semibold text-kopi">
                            <span>Catatan untuk Dapur</span>
                            <span class="text-[11px] font-normal text-kopi-dim">Opsional</span>
                        </label>
                        <textarea
                            id="modal_note"
                            rows="2"
                            maxlength="140"
                            wire:model="modalNote"
                            placeholder="Contoh: kuah dipisah, sambal ijo lebih banyak, tanpa bawang goreng..."
                            class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi placeholder:text-kopi-dim focus:outline-none focus:border-grab focus:bg-white transition-colors"
                        ></textarea>
                    </div>
                </div>

                <div class="px-5 sm:px-6 py-4 border-t border-garis bg-[#FAF8F4] flex items-center justify-between gap-4 shrink-0">
                    <div class="inline-flex items-center border border-garis-kuat rounded-xl bg-white">
                        <button
                            type="button"
                            wire:click="decrementModalQty"
                            class="w-10 h-11 text-lg font-bold text-grab hover:bg-grab-soft rounded-l-xl cursor-pointer"
                            aria-label="Kurangi porsi"
                        >&minus;</button>
                        <span class="w-10 text-center text-sm font-bold text-kopi tabular-nums">{{ $modalQuantity }}</span>
                        <button
                            type="button"
                            wire:click="incrementModalQty"
                            class="w-10 h-11 text-lg font-bold text-grab hover:bg-grab-soft rounded-r-xl cursor-pointer"
                            aria-label="Tambah porsi"
                        >+</button>
                    </div>

                    <button
                        type="button"
                        wire:click="saveModalItem"
                        class="flex-1 cursor-pointer {{ $modalQuantity > 0 ? 'btn-grab' : 'inline-flex items-center justify-center rounded-xl bg-marun text-white py-3 px-4 text-sm font-semibold hover:bg-marun-hover' }}"
                    >
                        @if($modalQuantity > 0)
                            <span>Tambah &middot; Rp{{ number_format($modalItem->price * $modalQuantity, 0, ',', '.') }}</span>
                        @else
                            <span>Hapus dari Keranjang</span>
                        @endif
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
