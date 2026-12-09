@props(['title' => 'Panel Pengelola'])

@php
    $pendingOrdersCount = \App\Models\Order::query()->where('status', \App\Models\Order::STATUS_NEW)->count();
    $nav = [
        ['label' => 'Ikhtisar', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'badge' => null, 'icon' => 'grid', 'isOrders' => false],
        ['label' => 'Pesanan', 'route' => 'admin.orders.index', 'active' => request()->routeIs('admin.orders.*'), 'badge' => $pendingOrdersCount > 0 ? $pendingOrdersCount : null, 'icon' => 'bag', 'isOrders' => true],
        ['label' => 'Daftar Menu', 'route' => 'admin.menu.index', 'active' => request()->routeIs('admin.menu.*'), 'badge' => null, 'icon' => 'book', 'isOrders' => false],
        ['label' => 'Reservasi & Meja', 'route' => 'admin.reservations.index', 'active' => request()->routeIs('admin.reservations.*'), 'badge' => null, 'icon' => 'calendar', 'isOrders' => false],
        ['label' => 'Pengaturan', 'route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*'), 'badge' => null, 'icon' => 'sliders', 'isOrders' => false],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#18130F">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="KAPAU 99 Admin">
    <title>{{ $title }} — Pengelola KAPAU 99</title>
    <link rel="manifest" href="{{ asset('admin-manifest.webmanifest') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('app-icons/kapau99-admin-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body
    class="min-h-screen bg-[#F4F0E8] text-kopi antialiased"
    x-data="kapauAdminShell({
        pollUrl: '{{ route('admin.api.notifications') }}',
        initialNewOrders: {{ $pendingOrdersCount }}
    })"
    x-init="init()"
