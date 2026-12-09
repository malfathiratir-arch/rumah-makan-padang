<header
    x-data="{ mobileOpen: false, accountOpen: false, scrolled: false }"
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

                <nav class="hidden md:flex items-center gap-7 lg:gap-8" aria-label="Navigasi kiri">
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
                    <a
                        href="{{ route('apps.index') }}"
                        class="text-[11px] uppercase tracking-[0.2em] transition-colors {{ request()->routeIs('apps.*') ? 'text-marun font-medium' : 'text-kopi-muted hover:text-kopi' }}"
                    >
                        Aplikasi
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

            <!-- Kanan: Pesan, Akun Google & Keranjang -->
            <div class="flex items-center justify-end gap-4 sm:gap-6 lg:gap-7">
                <a
                    href="{{ route('order.index') }}"
                    class="hidden md:inline text-[11px] uppercase tracking-[0.2em] transition-colors {{ request()->routeIs('order.*') ? 'text-marun font-medium' : 'text-kopi-muted hover:text-kopi' }}"
                >
                    Pesan
                </a>

                @auth
                    <div class="hidden md:block relative" x-on:click.outside="accountOpen = false">
                        <button
                            type="button"
                            x-on:click="accountOpen = !accountOpen"
                            class="inline-flex items-center gap-2 text-[11px] text-kopi hover:text-marun transition-colors cursor-pointer"
                            aria-label="Menu akun"
                        >
                            @if(auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="w-6 h-6 rounded-full object-cover border border-garis">
                            @else
                                <span class="w-6 h-6 rounded-full bg-kopi text-gading text-[10px] font-medium inline-flex items-center justify-center uppercase">
                                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                                </span>
                            @endif
                            <span class="max-w-[96px] truncate font-medium">{{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</span>
                        </button>

                        <div
                            x-show="accountOpen"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            class="absolute right-0 mt-3 w-56 bg-kertas border border-garis shadow-lg py-2 z-50"
                        >
                            <div class="px-4 py-2.5 border-b border-garis">
                                <p class="text-xs font-medium text-kopi truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-kopi-dim truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('order.index') }}" class="block px-4 py-2 text-xs text-kopi-muted hover:bg-gading hover:text-kopi">
                                Halaman Pesan
                            </a>
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-xs text-kopi-muted hover:bg-gading hover:text-kopi">
                                    Panel Pengelola
                                </a>
                            @endif
                            <form method="POST" action="{{ route('customer.logout') }}" class="border-t border-garis mt-1 pt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs text-marun hover:bg-gading cursor-pointer">
                                    Keluar Akun
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route('customer.login', ['redirect' => request()->getRequestUri()]) }}"
                        class="hidden md:inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.18em] text-kopi-muted hover:text-kopi transition-colors"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.56-5.17 3.56-8.65z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.88-3c-1.07.72-2.44 1.15-4.05 1.15-3.12 0-5.76-2.1-6.7-4.93H1.3v3.09A12 12 0 0 0 12 24z"/>
                            <path fill="#FBBC05" d="M5.3 14.31A7.2 7.2 0 0 1 4.92 12c0-.8.14-1.58.38-2.31V6.6H1.3A12 12 0 0 0 0 12c0 1.94.46 3.77 1.3 5.4l4-3.09z"/>
                            <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.3 6.6l4 3.09c.94-2.83 3.58-4.93 6.7-4.93z"/>
                        </svg>
                        <span>Masuk</span>
                    </a>
                @endauth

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
            <a href="{{ route('apps.index') }}" x-on:click="mobileOpen = false" class="block font-serif text-2xl {{ request()->routeIs('apps.*') ? 'text-marun' : 'text-kopi' }}">Unduh Aplikasi (.APK)</a>
            @if(auth()->check() && auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" x-on:click="mobileOpen = false" class="inline-flex items-center gap-2 mt-1 px-4 py-2.5 rounded-xl bg-[#18130F] text-[#DEC08A] text-xs font-semibold uppercase tracking-[0.16em]">
                    <span>Panel Pengelola &rarr;</span>
                </a>
            @else
                <a href="{{ route('admin.login') }}" x-on:click="mobileOpen = false" class="block text-xs uppercase tracking-[0.2em] text-kopi-dim hover:text-kopi pt-1">
                    Masuk Pengelola &rarr;
                </a>
            @endif
        </nav>

        <div class="pt-4 border-t border-garis">
            @auth
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        @if(auth()->user()->avatar)
                            <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="w-8 h-8 rounded-full object-cover border border-garis shrink-0">
                        @else
                            <span class="w-8 h-8 rounded-full bg-kopi text-gading text-xs font-medium inline-flex items-center justify-center uppercase shrink-0">
                                {{ mb_substr(auth()->user()->name, 0, 1) }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-kopi truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-kopi-dim truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('customer.logout') }}">
                        @csrf
                        <button type="submit" class="text-[11px] uppercase tracking-[0.16em] text-marun cursor-pointer">Keluar</button>
                    </form>
                </div>
            @else
                <a
                    href="{{ route('customer.login', ['redirect' => request()->getRequestUri()]) }}"
                    class="w-full inline-flex items-center justify-center gap-2.5 px-4 py-3 bg-white border border-garis-kuat text-xs font-medium text-kopi hover:border-kopi transition-colors"
                >
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.56-5.17 3.56-8.65z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.88-3c-1.07.72-2.44 1.15-4.05 1.15-3.12 0-5.76-2.1-6.7-4.93H1.3v3.09A12 12 0 0 0 12 24z"/>
                        <path fill="#FBBC05" d="M5.3 14.31A7.2 7.2 0 0 1 4.92 12c0-.8.14-1.58.38-2.31V6.6H1.3A12 12 0 0 0 0 12c0 1.94.46 3.77 1.3 5.4l4-3.09z"/>
                        <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.3 6.6l4 3.09c.94-2.83 3.58-4.93 6.7-4.93z"/>
                    </svg>
                    <span>Masuk / Daftar Akun</span>
                </a>
            @endauth
        </div>

        <div class="pt-4 border-t border-garis text-xs text-kopi-muted space-y-1">
            <p>{{ $siteSettings['address'] }}</p>
            <p class="tabular-nums">{{ $settingsService->openingHoursDisplay() }}</p>
        </div>
    </div>
</header>
