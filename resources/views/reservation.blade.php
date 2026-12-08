<x-layouts.app
    title="Reservasi Meja"
    metaDescription="Pesan meja makan di KAPAU 99 melalui denah ruang makan 2D. Pilih tanggal, slot 1,5 jam, dan meja yang masih tersedia."
>
    <section class="page-header-offset bg-gading">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
            <div class="max-w-3xl space-y-4 mb-12">
                <p class="eyebrow">Ruang Makan KAPAU 99</p>
                <h1 class="font-serif text-5xl sm:text-6xl text-kopi leading-[1.04]">
                    Pilih Meja Anda, Duduk Tanpa Menunggu.
                </h1>
                <p class="text-[15px] text-kopi-muted leading-relaxed">
                    Ruang makan kami dirancang tenang dan lapang dengan jumlah meja terbatas. Tentukan waktu kedatangan lalu pilih meja yang tersedia pada denah di bawah ini.
                </p>
            </div>

            <livewire:table-reservation />
        </div>
    </section>
</x-layouts.app>