>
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
                        @if($item['isOrders'])
                            <span
                                x-show="newOrdersCount > 0"
                                x-text="newOrdersCount"
                                class="px-2 py-0.5 rounded-full bg-[#C6A266] text-[#18130F] text-[10px] font-bold tabular-nums"
                            >{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="p-5 border-t border-gading/10 space-y-2.5 text-xs">
                <a
                    x-show="!isNativeAdminApp"
                    href="{{ route('apps.index') }}"
                    class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#C6A266]/15 border border-[#C6A266]/45 text-[#DEC08A] hover:bg-[#C6A266] hover:text-[#18130F] font-semibold transition-colors"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Unduh Aplikasi (.APK)</span>
                </a>
                <a href="{{ route('home') }}" class="block py-2.5 rounded-xl border border-gading/18 bg-white/5 text-gading hover:border-[#C6A266]/60 hover:text-[#C6A266] text-center font-medium transition-colors">
                    Lihat Situs Publik &rarr;
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" onsubmit="window.KapauAdminBridge && window.KapauAdminBridge.clearDeviceToken && window.KapauAdminBridge.clearDeviceToken()">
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
                                @if($item['isOrders'])
                                    <span
                                        x-show="newOrdersCount > 0"
                                        x-text="newOrdersCount"
                                        class="px-2 py-0.5 rounded-full bg-[#C6A266] text-[#18130F] text-[10px] font-bold tabular-nums"
                                    >{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
                <div class="pt-5 border-t border-gading/10 space-y-2.5 text-xs">
                    <a x-show="!isNativeAdminApp" href="{{ route('apps.index') }}" class="block py-2.5 text-center rounded-xl bg-[#C6A266]/15 border border-[#C6A266]/45 text-[#DEC08A] font-semibold">
                        Unduh Aplikasi (.APK)
                    </a>
                    <a href="{{ route('home') }}" class="block py-2.5 text-center rounded-xl border border-gading/20 bg-white/5 text-gading">
                        Beralih ke Situs Pelanggan &rarr;
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}" onsubmit="window.KapauAdminBridge && window.KapauAdminBridge.clearDeviceToken && window.KapauAdminBridge.clearDeviceToken()">
                        @csrf
                        <button type="submit" class="w-full py-2 text-[11px] uppercase tracking-[0.2em] text-gading/50 hover:text-gading">Keluar</button>
                    </form>
                </div>
            </aside>
        </div>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-18 px-4 sm:px-8 lg:px-10 border-b border-garis bg-[#F8F5EF]/95 backdrop-blur-sm flex items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-3 sm:gap-4 min-w-0">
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
                    <h1 class="font-serif text-xl sm:text-3xl text-kopi leading-none truncate">{{ $title }}</h1>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3.5 text-xs shrink-0">
                    <span class="hidden md:inline text-kopi-dim">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    <span class="hidden md:inline h-4 w-px bg-garis" aria-hidden="true"></span>

                    <!-- Lonceng Notifikasi Pesanan Real-Time -->
                    <div class="relative" x-on:click.outside="notifOpen = false">
                        <button
                            type="button"
                            x-on:click="notifOpen = !notifOpen"
                            class="relative w-9 h-9 rounded-xl border border-garis bg-white hover:border-kopi inline-flex items-center justify-center text-kopi transition-colors cursor-pointer"
                            aria-label="Notifikasi pesanan masuk"
                        >
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            </svg>
                            <span
                                x-show="newOrdersCount > 0"
                                x-cloak
                                x-text="newOrdersCount > 9 ? '9+' : newOrdersCount"
                                class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-marun text-gading text-[10px] font-bold inline-flex items-center justify-center tabular-nums shadow-xs"
                            ></span>
                        </button>

                        <!-- Panel Dropdown Notifikasi -->
                        <div
                            x-show="notifOpen"
                            x-cloak
                            x-transition.opacity.duration.150ms
                            class="absolute right-0 mt-2.5 w-[320px] sm:w-[370px] rounded-2xl bg-white border border-garis shadow-xl overflow-hidden z-50"
                        >
                            <div class="px-4 py-3.5 bg-[#18130F] text-gading flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-[10px] uppercase tracking-[0.22em] text-[#C6A266] font-semibold">Notifikasi Dapur</p>
                                    <p class="text-xs text-gading/80 mt-0.5">
                                        <span x-text="newOrdersCount"></span> pesanan baru &middot;
                                        <span x-text="isNativeAdminApp ? 'Latar Android Aktif' : 'Pantau Live 8 dtk'"></span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        x-on:click="toggleSound()"
                                        class="px-2.5 py-1 rounded-lg text-[10px] font-semibold border transition-colors cursor-pointer"
                                        :class="soundEnabled ? 'border-[#C6A266]/60 bg-[#C6A266]/20 text-[#DEC08A]' : 'border-white/20 text-gading/60'"
                                        x-text="soundEnabled ? 'Suara On' : 'Bisu'"
                                    ></button>
                                    <button
                                        type="button"
                                        x-on:click="testAlert()"
                                        class="px-2.5 py-1 rounded-lg text-[10px] font-semibold border border-white/20 text-gading/90 hover:border-[#C6A266] cursor-pointer"
                                    >
                                        Tes
                                    </button>
                                </div>
                            </div>

                            <!-- Status Izin Notifikasi Browser / Android -->
                            <div class="px-4 py-2.5 bg-[#FAF8F4] border-b border-garis flex items-center justify-between gap-2 text-[11px]">
                                <template x-if="isNativeAdminApp && nativeNotifAllowed && nativeBatteryUnrestricted">
                                    <div class="flex items-center justify-between w-full gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-grab font-semibold">
                                            <span class="w-2 h-2 rounded-full bg-grab"></span>
                                            <span x-text="nativePushConnected ? 'Push Real-Time Terhubung (Layar Mati Aktif)' : (nativeLastPollSec >= 0 ? ('Alarm Latar Aktif · Cek ' + nativeLastPollSec + ' dtk lalu') : 'Alarm Latar HP Aktif')"></span>
                                        </span>
                                        <button
                                            type="button"
                                            x-on:click="openNativeNotifSettings()"
                                            class="text-[10px] text-kopi-muted underline underline-offset-2 cursor-pointer shrink-0"
                                        >
                                            Setelan
                                        </button>
                                    </div>
                                </template>
                                <template x-if="isNativeAdminApp && (!nativeNotifAllowed || !nativeBatteryUnrestricted)">
                                    <div class="flex items-center justify-between w-full gap-2">
                                        <span class="text-marun font-semibold" x-text="!nativeNotifAllowed ? 'Izin notifikasi HP belum aktif!' : 'Penghemat baterai masih membatasi alarm!'"></span>
                                        <button
                                            type="button"
                                            x-on:click="!nativeNotifAllowed ? requestNativeNotifPermission() : requestNativeBatteryUnrestricted()"
                                            class="px-2.5 py-1 rounded-lg bg-marun text-gading text-[10px] font-bold cursor-pointer shrink-0"
                                        >
                                            Aktifkan
                                        </button>
                                    </div>
                                </template>
                                <template x-if="!isNativeAdminApp && browserPerm === 'granted'">
                                    <span class="inline-flex items-center gap-1.5 text-grab font-medium">
                                        <span class="w-2 h-2 rounded-full bg-grab"></span>
                                        Notifikasi Browser Aktif
                                    </span>
                                </template>
                                <template x-if="!isNativeAdminApp && browserPerm !== 'granted'">
                                    <div class="flex items-center justify-between w-full gap-2">
                                        <span class="text-kopi-muted">Aktifkan pop-up notif perangkat</span>
                                        <button
                                            type="button"
                                            x-on:click="requestBrowserPermission()"
                                            class="px-2.5 py-1 rounded-lg bg-marun text-gading text-[10px] font-semibold cursor-pointer shrink-0"
                                        >
                                            Aktifkan
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <!-- Daftar Pesanan Terbaru -->
                            <div class="max-h-80 overflow-y-auto divide-y divide-garis">
                                <template x-if="recentOrders.length === 0">
                                    <p class="px-4 py-8 text-center text-xs text-kopi-dim">Belum ada pesanan masuk.</p>
                                </template>
                                <template x-for="ord in recentOrders" :key="ord.id">
                                    <a :href="ord.detail_url" class="block px-4 py-3 hover:bg-[#FAF8F4] transition-colors">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-marun tabular-nums" x-text="ord.order_number"></span>
                                            <span
                                                class="px-2 py-0.5 rounded-full text-[10px] font-semibold"
                                                :class="ord.status === 'new' ? 'bg-marun/12 text-marun' : 'bg-[#F3EBDD] text-kopi'"
                                                x-text="ord.status_label"
                                            ></span>
                                        </div>
                                        <p class="text-xs font-medium text-kopi mt-0.5 truncate">
                                            <span x-text="ord.customer_name"></span>
                                            <span class="text-kopi-dim font-normal" x-text="' — ' + ord.type_label"></span>
                                        </p>
                                        <p class="text-[11px] text-kopi-dim tabular-nums mt-0.5">
                                            <span x-text="ord.total_portions + ' porsi · ' + ord.formatted_total + ' · ' + ord.created_at_human"></span>
                                        </p>
                                    </a>
                                </template>
                            </div>

                            <div class="px-4 py-2.5 border-t border-garis bg-[#FAF8F4] flex items-center justify-between text-[11px]">
                                <a href="{{ route('admin.orders.index') }}" class="font-semibold text-kopi hover:text-marun">Semua Pesanan &rarr;</a>
                                <a href="{{ route('admin.reservations.index') }}" class="text-kopi-muted hover:text-kopi">Reservasi (<span x-text="todayReservationsCount"></span>)</a>
                            </div>
                        </div>
                    </div>

                    <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white border border-garis">
                        <span class="w-2 h-2 rounded-full bg-grab"></span>
                        <span class="text-kopi font-semibold">{{ auth()->user()?->name ?? 'Admin' }}</span>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 lg:p-10 max-w-7xl w-full mx-auto space-y-7 sm:space-y-8">
                <!-- Banner 1-Ketuk Izin Latar Belakang HP (Hanya Muncul di APK jika Baterai Masih Dibatasi) -->
                <div
                    x-show="isNativeAdminApp && (!nativeNotifAllowed || !nativeBatteryUnrestricted)"
                    x-cloak
                    class="rounded-2xl border border-[#C6A266] bg-[#18130F] text-gading p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm"
                >
                    <div class="space-y-1">
                        <p class="text-[10px] uppercase tracking-[0.22em] text-[#C6A266] font-bold">
                            Wajib Aktifkan Agar HP Berbunyi Saat Aplikasi Ditutup
                        </p>
                        <p class="text-xs sm:text-sm text-gading/85 leading-relaxed">
                            HP Android membatasi aplikasi di latar belakang secara bawaan. Ketuk tombol di samping lalu pilih <strong>Izinkan</strong> agar alarm pesanan langsung berbunyi &amp; bergetar walau layar mati.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button
                            x-show="!nativeNotifAllowed"
                            type="button"
                            x-on:click="requestNativeNotifPermission()"
                            class="px-4 py-2.5 rounded-xl bg-marun hover:bg-[#8A2626] text-gading text-xs font-bold cursor-pointer"
                        >
                            1. Izinkan Notifikasi
                        </button>
                        <button
                            x-show="!nativeBatteryUnrestricted"
                            type="button"
                            x-on:click="requestNativeBatteryUnrestricted()"
                            class="px-4 py-2.5 rounded-xl bg-[#C6A266] hover:bg-[#D5B57D] text-[#18130F] text-xs font-bold cursor-pointer"
                        >
                            Izinkan Berjalan di Latar Belakang
                        </button>
                    </div>
                </div>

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

    <!-- Live Incoming Order / Reservation Alert Stack -->
    <div class="fixed bottom-5 right-4 sm:right-6 z-50 flex flex-col gap-2.5 w-[calc(100vw-2rem)] max-w-sm pointer-events-none" aria-live="assertive">
        <template x-for="alert in liveAlerts" :key="alert.uid">
            <div
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="pointer-events-auto rounded-2xl bg-[#18130F] text-gading border border-[#C6A266]/60 shadow-2xl p-4 space-y-2.5"
            >
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.22em] text-[#C6A266] font-bold" x-text="alert.tag"></p>
                        <p class="text-sm font-semibold text-gading mt-0.5" x-text="alert.title"></p>
                    </div>
                    <button type="button" x-on:click="dismissAlert(alert.uid)" class="text-gading/50 hover:text-gading text-base leading-none px-1 cursor-pointer">&times;</button>
                </div>
                <p class="text-xs text-gading/75 leading-relaxed" x-text="alert.body"></p>
                <div class="flex items-center justify-between pt-1">
                    <span class="text-[11px] text-[#DEC08A] tabular-nums font-medium" x-text="alert.meta"></span>
                    <a :href="alert.url" class="px-3 py-1.5 rounded-lg bg-[#C6A266] text-[#18130F] text-[11px] font-bold">
                        Buka &rarr;
                    </a>
                </div>
            </div>
        </template>
    </div>

    @livewireScripts
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }

        function kapauAdminShell(config) {
            return {
                sidebarOpen: false,
                notifOpen: false,
                pollUrl: config.pollUrl,
                newOrdersCount: config.initialNewOrders || 0,
                todayReservationsCount: 0,
                recentOrders: [],
                liveAlerts: [],
                lastOrderId: -1,
                lastReservationId: -1,
                initialized: false,
                soundEnabled: true,
                browserPerm: ('Notification' in window) ? Notification.permission : 'unsupported',
                isNativeAdminApp: Boolean(window.KapauAdminBridge),
                nativeNotifAllowed: Boolean(window.KapauAdminBridge && typeof window.KapauAdminBridge.isNotificationAllowed === 'function' ? window.KapauAdminBridge.isNotificationAllowed() : true),
                nativeBatteryUnrestricted: Boolean(window.KapauAdminBridge && typeof window.KapauAdminBridge.isBatteryOptimizationIgnored === 'function' ? window.KapauAdminBridge.isBatteryOptimizationIgnored() : true),
                nativePushConnected: false,
                nativeLastPollSec: -1,

                init() {
                    try {
                        const savedSound = localStorage.getItem('k99_admin_sound');
                        if (savedSound === 'off') this.soundEnabled = false;
                        const storedOrd = localStorage.getItem('k99_admin_last_order_id');
                        const storedRsv = localStorage.getItem('k99_admin_last_rsv_id');
                        if (storedOrd !== null) this.lastOrderId = parseInt(storedOrd, 10);
                        if (storedRsv !== null) this.lastReservationId = parseInt(storedRsv, 10);
                    } catch (e) {}

                    this.refreshNativeNotifState();
                    this.poll(true);
                    window.addEventListener('focus', () => this.refreshNativeNotifState());
                    document.addEventListener('visibilitychange', () => {
                        if (!document.hidden) this.refreshNativeNotifState();
                    });
                    setInterval(() => {
                        this.refreshNativeNotifState();
                        this.poll(false);
                    }, 5000);
                },

                refreshNativeNotifState() {
                    if (!this.isNativeAdminApp) return;
                    try {
                        if (typeof window.KapauAdminBridge.getDiagnosticsJson === 'function') {
                            const diag = JSON.parse(window.KapauAdminBridge.getDiagnosticsJson());
                            this.nativeNotifAllowed = Boolean(diag.notifAllowed);
                            this.nativeBatteryUnrestricted = Boolean(diag.batteryUnrestricted);
                            this.nativePushConnected = Boolean(diag.pushConnected);
                            this.nativeLastPollSec = typeof diag.lastPollAgoSec === 'number' ? diag.lastPollAgoSec : -1;
                            return;
                        }
                        if (typeof window.KapauAdminBridge.isNotificationAllowed === 'function') {
                            this.nativeNotifAllowed = Boolean(window.KapauAdminBridge.isNotificationAllowed());
                        }
                        if (typeof window.KapauAdminBridge.isBatteryOptimizationIgnored === 'function') {
                            this.nativeBatteryUnrestricted = Boolean(window.KapauAdminBridge.isBatteryOptimizationIgnored());
                        }
                    } catch (e) {}
                },

                requestNativeNotifPermission() {
                    if (this.isNativeAdminApp && typeof window.KapauAdminBridge.requestNotificationPermission === 'function') {
                        window.KapauAdminBridge.requestNotificationPermission();
                        setTimeout(() => this.refreshNativeNotifState(), 1500);
                    }
                },

                requestNativeBatteryUnrestricted() {
                    if (this.isNativeAdminApp && typeof window.KapauAdminBridge.requestIgnoreBatteryOptimizations === 'function') {
                        window.KapauAdminBridge.requestIgnoreBatteryOptimizations();
                        setTimeout(() => this.refreshNativeNotifState(), 2000);
                    }
                },

                openNativeNotifSettings() {
                    if (this.isNativeAdminApp && typeof window.KapauAdminBridge.openNotificationSettings === 'function') {
                        window.KapauAdminBridge.openNotificationSettings();
                    }
                },

                toggleSound() {
                    this.soundEnabled = !this.soundEnabled;
                    try { localStorage.setItem('k99_admin_sound', this.soundEnabled ? 'on' : 'off'); } catch (e) {}
                    if (this.soundEnabled) this.playChime();
                },

                async requestBrowserPermission() {
                    if (!('Notification' in window)) return;
                    try {
                        this.browserPerm = await Notification.requestPermission();
                        if (this.browserPerm === 'granted') {
                            this.showBrowserNotification('Notifikasi KAPAU 99 Aktif', 'Setiap pesanan pelanggan baru akan langsung muncul di sini.', '/admin/orders');
                        }
                    } catch (e) {}
                },

                testAlert() {
                    this.playChime();
                    this.pushLiveAlert({
                        tag: 'Tes Notifikasi Dapur',
                        title: 'Alarm Pesanan Baru Aktif',
                        body: 'Suara lonceng & push real-time ke HP sedang dikirim.',
                        meta: 'Push real-time',
                        url: '{{ route('admin.orders.index') }}'
                    });
                    fetch('{{ route('admin.api.notifications.test-push') }}', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        }
                    }).catch(() => {});
                    if (this.isNativeAdminApp && typeof window.KapauAdminBridge.notifyOrder === 'function') {
                        window.KapauAdminBridge.notifyOrder('0', 'Tes Notifikasi KAPAU 99 Admin', 'Alarm pesanan masuk di HP Android berfungsi normal!', '/admin/orders');
                    } else if (this.browserPerm === 'granted') {
                        this.showBrowserNotification('Tes Notifikasi KAPAU 99 Admin', 'Alarm pesanan masuk berfungsi normal!', '/admin/orders');
                    }
                },

                async poll(isFirstLoad) {
                    try {
                        const url = new URL(this.pollUrl, window.location.origin);
                        if (this.lastOrderId >= 0) url.searchParams.set('since_order_id', String(this.lastOrderId));
                        if (this.lastReservationId >= 0) url.searchParams.set('since_reservation_id', String(this.lastReservationId));

                        const res = await fetch(url.toString(), {
                            credentials: 'same-origin',
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        if (!data || !data.ok) return;

                        this.newOrdersCount = data.new_orders_count || 0;
                        this.todayReservationsCount = data.today_reservations_count || 0;
                        this.recentOrders = Array.isArray(data.recent_orders) ? data.recent_orders : [];

                        // Sinkronkan token admin & topik push real-time ke aplikasi Android Native
                        if (data.device_token && window.KapauAdminBridge && typeof window.KapauAdminBridge.saveDeviceToken === 'function') {
                            if (data.push_topic && typeof window.KapauAdminBridge.savePushTopic === 'function') {
                                window.KapauAdminBridge.savePushTopic(String(data.push_topic));
                            }
                            window.KapauAdminBridge.saveDeviceToken(
                                String(data.device_token),
                                String(data.latest_order_id || 0),
                                String(data.latest_reservation_id || 0)
                            );
                        }
                        if (window.KapauAdminBridge && typeof window.KapauAdminBridge.updateBadge === 'function') {
                            window.KapauAdminBridge.updateBadge(Number(this.newOrdersCount));
                        }

                        if (!isFirstLoad || (this.lastOrderId >= 0 && Array.isArray(data.fresh_orders) && data.fresh_orders.length > 0)) {
                            if (Array.isArray(data.fresh_orders) && data.fresh_orders.length > 0) {
                                this.playChime();
                                for (const ord of data.fresh_orders) {
                                    const title = 'Pesanan Baru ' + ord.order_number;
                                    const body = ord.customer_name + ' · ' + ord.total_portions + ' porsi (' + ord.formatted_total + ') — ' + ord.type_label;
                                    this.pushLiveAlert({
                                        tag: 'Pesanan Masuk',
                                        title,
                                        body: ord.items_summary ? (ord.customer_name + ': ' + ord.items_summary) : body,
                                        meta: ord.total_portions + ' porsi · ' + ord.formatted_total,
                                        url: ord.detail_url
                                    });
                                    if (this.isNativeAdminApp && typeof window.KapauAdminBridge.notifyOrder === 'function') {
                                        window.KapauAdminBridge.notifyOrder(String(ord.id), title, body, ord.detail_url);
                                    } else if (this.browserPerm === 'granted') {
                                        this.showBrowserNotification(title, body, ord.detail_url);
                                    }
                                }
                            }

                            if (Array.isArray(data.fresh_reservations) && data.fresh_reservations.length > 0) {
                                this.playChime();
                                for (const rsv of data.fresh_reservations) {
                                    const title = 'Reservasi Baru ' + rsv.booking_code;
                                    const body = rsv.customer_name + ' (' + rsv.guest_count + ' tamu) · ' + rsv.table_code + ' · ' + rsv.date_label + ' ' + rsv.time_slot;
                                    this.pushLiveAlert({
                                        tag: 'Reservasi Meja',
                                        title,
                                        body,
                                        meta: rsv.table_code + ' · ' + rsv.time_slot,
                                        url: rsv.detail_url
                                    });
                                    if (this.isNativeAdminApp && typeof window.KapauAdminBridge.notifyReservation === 'function') {
                                        window.KapauAdminBridge.notifyReservation(String(rsv.id), title, body, rsv.detail_url);
                                    } else if (this.browserPerm === 'granted') {
                                        this.showBrowserNotification(title, body, rsv.detail_url);
                                    }
                                }
                            }
                        }

                        const latestOrd = Number(data.latest_order_id || 0);
                        const latestRsv = Number(data.latest_reservation_id || 0);
                        if (this.lastOrderId < 0 || latestOrd > this.lastOrderId || latestOrd < this.lastOrderId) {
                            this.lastOrderId = latestOrd;
                            try { localStorage.setItem('k99_admin_last_order_id', String(this.lastOrderId)); } catch (e) {}
                        }
                        if (this.lastReservationId < 0 || latestRsv > this.lastReservationId || latestRsv < this.lastReservationId) {
                            this.lastReservationId = latestRsv;
                            try { localStorage.setItem('k99_admin_last_rsv_id', String(this.lastReservationId)); } catch (e) {}
                        }
                        this.initialized = true;
                    } catch (e) {}
                },

                pushLiveAlert(item) {
                    const uid = Date.now() + Math.random();
                    this.liveAlerts.unshift({ uid, ...item });
                    if (this.liveAlerts.length > 4) this.liveAlerts.pop();
                    setTimeout(() => this.dismissAlert(uid), 12000);
                },

                dismissAlert(uid) {
                    this.liveAlerts = this.liveAlerts.filter((a) => a.uid !== uid);
                },

                async showBrowserNotification(title, body, url) {
                    try {
                        if (navigator.serviceWorker && navigator.serviceWorker.ready) {
                            const reg = await navigator.serviceWorker.ready;
                            await reg.showNotification(title, {
                                body,
                                icon: '/app-icons/kapau99-admin-192.png',
                                badge: '/app-icons/kapau99-admin-192.png',
                                vibrate: [200, 100, 200],
                                data: { url }
                            });
                            return;
                        }
                        new Notification(title, { body, icon: '/app-icons/kapau99-admin-192.png' });
                    } catch (e) {}
                },

                playChime() {
                    if (!this.soundEnabled) return;
                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return;
                        const ctx = new AudioCtx();
                        const notes = [880, 1108.73, 1318.51];
                        notes.forEach((freq, i) => {
                            const osc = ctx.createOscillator();
                            const gain = ctx.createGain();
                            osc.type = 'triangle';
                            osc.frequency.setValueAtTime(freq, ctx.currentTime + i * 0.13);
                            gain.gain.setValueAtTime(0.001, ctx.currentTime + i * 0.13);
                            gain.gain.exponentialRampToValueAtTime(0.18, ctx.currentTime + i * 0.13 + 0.02);
                            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.13 + 0.42);
                            osc.connect(gain);
                            gain.connect(ctx.destination);
                            osc.start(ctx.currentTime + i * 0.13);
                            osc.stop(ctx.currentTime + i * 0.13 + 0.45);
                        });
                    } catch (e) {}
                }
            };
        }
    </script>
</body>
</html>
