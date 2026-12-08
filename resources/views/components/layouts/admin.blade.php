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
    <title>{{ $title }} — Pengelola KAPAU 99</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-gading text-kopi antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Sidebar Desktop Editorial Linen -->
        <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-krem border-r border-garis">
            <div class="px-7 py-7 border-b border-garis">
                <a href="{{ route('admin.dashboard') }}">
                    <x-brand-mark compact />
                </a>
                <p class="eyebrow mt-3">Buku Pengelola</p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1" aria-label="Navigasi Admin">
                @foreach($nav as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center justify-between px-4 py-3 text-[11px] uppercase tracking-[0.2em] border-l-2 transition-colors {{ $item['active'] ? 'bg-kertas border-l-marun border-y border-r border-garis text-kopi font-medium' : 'border-transparent text-kopi-muted hover:text-kopi hover:bg-gading/70' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        @if($item['badge'])
                            <span class="text-[11px] font-medium text-marun tabular-nums">({{ $item['badge'] }})</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="px-6 py-6 border-t border-garis space-y-3 text-xs">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block py-2.5 border border-garis-kuat bg-kertas text-kopi hover:border-kopi text-center text-[11px] uppercase tracking-[0.18em] transition-colors">
                    Situs Publik &nearr;
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 text-[11px] text-kopi-dim hover:text-marun uppercase tracking-[0.2em] transition-colors cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Mobile Drawer -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div x-on:click="sidebarOpen = false" class="fixed inset-0 bg-gelap/50"></div>
            <aside class="fixed inset-y-0 left-0 w-72 bg-krem border-r border-garis p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-5 border-b border-garis">
                        <x-brand-mark compact />
                        <button type="button" x-on:click="sidebarOpen = false" class="text-xs uppercase tracking-[0.2em] text-kopi-muted hover:text-kopi px-2 py-1 border border-garis bg-kertas">
                            Tutup
                        </button>
                    </div>
                    <nav class="mt-6 space-y-1">
                        @foreach($nav as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                class="flex items-center justify-between px-4 py-3 text-[11px] uppercase tracking-[0.2em] border-l-2 {{ $item['active'] ? 'bg-kertas border-l-marun border-y border-r border-garis text-kopi font-medium' : 'border-transparent text-kopi-muted' }}"
                            >
                                <span>{{ $item['label'] }}</span>
                                @if($item['badge'])
                                    <span class="text-[11px] font-medium text-marun tabular-nums">({{ $item['badge'] }})</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
                <div class="pt-5 border-t border-garis space-y-2.5 text-xs">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block py-2.5 text-center border border-garis-kuat bg-kertas text-kopi text-[11px] uppercase tracking-[0.18em]">
                        Situs Publik &nearr;
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 text-[11px] uppercase tracking-[0.2em] text-kopi-dim hover:text-marun">Keluar</button>
                    </form>
                </div>
            </aside>
        </div>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-18 px-5 sm:px-8 lg:px-10 border-b border-garis bg-gading/95 flex items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-4 min-w-0">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        class="lg:hidden w-9 h-9 border border-garis bg-kertas inline-flex items-center justify-center text-kopi shrink-0"
                        aria-label="Buka menu admin"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <line x1="4" y1="8" x2="20" y2="8"/><line x1="4" y1="16" x2="20" y2="16"/>
                        </svg>
                    </button>
                    <h1 class="font-serif text-2xl sm:text-3xl text-kopi leading-none truncate">{{ $title }}</h1>
                </div>

                <div class="flex items-center gap-4 text-xs shrink-0">
                    <span class="hidden md:inline text-kopi-dim">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    <span class="hidden md:inline h-3.5 w-px bg-garis" aria-hidden="true"></span>
                    <span class="text-kopi font-medium tracking-wide">
                        {{ auth()->user()?->name ?? 'Admin' }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-8 lg:p-10 max-w-7xl w-full mx-auto space-y-10">
                @if(session('status'))
                    <div class="border-l-2 border-l-champagne border-y border-r border-garis bg-kertas px-5 py-3.5 text-sm text-kopi">
                        {{ session('status') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="border-l-2 border-l-marun border-y border-r border-marun/30 bg-marun/6 px-5 py-3.5 text-sm text-marun">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="border-l-2 border-l-marun border-y border-r border-marun/30 bg-marun/6 px-5 py-4 text-sm text-kopi space-y-1.5">
                        <p class="font-medium text-marun text-[11px] uppercase tracking-[0.2em]">Periksa Kembali Isian</p>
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
