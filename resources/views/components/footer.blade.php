<footer class="bg-gelap-deep text-gading border-t border-champagne/30">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-20">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-14 border-b border-champagne/20">
            <div class="md:col-span-5 space-y-5">
                <x-brand-mark light />
                <p class="text-sm text-gading/72 leading-relaxed max-w-md">
                    Masakan Nagari Kapau yang dimasak dengan kesabaran penuh. Santan perasan pertama, cabai giling batu, dan lauk yang disendok langsung dari kuali hangat.
                </p>
                <p class="text-xs uppercase tracking-[0.22em] text-champagne">
                    Buka {{ $siteSettings['opening_days'] ?? 'Setiap Hari' }} · {{ $settingsService->openingHoursDisplay() }}
                </p>
            </div>

            <div class="md:col-span-3 space-y-4">
                <p class="text-[11px] uppercase tracking-[0.26em] text-champagne">Navigasi</p>
                <ul class="space-y-3 text-sm text-gading/75">
                    <li><a href="{{ route('home') }}" class="hover:text-champagne transition-colors">Beranda</a></li>
                    <li><a href="{{ route('menu.index') }}" class="hover:text-champagne transition-colors">Daftar Menu</a></li>
                    <li><a href="{{ route('order.index') }}" class="hover:text-champagne transition-colors">Pesan & Ambil</a></li>
                    <li><a href="{{ route('reservation.index') }}" class="hover:text-champagne transition-colors">Reservasi Meja</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-4">
                <p class="text-[11px] uppercase tracking-[0.26em] text-champagne">Rumah Makan</p>
                <p class="text-sm text-gading/75 leading-relaxed">
                    {{ $siteSettings['address'] }}
                </p>
                <div class="space-y-1 text-sm text-gading/75 tabular-nums">
                    <p>Telepon: <span class="text-gading">{{ $siteSettings['phone_display'] }}</span></p>
                    <p>
                        WhatsApp:
                        <a href="https://wa.me/{{ $settingsService->whatsappNumber() }}" target="_blank" rel="noopener" class="text-champagne hover:underline">
                            +{{ $settingsService->whatsappNumber() }}
                        </a>
                    </p>
                </div>
                <p class="text-xs text-gading/55 leading-relaxed pt-1">
                    Pengantaran khusus pesanan besar (min. {{ $settingsService->deliveryMinPortions() }} porsi atau {{ $settingsService->formattedDeliveryMinAmount() }}).
                </p>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs text-gading/50">
            <p>&copy; {{ date('Y') }} KAPAU 99 — Nasi Padang Premium. Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.login') }}" class="hover:text-champagne transition-colors">Panel Pengelola</a>
            </div>
        </div>
    </div>
</footer>
