@props(['title' => 'Panel Pengelola'])

@php
    $pendingOrdersCount = \App\Models\Order::query()->where('status', \App\Models\Order::STATUS_NEW)->count();
    $nav = [
        ['label' => 'Ikhtisar', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'badge' => null, 'icon' => 'grid'],
        ['label' => 'Pesanan', 'route' => 'admin.orders.index', 'active' => request()->routeIs('admin.orders.*'), 'badge' => $pendingOrdersCount > 0 ? $pendingOrdersCount : null, 'icon' => 'bag'],
        ['label' => 'Daftar Menu', 'route' => 'admin.menu.index', 'active' => request()->routeIs('admin.menu.*'), 'badge' => null, 'icon' => 'book'],
        ['label' => 'Reservasi & Meja', 'route' => 'admin.reservations.index', 'active' => request()->routeIs('admin.reservations.*'), 'badge' => null, 'icon' => 'calendar'],
        ['label' => 'Pengaturan', 'route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*'), 'badge' => null, 'icon' => 'sliders'],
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
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-[#F4F0E8] text-kopi antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <!-- Sidebar Desktop Espresso Premium -->
        <aside class="hidden lg:flex lg:flex-col lg:sticky lg:top-0 lg:h-screen w-68 shrink-0 bg-[#18130F] text-gading border-r border-[#2B221B]">
            <div class="px-7 py-7 border-b border-gading/10">
                <a href="{{ route('admin.dashboard') }}" class="inline-block">
                    <x-brand-mark light compact />
                </a>
                <p class="text-[10px] uppercase tracking-[0.26em] text-[#C6A266] mt-2.5">Executive Suite</p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1.5" aria-label="Navigasi Admin">
                @foreach($nav as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center justify-between px-4 py-3 rounded-xl text-xs font-medium tracking-wide transition-all {{ $item['active'] ? 'bg-[#282019] text-gading border border-[#C6A266]/45 shadow-xs' : 'text-gading/65 hover:text-gading hover:bg-white/5 border border-transparent' }}"
                    >
                        <span class="inline-flex items-center gap-3">
                            @if($item['icon'] === 'grid')
                                <svg class="w-4 h-4 {{ $item['active'] ? 'text-[#C6A266]' : 'text-gading/45' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                            @elseif($item['icon'] === 'bag')
                                <svg class="w-4 h-4 {{ $item['active'] ? 'text-[#C6A266]' : 'text-gading/45' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            @elseif($item['icon'] === 'book')
                                <svg class="w-4 h-4 {{ $item['active'] ? 'text-[#C6A266]' : 'text-gading/45' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>
                            @elseif($item['icon'] === 'calendar')
                                <svg class="w-4 h-4 {{ $item['active'] ? 'text-[#C6A266]' : 'text-gading/45' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            @else
                                <svg class="w-4 h-4 {{ $item['active'] ? 'text-[#C6A266]' : 'text-gading/45' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </span>
                        @if($item['badge'])
                            <span class="px-2 py-0.5 rounded-full bg-[#C6A266] text-[#18130F] text-[10px] font-bold tabular-nums">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="p-5 border-t border-gading/10 space-y-2.5 text-xs">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block py-2.5 rounded-xl border border-gading/18 bg-white/5 text-gading hover:border-[#C6A266]/60 hover:text-[#C6A266] text-center font-medium transition-colors">
                    Lihat Situs Publik &nearr;
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 text-[11px] text-gading/50 hover:text-gading uppercase tracking-[0.2em] transition-colors cursor-pointer">
                        Keluar Panel
                    </button>
                </form>
            </div>
        </aside>

        <!-- Sidebar Mobile Drawer -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div x-on:click="sidebarOpen = false" class="fixed inset-0 bg-gelap/60"></div>
            <aside class="fixed inset-y-0 left-0 w-72 bg-[#18130F] text-gading border-r border-[#2B221B] p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-5 border-b border-gading/10">
                        <x-brand-mark light compact />
                        <button type="button" x-on:click="sidebarOpen = false" class="w-8 h-8 rounded-lg border border-gading/20 text-gading/80 hover:text-gading">
                            &times;
                        </button>
                    </div>
                    <nav class="mt-6 space-y-1.5">
                        @foreach($nav as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                class="flex items-center justify-between px-4 py-3 rounded-xl text-xs font-medium {{ $item['active'] ? 'bg-[#282019] text-gading border border-[#C6A266]/45' : 'text-gading/65' }}"
                            >
                                <span>{{ $item['label'] }}</span>
                                @if($item['badge'])
                                    <span class="px-2 py-0.5 rounded-full bg-[#C6A266] text-[#18130F] text-[10px] font-bold tabular-nums">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
                <div class="pt-5 border-t border-gading/10 space-y-2.5 text-xs">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block py-2.5 text-center rounded-xl border border-gading/20 bg-white/5 text-gading">
                        Situs Publik &nearr;
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 text-[11px] uppercase tracking-[0.2em] text-gading/50 hover:text-gading">Keluar</button>
                    </form>
                </div>
            </aside>
        </div>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-18 px-5 sm:px-8 lg:px-10 border-b border-garis bg-[#F8F5EF]/95 backdrop-blur-sm flex items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-4 min-w-0">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        class="lg:hidden w-9 h-9 rounded-lg border border-garis bg-white inline-flex items-center justify-center text-kopi shrink-0"
                        aria-label="Buka menu admin"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <line x1="4" y1="8" x2="20" y2="8"/><line x1="4" y1="16" x2="20" y2="16"/>
                        </svg>
                    </button>
                    <h1 class="font-serif text-2xl sm:text-3xl text-kopi leading-none truncate">{{ $title }}</h1>
                </div>

                <div class="flex items-center gap-3.5 text-xs shrink-0">
                    <span class="hidden md:inline text-kopi-dim">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    <span class="hidden md:inline h-4 w-px bg-garis" aria-hidden="true"></span>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-garis">
                        <span class="w-2 h-2 rounded-full bg-grab"></span>
                        <span class="text-kopi font-semibold">{{ auth()->user()?->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-8 lg:p-10 max-w-7xl w-full mx-auto space-y-8">
                @if(session('status'))
                    <div class="rounded-xl border border-grab-border bg-grab-soft px-5 py-3.5 text-sm text-grab-hover font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="rounded-xl border border-marun/30 bg-marun/8 px-5 py-3.5 text-sm text-marun">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-xl border border-marun/30 bg-marun/8 px-5 py-4 text-sm text-kopi space-y-1.5">
                        <p class="font-semibold text-marun text-xs uppercase tracking-[0.18em]">Periksa Kembali Isian</p>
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
