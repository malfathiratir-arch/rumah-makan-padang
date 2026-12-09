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
        class="fixed inset-0 bg-gelap/45"
    ></div>

    <aside
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 w-full max-w-md bg-white border-l border-garis flex flex-col shadow-2xl"
        aria-label="Keranjang Pesanan"
    >
        <div class="px-6 py-5 border-b border-garis flex items-center justify-between">
            <div>
                <h2 class="font-serif text-3xl text-kopi leading-none">
                    Keranjang
                    @if($summary['total_portions'] > 0)
                        <span class="text-xs font-sans font-semibold text-grab tabular-nums ml-1.5">({{ $summary['total_portions'] }} porsi)</span>
                    @endif
                </h2>
            </div>
            <button
                type="button"
                x-on:click="open = false"
                class="w-8 h-8 rounded-full border border-garis text-kopi-muted hover:text-kopi inline-flex items-center justify-center text-lg leading-none cursor-pointer"
                aria-label="Tutup keranjang"
            >&times;</button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-4 divide-y divide-garis">
            @forelse($summary['items'] as $item)
                <div wire:key="drawer-item-{{ $item['id'] }}" class="py-4 flex items-start gap-3.5">
                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-14 h-14 rounded-xl object-cover bg-krem border border-garis shrink-0">
                    <div class="flex-1 min-w-0 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <h3 class="font-semibold text-sm text-kopi leading-snug truncate">{{ $item['name'] }}</h3>
                                <p class="text-[11px] text-kopi-dim tabular-nums">{{ $item['formatted_price'] }}</p>
                                @if(! empty($item['note']))
                                    <p class="text-[11px] text-grab font-medium truncate mt-0.5">{{ $item['note'] }}</p>
                                @endif
                            </div>
                            <button
                                type="button"
                                wire:click="removeItem({{ $item['id'] }})"
                                class="text-[11px] text-kopi-dim hover:text-marun shrink-0 cursor-pointer"
                            >
                                Hapus
                            </button>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="inline-flex items-center border border-grab/70 rounded-full bg-white">
                                <button type="button" wire:click="decrement({{ $item['id'] }})" class="w-7 h-7 text-grab font-bold hover:bg-grab-soft rounded-l-full cursor-pointer" aria-label="Kurangi jumlah">&minus;</button>
                                <span class="w-7 text-center text-xs font-bold text-kopi tabular-nums">{{ $item['quantity'] }}</span>
                                <button type="button" wire:click="increment({{ $item['id'] }})" class="w-7 h-7 text-grab font-bold hover:bg-grab-soft rounded-r-full cursor-pointer" aria-label="Tambah jumlah">+</button>
                            </div>
                            <span class="text-sm text-kopi font-bold tabular-nums">{{ $item['formatted_subtotal'] }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center space-y-4">
                    <p class="font-serif text-2xl text-kopi">Belum ada pesanan</p>
                    <p class="text-xs text-kopi-muted max-w-xs mx-auto leading-relaxed">
                        Pilih lauk, gulai kapau, sambal, dan minuman dari daftar menu kami.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('menu.index') }}" x-on:click="open = false" class="btn-grab">
                            Buka Daftar Menu
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($summary['total_portions'] > 0)
            <div class="px-6 py-5 border-t border-garis bg-[#FAF8F4] space-y-4">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-kopi-muted">
                            @if($summary['is_delivery_eligible'])
                                <strong class="text-grab">Antar pesanan besar aktif</strong>
                            @else
                                Antar mulai {{ $summary['min_portions'] }} porsi / {{ $summary['formatted_min_amount'] }}
                            @endif
                        </span>
                        <span class="font-semibold text-kopi tabular-nums">{{ $summary['delivery_progress'] }}%</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-garis overflow-hidden">
                        <div class="h-full rounded-full bg-grab transition-all" style="width: {{ $summary['delivery_progress'] }}%"></div>
                    </div>
                </div>

                <div class="flex items-baseline justify-between">
                    <span class="text-xs font-semibold text-kopi-muted">Subtotal</span>
                    <span class="font-serif text-3xl font-semibold text-kopi tabular-nums">{{ $summary['formatted_total'] }}</span>
                </div>

                <div class="space-y-2">
                    <a href="{{ auth()->check() ? route('order.index') : route('customer.login', ['redirect' => '/pesan']) }}" x-on:click="open = false" class="btn-grab w-full">
                        @auth
                            Lanjut ke Pemesanan
                        @else
                            Masuk &amp; Pesan
                        @endauth
                    </a>
                    <button
                        type="button"
                        wire:click="clearCart"
                        class="w-full text-xs text-kopi-dim hover:text-marun py-1.5 cursor-pointer"
                    >
                        Kosongkan Keranjang
                    </button>
                </div>
            </div>
        @endif
    </aside>
</div>
