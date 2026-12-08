@props(['title' => 'Panel Pengelola'])

@php
    $pendingOrdersCount = \App\Models\Order::query()->where('status', \App\Models\Order::STATUS_NEW)->count();
    $nav = [
        ['label' => 'Ikhtisar', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'badge' => null],
        ['label' => 'Pesanan', 'route' => 'admin.orders.index', 'active' => request()->routeIs('admin.orders.*'), 'badge' => $pendingOrdersCount > 0 ? $pendingOrdersCount : null],
        ['label' => 'Daftar Menu', 'route' => 'admin.menu.index', 'active' => request()->routeIs('admin.menu.*'), 'badge' => null],
        ['label' => 'Reservasi & Meja', 'route' => 'admin.reservations.index', 'active' => request()->routeIs('admin.reservations.*'), 'badge' => null],
        ['label' => 'Pengaturan', 'route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*'), 'badge' => null],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Admin KAPAU 99</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-gading text-kopi antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Sidebar Desktop Terang Mewah -->
        <aside class="hidden lg:flex lg:flex-col w-68 shrink-0 bg-krem border-r border-champagne/30">
            <div class="px-6 py-6 border-b border-champagne/25">
                <a href="{{ route('admin.dashboard') }}">
                    <x-brand-mark compact />
                </a>
                <p class="eyebrow mt-3">Panel Pengelola</p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1.5" aria-label="Navigasi Admin">
                @foreach($nav as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center justify-between px-4 py-3 rounded-lg text-xs uppercase tracking-[0.18em] border transition-colors {{ $item['active'] ? 'bg-white border-champagne/55 text-marun font-semibold shadow-2xs' : 'border-transparent text-kopi-muted hover:text-kopi hover:bg-white/60' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        @if($item['badge'])
                            <span class="px-2 py-0.5 rounded bg-marun text-gading text-[10px] tabular-nums">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-champagne/25 space-y-2.5 text-xs">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block px-4 py-2.5 rounded-lg border border-champagne/45 bg-white text-kopi hover:border-marun hover:text-marun text-center uppercase tracking-[0.18em] transition-colors">
                    Lihat Situs Publik &nearr;
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 text-kopi-dim hover:text-marun uppercase tracking-[0.18em] transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Mobile Drawer -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div x-on:click="sidebarOpen = false" class="fixed inset-0 bg-[#1A1410]/45"></div>
            <aside class="fixed inset-y-0 left-0 w-72 bg-krem border-r border-champagne/30 p-5 flex flex-col justify-between shadow-xl">
                <div>
                    <div class="flex items-center justify-between pb-5 border-b border-champagne/25">
                        <x-brand-mark compact />
                        <button type="button" x-on:click="sidebarOpen = false" class="w-8 h-8 rounded border border-garis bg-white text-kopi">✕</button>
                    </div>
                    <nav class="mt-5 space-y-1.5">
                        @foreach($nav as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                class="flex items-center justify-between px-4 py-3 rounded-lg text-xs uppercase tracking-[0.18em] border {{ $item['active'] ? 'bg-white border-champagne/55 text-marun font-semibold' : 'border-transparent text-kopi-muted' }}"
                            >
                                <span>{{ $item['label'] }}</span>
                                @if($item['badge'])
                                    <span class="px-2 py-0.5 rounded bg-marun text-gading text-[10px] tabular-nums">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
                <div class="pt-4 border-t border-champagne/25 space-y-2 text-xs">
                    <a href="{{ route('home') }}" target="_blank" class="block py-2 text-center rounded-lg border border-champagne/45 bg-white text-kopi">Lihat Situs</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 text-kopi-dim">Keluar</button>
                    </form>
                </div>
            </aside>
        </div>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-18 px-5 sm:px-8 border-b border-garis bg-white/90 backdrop-blur-sm flex items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        class="lg:hidden w-9 h-9 rounded-lg border border-garis inline-flex items-center justify-center text-kopi"
                        aria-label="Buka menu admin"
                    >
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <line x1="4" y1="8" x2="20" y2="8"/><line x1="4" y1="16" x2="20" y2="16"/>
                        </svg>
                    </button>
                    <h1 class="font-serif text-2xl sm:text-3xl text-kopi leading-none">{{ $title }}</h1>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="hidden sm:inline text-kopi-dim">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    <span class="px-3 py-1.5 rounded-lg bg-gading border border-garis text-kopi font-medium">
                        {{ auth()->user()?->name ?? 'Admin' }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-8 lg:p-10 max-w-7xl w-full mx-auto space-y-8">
                @if(session('status'))
                    <div class="rounded-xl border border-champagne/60 bg-white px-5 py-3.5 text-sm text-kopi shadow-2xs">
                        {{ session('status') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="rounded-xl border border-marun/40 bg-marun/8 px-5 py-3.5 text-sm text-marun">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-xl border border-marun/40 bg-marun/8 px-5 py-4 text-sm text-kopi space-y-1">
                        <p class="font-semibold text-marun text-xs uppercase tracking-[0.2em]">Periksa Kembali Isian</p>
                        <ul class="list-disc list-inside text-xs text-kopi-muted space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
