<x-layouts.app
    title="Pesan Menu — KAPAU 99"
    metaDescription="Pesan hidangan KAPAU 99 dengan mudah: Rendang Daging Kapau, Dendeng Batokok Lado Mudo, Gulai Tunjang, Gulai Tambusu, Ayam Pop, Gulai Kepala Ikan, dan Teh Talua."
>
    <section class="pt-20 sm:pt-24 pb-24 bg-[#F6F4EF] min-h-screen">
        <!-- Sampul Merchant Bergaya GrabFood -->
        <div class="relative h-44 sm:h-56 w-full overflow-hidden bg-gelap">
            <img
                src="{{ asset('images/hero.webp') }}"
                alt="Hidangan khas Nagari Kapau di KAPAU 99"
                class="w-full h-full object-cover object-center opacity-90"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-gelap/75 via-gelap/25 to-gelap/10"></div>
        </div>

        <div class="max-w-[1340px] mx-auto px-4 sm:px-8 lg:px-12 -mt-16 sm:-mt-20 relative">
            <livewire:menu-browser />
        </div>
    </section>
</x-layouts.app>
