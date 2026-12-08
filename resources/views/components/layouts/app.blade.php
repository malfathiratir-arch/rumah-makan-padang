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

    <title>{{ $title ? $title.' — KAPAU 99' : 'KAPAU 99 — Nasi Padang Premium dari Dapur Kapau, Bukittinggi' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'KAPAU 99 menyajikan masakan Minang dan Nasi Kapau kelas atas. Rendang dimasak delapan jam, gulai tunjang, dendeng batokok lado mudo, dan teh talua asli Minang.' }}">
    <meta name="theme-color" content="#FAF7F2">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="KAPAU 99">
    <meta property="og:title" content="{{ $title ? $title.' — KAPAU 99' : 'KAPAU 99 — Nasi Padang Premium' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Rendang dimasak delapan jam. Tidak ada jalan pintas. Pesan ambil di tempat atau reservasi meja di KAPAU 99.' }}">
    <meta property="og:image" content="{{ asset('images/hero.webp') }}">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Tipografi Editorial: Cormorant Garamond & Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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

    <!-- Drawer Keranjang Global Livewire 3 -->
    <livewire:cart-drawer />

    <!-- Toast Notifikasi Ringan -->
    <div
        x-data="{
            toasts: [],
            add(message) {
                const id = Date.now() + Math.random();
                this.toasts.push({ id, message });
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 3200);
            }
        }"
        x-on:notify.window="add($event.detail.message ?? $event.detail[0]?.message ?? 'Berhasil diperbarui')"
        class="fixed top-24 right-5 sm:right-6 z-50 flex flex-col gap-2.5 max-w-sm pointer-events-none"
        aria-live="polite"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 translate-y-2"
                class="pointer-events-auto bg-white border border-champagne/55 rounded-lg px-5 py-3.5 text-sm text-kopi shadow-[0_14px_34px_-12px_rgba(43,33,24,0.22)] flex items-center gap-3"
            >
                <span class="w-1.5 h-1.5 rounded-full bg-marun shrink-0"></span>
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
