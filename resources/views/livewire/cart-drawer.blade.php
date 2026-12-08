<div
    x-data="{ open: @entangle('open') }"
    x-on:open-cart-drawer.window="open = true"
    x-on:keydown.escape.window="open = false"
    class="relative z-50"
>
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
        class="fixed inset-0 bg-gelap/40"
    ></div>

    <aside
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-350"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-250"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 w-full max-w-md bg-gading border-l border-garis flex flex-col"
        aria-label="Keranjang Pesanan"
    >
        <div class="px-7 py-6 border-b border-garis flex items-center justify-between">
            <div>
                <h2 class="font-serif text-3xl text-kopi leading-none">
                    Keranjang
                    @if($summary['total_portions'] > 0)
                        <span class="text-sm font-sans text-kopi-dim tabular-nums ml-1">({{ $summary['total_portions'] }} porsi)</span>
                    @endif
                </h2>
            </div>
            <button
                type="button"
                x-on:click="open = false"
                class="text-[11px] uppercase tracking-[0.2em] text-kopi-muted hover:text-kopi cursor-pointer"
                aria-label="Tutup keranjang"
            >
                Tutup
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-7 py-5 divide-y divide-garis">
            @forelse($summary['items'] as $item)
                <div wire:key="drawer-item-{{ $item['id'] }}" class="py-5 first:pt-1 space-y-3">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-serif text-xl text-kopi leading-snug">{{ $item['name'] }}</h3>
                            <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $item['formatted_price'] }}</p>
                        </div>
                        <button
                            type="button"
                            wire:click="removeItem({{ $item['id'] }})"
                            class="text-[11px] text-kopi-dim hover:text-marun cursor-pointer"
                        >
                            Hapus
                        </button>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center border border-garis-kuat bg-kertas">
                            <button type="button" wire:click="decrement({{ $item['id'] }})" class="w-8 h-7 text-kopi-muted hover:text-kopi cursor-pointer" aria-label="Kurangi jumlah">−</button>
                            <span class="w-8 text-center text-xs text-kopi tabular-nums">{{ $item['quantity'] }}</span>
                            <button type="button" wire:click="increment({{ $item['id'] }})" class="w-8 h-7 text-kopi-muted hover:text-kopi cursor-pointer" aria-label="Tambah jumlah">+</button>
                        </div>
                        <span class="text-sm text-kopi font-medium tabular-nums">{{ $item['formatted_subtotal'] }}</span>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center space-y-4">
                    <p class="font-serif text-2xl text-kopi">Belum ada pesanan</p>
                    <p class="text-xs text-kopi-muted max-w-xs mx-auto leading-relaxed">
                        Silakan pilih hidangan dari daftar menu kami.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('menu.index') }}" x-on:click="open = false" class="link-editorial">
                            Buka Daftar Menu
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($summary['total_portions'] > 0)
            <div class="px-7 py-6 border-t border-garis bg-kertas space-y-5">
                <p class="text-xs text-kopi-muted leading-relaxed">
                    @if($summary['is_delivery_eligible'])
                        Memenuhi syarat pengantaran pesanan besar. Opsi Antar aktif di halaman pemesanan.
                    @else
                        Pengantaran khusus pesanan besar (min. {{ $summary['min_portions'] }} porsi atau {{ $summary['formatted_min_amount'] }}). Pesanan biasa tersedia Ambil di Tempat atau Makan di Tempat.
                    @endif
                </p>

                <div class="flex items-baseline justify-between pt-1">
                    <span class="text-[11px] uppercase tracking-[0.2em] text-kopi-dim">Subtotal</span>
                    <span class="font-serif text-3xl text-kopi tabular-nums">{{ $summary['formatted_total'] }}</span>
                </div>

                <div class="space-y-2.5">
                    <a href="{{ route('order.index') }}" x-on:click="open = false" class="btn-primary w-full">
                        Lanjut ke Pemesanan
                    </a>
                    <button
                        type="button"
                        wire:click="clearCart"
                        class="w-full text-[11px] uppercase tracking-[0.18em] text-kopi-dim hover:text-marun py-1.5 cursor-pointer"
                    >
                        Kosongkan Keranjang
                    </button>
                </div>
            </div>
        @endif
    </aside>
</div>
