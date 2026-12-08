<div
    x-data="{ open: @entangle('open') }"
    x-on:open-cart-drawer.window="open = true"
    x-on:keydown.escape.window="open = false"
    class="relative z-50"
>
    <!-- Backdrop -->
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-on:click="open = false"
        class="fixed inset-0 bg-[#1A1410]/45 backdrop-blur-xs"
    ></div>

    <!-- Panel Slide-Over Terang -->
    <aside
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-400"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 w-full max-w-md bg-gading border-l border-champagne/35 shadow-2xl flex flex-col"
        aria-label="Keranjang Pesanan"
    >
        <div class="px-6 py-5 border-b border-garis bg-white flex items-center justify-between">
            <div>
                <p class="eyebrow">Keranjang Anda</p>
                <h2 class="font-serif text-2xl text-kopi mt-0.5">
                    Ringkasan Pesanan
                    @if($summary['total_portions'] > 0)
                        <span class="text-sm text-kopi-muted font-sans tabular-nums">({{ $summary['total_portions'] }} porsi)</span>
                    @endif
                </h2>
            </div>
            <button
                type="button"
                x-on:click="open = false"
                class="w-9 h-9 rounded-lg inline-flex items-center justify-center border border-garis text-kopi-muted hover:text-kopi hover:border-champagne transition-colors cursor-pointer"
                aria-label="Tutup keranjang"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <line x1="6" y1="6" x2="18" y2="18"/>
                    <line x1="18" y1="6" x2="6" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
            @forelse($summary['items'] as $item)
                <div wire:key="drawer-item-{{ $item['id'] }}" class="flex gap-4 p-3.5 bg-white border border-garis rounded-xl">
                    <img
                        src="{{ $item['image_url'] }}"
                        alt="{{ $item['name'] }}"
                        class="w-18 h-18 object-cover rounded-lg bg-krem shrink-0"
                        loading="lazy"
                    >
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-serif text-lg font-medium leading-snug text-kopi truncate">{{ $item['name'] }}</h3>
                            <button
                                type="button"
                                wire:click="removeItem({{ $item['id'] }})"
                                class="text-xs text-kopi-dim hover:text-marun transition-colors cursor-pointer"
                            >
                                Hapus
                            </button>
                        </div>
                        <p class="text-xs text-kopi-muted tabular-nums mt-0.5">{{ $item['formatted_price'] }} / porsi</p>
                        <div class="mt-3 flex items-center justify-between">
                            <div class="inline-flex items-center border border-garis rounded-md bg-gading">
                                <button
                                    type="button"
                                    wire:click="decrement({{ $item['id'] }})"
                                    class="w-8 h-7 text-kopi-muted hover:text-kopi transition-colors cursor-pointer"
                                    aria-label="Kurangi jumlah"
                                >−</button>
                                <span class="w-8 text-center text-xs font-medium text-kopi tabular-nums">{{ $item['quantity'] }}</span>
                                <button
                                    type="button"
                                    wire:click="increment({{ $item['id'] }})"
                                    class="w-8 h-7 text-kopi-muted hover:text-kopi transition-colors cursor-pointer"
                                    aria-label="Tambah jumlah"
                                >+</button>
                            </div>
                            <span class="text-sm font-semibold text-kopi tabular-nums">{{ $item['formatted_subtotal'] }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-16 text-center space-y-4">
                    <p class="font-serif text-2xl text-kopi">Keranjang masih kosong</p>
                    <p class="text-sm text-kopi-muted max-w-xs mx-auto leading-relaxed">
                        Pilih rendang, gulai tunjang, dendeng batokok, atau lauk khas Kapau lainnya dari daftar menu.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('menu.index') }}" x-on:click="open = false" class="btn-outline text-xs">
                            Jelajahi Menu
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($summary['total_portions'] > 0)
            <div class="px-6 py-5 border-t border-garis bg-white space-y-4">
                <div class="rounded-lg border border-champagne/30 bg-gading p-3.5 text-xs leading-relaxed">
                    @if($summary['is_delivery_eligible'])
                        <p class="text-marun font-semibold">Memenuhi syarat pengantaran pesanan besar.</p>
                        <p class="text-kopi-muted mt-1">Opsi Antar aktif saat checkout bersama Ambil di Tempat & Makan di Tempat.</p>
                    @else
                        <p class="text-kopi-muted">
                            Pengantaran khusus pesanan besar (min. <span class="text-kopi font-medium tabular-nums">{{ $summary['min_portions'] }} porsi</span> atau <span class="text-kopi font-medium tabular-nums">{{ $summary['formatted_min_amount'] }}</span>). Untuk pesanan biasa, tersedia <span class="text-kopi font-medium">Ambil di Tempat</span> atau <span class="text-kopi font-medium">Makan di Tempat</span>.
                        </p>
                    @endif
                </div>

                <div class="flex items-baseline justify-between">
                    <span class="text-xs uppercase tracking-[0.2em] text-kopi-muted">Total Sementara</span>
                    <span class="font-serif text-2xl font-semibold text-kopi tabular-nums">{{ $summary['formatted_total'] }}</span>
                </div>

                <div class="grid grid-cols-1 gap-2.5">
                    <a href="{{ route('order.index') }}" x-on:click="open = false" class="btn-primary w-full">
                        Lanjut ke Pemesanan
                    </a>
                    <button
                        type="button"
                        wire:click="clearCart"
                        class="text-xs text-kopi-dim hover:text-marun py-1 transition-colors cursor-pointer"
                    >
                        Kosongkan keranjang
                    </button>
                </div>
            </div>
        @endif
    </aside>
</div>
