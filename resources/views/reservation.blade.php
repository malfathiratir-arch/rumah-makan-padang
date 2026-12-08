<x-layouts.app
    title="Reservasi Meja"
    metaDescription="Pesan meja makan di KAPAU 99 melalui denah ruang makan 2D. Pilih tanggal, slot 1,5 jam, dan meja yang masih tersedia."
>
    <section class="page-header-offset bg-gading">
        <div class="max-w-[1340px] mx-auto px-5 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end pb-12 border-b border-garis">
                <div class="lg:col-span-7 space-y-2">
                    <p class="eyebrow">Ruang Makan</p>
                    <h1 class="font-serif text-5xl sm:text-6xl text-kopi leading-[1.03]">
                        Reservasi Meja
                    </h1>
                </div>
                <p class="lg:col-span-5 text-sm text-kopi-muted leading-relaxed lg:pb-1">
                    Ruang makan kami hanya menampung sedikit meja agar suasana tetap tenang. Pilih tanggal, sesi 1,5 jam, dan meja pada denah di bawah.
                </p>
            </div>

            <div class="pt-10">
                <livewire:table-reservation />
            </div>
        </div>
    </section>
</x-layouts.app>
