<footer class="bg-gelap-deep text-gading">
    <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12 py-16 sm:py-20">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-14 border-b border-gading/12">
            <div class="md:col-span-5 space-y-4">
                <x-brand-mark light />
                <p class="text-sm text-gading/65 leading-relaxed max-w-sm pt-2">
                    Masakan Nagari Kapau yang dimasak di kuali besar sejak pagi. Santan perasan pertama, sambal giling batu, tanpa jalan pintas.
                </p>
            </div>

            <div class="md:col-span-3 space-y-3 text-sm">
                <p class="text-[10px] uppercase tracking-[0.26em] text-gading/45">Halaman</p>
                <ul class="space-y-2.5 text-gading/75">
                    <li><a href="{{ route('home') }}" class="hover:text-gading transition-colors">Beranda</a></li>
                    <li><a href="{{ route('menu.index') }}" class="hover:text-gading transition-colors">Daftar Menu</a></li>
                    <li><a href="{{ route('order.index') }}" class="hover:text-gading transition-colors">Pesan</a></li>
                    <li><a href="{{ route('reservation.index') }}" class="hover:text-gading transition-colors">Reservasi Meja</a></li>
                    <li><a href="{{ route('apps.index') }}" class="hover:text-gading transition-colors">Unduh Aplikasi (.APK)</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3 text-sm text-gading/75">
                <p class="text-[10px] uppercase tracking-[0.26em] text-gading/45">Rumah Makan</p>
                <p class="leading-relaxed">{{ $siteSettings['address'] }}</p>
                <p class="tabular-nums text-gading/65">
                    {{ $siteSettings['opening_days'] ?? 'Setiap Hari' }}, {{ $settingsService->openingHoursDisplay() }}
                </p>
                <p class="tabular-nums">
                    {{ $siteSettings['phone_display'] }} ·
                    <a href="https://wa.me/{{ $settingsService->whatsappNumber() }}" target="_blank" rel="noopener" class="underline underline-offset-4 hover:text-gading">
                        WhatsApp
                    </a>
                </p>
            </div>
        </div>

        <div class="pt-7 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-[11px] text-gading/45">
            <p>&copy; {{ date('Y') }} KAPAU 99.</p>
            <a href="{{ route('admin.login') }}" class="hover:text-gading/80 transition-colors">Pengelola</a>
        </div>
    </div>
</footer>
