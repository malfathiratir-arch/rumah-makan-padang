<x-layouts.app
    title="Daftar Menu"
    metaDescription="Daftar menu lengkap KAPAU 99: Rendang Daging Kapau, Dendeng Batokok Lado Mudo, Gulai Tunjang, Gulai Tambusu, Ayam Pop, Gulai Kepala Ikan, dan Teh Talua."
>
    <section class="page-header-offset bg-gading">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end pb-12 border-b border-garis">
                <div class="lg:col-span-7 space-y-2">
                    <p class="eyebrow">Daftar Sajian</p>
                    <h1 class="font-serif text-5xl sm:text-6xl text-kopi leading-[1.03]">
                        Menu Harian KAPAU 99
                    </h1>
                </div>
                <p class="lg:col-span-5 text-sm text-kopi-muted leading-relaxed lg:pb-1">
                    Seluruh lauk dimasak segar setiap pagi. Tersedia untuk makan di tempat dan ambil di tempat; pengantaran khusus pesanan besar mulai {{ $settingsService->deliveryMinPortions() }} porsi atau {{ $settingsService->formattedDeliveryMinAmount() }}.
                </p>
            </div>

            <div class="pt-8">
                <livewire:menu-browser />
            </div>
        </div>
    </section>
</x-layouts.app>
