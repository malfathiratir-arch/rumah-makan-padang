@php
    $isHome = request()->routeIs('home');
    $navLinks = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Daftar Menu', 'route' => 'menu.index', 'active' => request()->routeIs('menu.*')],
        ['label' => 'Pesan', 'route' => 'order.index', 'active' => request()->routeIs('order.*')],
        ['label' => 'Reservasi Meja', 'route' => 'reservation.index', 'active' => request()->routeIs('reservation.*')],
    ];
@endphp

<header
    x-data="{ mobileOpen: false, scrolled: {{ $isHome ? 'false' : 'true' }}, isHome: {{ $isHome ? 'true' : 'false' }} }"
    x-init="if (isHome) { scrolled = window.scrollY > 36; window.addEventListener('scroll', () => { scrolled = window.scrollY > 36 }, { passive: true }) }"
    :class="scrolled || mobileOpen
        ? 'bg-gading/95 backdrop-blur-md border-champagne/25 shadow-[0_6px_24px_-16px_rgba(43,33,24,0.18)]'
        : 'bg-gradient-to-b from-[#1A130D]/65 via-[#1A130D]/28 to-transparent border-transparent'"
    class="fixed top-0 inset-x-0 z-40 border-b transition-all duration-500"
>
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        <div class="h-20 flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="focus:outline-none">
                <span x-show="!scrolled && !mobileOpen" @if(!$isHome) x-cloak @endif>
                    <x-brand-mark light />
                </span>
                <span x-show="scrolled || mobileOpen" @if($isHome) x-cloak @endif>
                    <x-brand-mark />
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-9" aria-label="Navigasi utama">
                @foreach($navLinks as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        :class="scrolled
                            ? '{{ $link['active'] ? 'text-marun font-semibold' : 'text-kopi-muted hover:text-kopi' }}'
                            : '{{ $link['active'] ? 'text-gading font-semibold' : 'text-gading/80 hover:text-gading' }}'"
                        class="relative py-1 text-xs uppercase tracking-[0.2em] transition-colors duration-300"
                    >
                        {{ $link['label'] }}
                        @if($link['active'])
                            <span class="absolute left-0 right-0 -bottom-1 h-px bg-champagne"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Tombol Buka Keranjang (Livewire) -->
                <button
                    type="button"
                    x-data="{ count: {{ app(\App\Services\CartService::class)->summary()['total_portions'] }} }"
                    x-on:cart-updated.window="count = $event.detail.totalPortions ?? $event.detail[0]?.totalPortions ?? count"
                    x-on:click="$dispatch('open-cart-drawer')"
                    :class="scrolled || mobileOpen
                        ? 'border-champagne/45 bg-white text-kopi hover:border-champagne'
                        : 'border-gading/40 bg-gading/10 text-gading hover:bg-gading/20 backdrop-blur-xs'"
                    class="relative inline-flex items-center gap-2.5 border rounded-lg px-3.5 py-2 text-xs uppercase tracking-[0.16em] transition-all duration-300 cursor-pointer"
                    aria-label="Buka keranjang pesanan"
                >
                    <svg class="w-4 h-4 text-champagne" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M6 8h12l-1 11H7L6 8Z"/>
                        <path d="M9 8V6a3 3 0 0 1 6 0v2"/>
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    <span
                        x-text="count"
                        :class="count > 0 ? 'bg-marun text-gading' : 'bg-krem text-kopi-muted'"
                        class="min-w-5 h-5 px-1.5 rounded inline-flex items-center justify-center text-[11px] font-medium tabular-nums transition-colors duration-300"
                    ></span>
                </button>

                <a href="{{ route('reservation.index') }}" class="hidden lg:inline-flex btn-primary py-2.5 px-5 text-xs">
                    Reservasi Meja
                </a>

                <button
                    type="button"
                    x-on:click="mobileOpen = !mobileOpen"
                    :class="scrolled || mobileOpen ? 'border-champagne/45 text-kopi' : 'border-gading/45 text-gading'"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 border rounded-lg transition-colors cursor-pointer"
                    :aria-expanded="mobileOpen"
                    aria-label="Buka menu navigasi"
                >
                    <svg x-show="!mobileOpen" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <line x1="4" y1="8" x2="20" y2="8"/>
                        <line x1="4" y1="16" x2="20" y2="16"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <line x1="6" y1="6" x2="18" y2="18"/>
                        <line x1="18" y1="6" x2="6" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Navigasi Mobile -->
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="md:hidden bg-gading border-t border-champagne/25 px-6 py-6 space-y-4 shadow-xl"
    >
        @foreach($navLinks as $link)
            <a
                href="{{ route($link['route']) }}"
                x-on:click="mobileOpen = false"
                class="block py-2.5 border-b border-garis text-sm uppercase tracking-[0.2em] {{ $link['active'] ? 'text-marun font-semibold' : 'text-kopi-muted' }}"
            >
                {{ $link['label'] }}
            </a>
        @endforeach
        <div class="pt-3 grid grid-cols-2 gap-3">
            <a href="{{ route('menu.index') }}" class="btn-outline py-3 px-4 text-xs">Lihat Menu</a>
            <a href="{{ route('reservation.index') }}" class="btn-primary py-3 px-4 text-xs">Reservasi</a>
        </div>
    </div>
</header>
