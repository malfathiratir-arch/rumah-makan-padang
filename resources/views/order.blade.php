<x-layouts.app
    title="Pesan & Keranjang"
    metaDescription="Pesan masakan KAPAU 99 untuk diambil di tempat, makan di tempat, atau pengantaran khusus pesanan besar (min. 20 porsi)."
>
    <section class="page-header-offset bg-gading">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="max-w-3xl space-y-4 mb-12">
                <p class="eyebrow">Pemesanan Langsung</p>
                <h1 class="font-serif text-5xl sm:text-6xl text-kopi leading-[1.04]">
                    Siap Disendok Tepat Saat Anda Tiba.
                </h1>
                <p class="text-[15px] text-kopi-muted leading-relaxed">
                    Untuk menjaga kualitas kuah dan kehangatan lauk, pesanan harian dilayani secara Ambil di Tempat atau Makan di Tempat. Pengantaran khusus pesanan besar mulai {{ $settingsService->deliveryMinPortions() }} porsi atau {{ $settingsService->formattedDeliveryMinAmount() }}.
                </p>
            </div>

            <livewire:checkout-flow />
        </div>
    </section>
</x-layouts.app>
