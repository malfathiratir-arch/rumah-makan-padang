<x-layouts.app
    title="Pesan & Ambil"
    metaDescription="Pesan masakan KAPAU 99 untuk diambil di tempat, makan di tempat, atau pengantaran khusus pesanan besar (min. 20 porsi)."
>
    <section class="page-header-offset bg-gading">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end pb-12 border-b border-garis">
                <div class="lg:col-span-7 space-y-2">
                    <p class="eyebrow">Pemesanan Langsung</p>
                    <h1 class="font-serif text-5xl sm:text-6xl text-kopi leading-[1.03]">
                        Siap Disendok Saat Anda Tiba.
                    </h1>
                </div>
                <p class="lg:col-span-5 text-sm text-kopi-muted leading-relaxed lg:pb-1">
                    Pesanan harian dilayani secara Ambil di Tempat atau Makan di Tempat. Pengantaran khusus pesanan besar mulai {{ $settingsService->deliveryMinPortions() }} porsi atau {{ $settingsService->formattedDeliveryMinAmount() }}.
                </p>
            </div>

            <div class="pt-10">
                <livewire:checkout-flow />
            </div>
        </div>
    </section>
</x-layouts.app>
