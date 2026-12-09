@props([
    'title' => null,
    'metaDescription' => null,
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' — KAPAU 99' : 'KAPAU 99 — Rumah Makan Kapau, Puncak Cisarua' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'KAPAU 99 menyajikan masakan Nagari Kapau, Bukittinggi. Rendang delapan jam, gulai tambusu, dendeng batokok lado mudo, dan teh talua.' }}">
    <meta name="theme-color" content="#6E1F1F">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="KAPAU 99">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('app-icons/kapau99-192.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="KAPAU 99">
    <meta property="og:title" content="{{ $title ? $title.' — KAPAU 99' : 'KAPAU 99 — Masakan Nagari Kapau' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Rendang dimasak delapan jam. Tidak ada jalan pintas.' }}">
    <meta property="og:image" content="{{ asset('images/hero.webp') }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('head')
</head>
<body class="min-h-screen bg-gading text-kopi">
    <x-navbar />

    <main>
        {{ $slot }}
    </main>

    <x-footer />

    <livewire:cart-drawer />

    <!-- Toast Editorial Ringkas -->
    <div
        x-data="{
            toasts: [],
            add(message) {
                const id = Date.now() + Math.random();
                this.toasts.push({ id, message });
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 3000);
            }
        }"
        x-on:notify.window="add($event.detail.message ?? $event.detail[0]?.message ?? 'Diperbarui')"
        class="fixed top-24 right-5 sm:right-8 z-50 flex flex-col gap-2 max-w-sm pointer-events-none"
        aria-live="polite"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="pointer-events-auto bg-gelap text-gading px-5 py-3 text-xs tracking-[0.04em] border border-gading/15"
            >
                <span x-text="toast.message"></span>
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
    </script>
    @auth
        @if(! auth()->user()->is_admin)
            <script>
                (function () {
                    const STORAGE_KEY = 'k99_customer_order_statuses';
                    let known = {};
                    try { known = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}') || {}; } catch (e) { known = {}; }

                    async function pollCustomerOrders() {
                        try {
                            const res = await fetch('{{ route('api.customer.orders.poll') }}', {
                                credentials: 'same-origin',
                                headers: { 'Accept': 'application/json' }
                            });
                            if (!res.ok) return;
                            const data = await res.json();
                            if (!data || !Array.isArray(data.orders)) return;

                            let changed = false;
                            for (const order of data.orders) {
                                const prev = known[order.id];
                                if (prev && prev !== order.status) {
                                    const title = 'Status Pesanan ' + order.order_number;
                                    const body = 'Pesanan Anda kini berstatus: ' + order.status_label + ' (' + order.formatted_total + ').';
                                    window.dispatchEvent(new CustomEvent('notify', { detail: { message: title + ' — ' + order.status_label } }));
                                    if (window.KapauCustomerBridge && typeof window.KapauCustomerBridge.notifyStatus === 'function') {
                                        window.KapauCustomerBridge.notifyStatus(String(order.id), title, body, '/pesan');
                                    } else if ('Notification' in window && Notification.permission === 'granted') {
                                        new Notification(title, { body, icon: '/app-icons/kapau99-192.png' });
                                    }
                                    changed = true;
                                }
                                if (known[order.id] !== order.status) {
                                    known[order.id] = order.status;
                                    changed = true;
                                }
                            }
                            if (changed) {
                                try { localStorage.setItem(STORAGE_KEY, JSON.stringify(known)); } catch (e) {}
                            }
                        } catch (e) {}
                    }

                    pollCustomerOrders();
                    setInterval(pollCustomerOrders, 20000);
                })();
            </script>
        @endif
    @endauth
    @stack('scripts')
</body>
</html>
