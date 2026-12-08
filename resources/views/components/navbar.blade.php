<header
    x-data="{ mobileOpen: false, scrolled: false }"
    x-init="scrolled = window.scrollY > 18; window.addEventListener('scroll', () => { scrolled = window.scrollY > 18 }, { passive: true })"
    :class="scrolled || mobileOpen ? 'bg-gading/96 backdrop-blur-sm border-garis' : 'bg-gading border-garis/75'"
    class="fixed top-0 inset-x-0 z-40 border-b transition-colors duration-300"
>
    <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
        <div class="h-18 sm:h-20 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
            <!-- Kiri: Navigasi Editorial -->
            <div class="flex items-center gap-8">
                <button
                    type="button"
                    x-on:click="mobileOpen = !mobileOpen"
                    class="md:hidden text-[10px] uppercase tracking-[0.16em] text-kopi py-1 whitespace-nowrap cursor-pointer"
                    :aria-expanded="mobileOpen"
                    aria-label="Buka menu navigasi"
                >
                    <span x-show="!mobileOpen">Menu</span>
                    <span x-show="mobileOpen" x-cloak>Tutup</span>
                </button>

                <nav class="hidden md:flex items-center gap-8" aria-label="Navigasi kiri">
                    <a
                        href="{{ route('menu.index') }}"
                        class="text-[11px] uppercase tracking-[0.2em] transition-colors {{ request()->routeIs('menu.*') ? 'text-marun font-medium' : 'text-kopi-muted hover:text-kopi' }}"
                    >
                        Daftar Menu
                    </a>
                    <a
                        href="{{ route('reservation.index') }}"
                        class="text-[11px] uppercase tracking-[0.2em] transition-colors {{ request()->routeIs('reservation.*') ? 'text-marun font-medium' : 'text-kopi-muted hover:text-kopi' }}"
                    >
                        Reservasi
                    </a>
                </nav>
            </div>

            <!-- Tengah: Wordmark Tipografi Murni -->
            <div class="text-center">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center focus:outline-none group">
                    <span class="whitespace-nowrap font-serif text-[1.2rem] sm:text-[1.75rem] font-medium tracking-[0.2em] sm:tracking-[0.26em] text-kopi leading-none group-hover:text-marun transition-colors">
                        KAPAU 99
                    </span>
                    <span class="hidden sm:block text-[9px] uppercase tracking-[0.34em] text-kopi-dim mt-1">
                        Nagari Kapau · Cisarua, Puncak
                    </span>
                </a>
            </div>

            <!-- Kanan: Pesan & Keranjang Minimalis -->
            <div class="flex items-center justify-end gap-5 sm:gap-8">
                <a
                    href="{{ route('order.index') }}"
                    class="hidden md:inline text-[11px] uppercase tracking-[0.2em] transition-colors {{ request()->routeIs('order.*') ? 'text-marun font-medium' : 'text-kopi-muted hover:text-kopi' }}"
                >
                    Pesan
                </a>

                <button
                    type="button"
                    x-data="{ count: {{ app(\App\Services\CartService::class)->summary()['total_portions'] }} }"
                    x-on:cart-updated.window="count = $event.detail.totalPortions ?? $event.detail[0]?.totalPortions ?? count"
                    x-on:click="$dispatch('open-cart-drawer')"
                    class="inline-flex items-center gap-1.5 sm:gap-2 text-[10px] sm:text-[11px] uppercase tracking-[0.15em] sm:tracking-[0.2em] text-kopi hover:text-marun transition-colors whitespace-nowrap cursor-pointer"
                    aria-label="Buka keranjang pesanan"
                >
                    <span>Keranjang</span>
                    <span
                        class="tabular-nums text-[10px] sm:text-[11px]"
                        :class="count > 0 ? 'text-marun font-semibold' : 'text-kopi-dim'"
                        x-text="'(' + count + ')'"
                    ></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Mobile -->
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="md:hidden bg-gading border-t border-garis px-6 py-7 space-y-5"
    >
        <nav class="space-y-4">
            <a href="{{ route('home') }}" x-on:click="mobileOpen = false" class="block font-serif text-2xl {{ request()->routeIs('home') ? 'text-marun' : 'text-kopi' }}">Beranda</a>
            <a href="{{ route('menu.index') }}" x-on:click="mobileOpen = false" class="block font-serif text-2xl {{ request()->routeIs('menu.*') ? 'text-marun' : 'text-kopi' }}">Daftar Menu</a>
            <a href="{{ route('order.index') }}" x-on:click="mobileOpen = false" class="block font-serif text-2xl {{ request()->routeIs('order.*') ? 'text-marun' : 'text-kopi' }}">Pesan &amp; Ambil</a>
            <a href="{{ route('reservation.index') }}" x-on:click="mobileOpen = false" class="block font-serif text-2xl {{ request()->routeIs('reservation.*') ? 'text-marun' : 'text-kopi' }}">Reservasi Meja</a>
        </nav>
        <div class="pt-4 border-t border-garis text-xs text-kopi-muted space-y-1">
            <p>{{ $siteSettings['address'] }}</p>
            <p class="tabular-nums">{{ $settingsService->openingHoursDisplay() }}</p>
        </div>
    </div>
</header>
