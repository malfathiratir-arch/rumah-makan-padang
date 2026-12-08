<x-layouts.app
    title="Daftar Menu"
    metaDescription="Daftar menu lengkap KAPAU 99: Rendang Daging Kapau, Dendeng Batokok Lado Mudo, Gulai Tunjang, Gulai Tambusu, Ayam Pop, Gulai Kepala Ikan, dan Teh Talua."
>
    <section class="page-header-offset bg-gading">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="max-w-3xl space-y-4 mb-12">
                <p class="eyebrow">Daftar Sajian Dapur</p>
                <h1 class="font-serif text-5xl sm:text-6xl text-kopi leading-[1.04]">
                    Dimasak Setiap Pagi, Disendok Hangat dari Kuali.
                </h1>
                <p class="text-[15px] text-kopi-muted leading-relaxed">
                    Pilih hidangan langsung ke keranjang untuk diambil di tempat atau disantap di ruang makan kami. Pengantaran khusus pesanan besar mulai {{ $settingsService->deliveryMinPortions() }} porsi atau {{ $settingsService->formattedDeliveryMinAmount() }}.
                </p>
            </div>

            <livewire:menu-browser />
        </div>
    </section>
</x-layouts.app>
