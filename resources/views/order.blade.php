<x-layouts.app
    title="Pesan & Checkout"
    metaDescription="Selesaikan pesanan KAPAU 99 dengan akun Google Anda — tersedia Ambil Sendiri, Makan di Tempat, dan Antar Pesanan Besar (min. 20 porsi)."
>
    <section class="pt-24 sm:pt-28 pb-24 bg-[#F6F4EF] min-h-screen">
        <div class="max-w-[1220px] mx-auto px-4 sm:px-8 lg:px-10 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-4 border-b border-garis">
                <div>
                    <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-grab hover:text-grab-hover mb-2">
                        &larr; Kembali ke Menu
                    </a>
                    <p class="eyebrow">Pemesanan Langsung</p>
                    <h1 class="font-serif text-4xl sm:text-5xl text-kopi leading-none mt-1">
                        Konfirmasi Pesanan
                    </h1>
                </div>
                <p class="text-xs sm:text-sm text-kopi-muted">
                    @auth
                        Lengkapi detail pengambilan atau pengantaran untuk memproses pesanan Anda.
                    @else
                        Masuk dengan akun Google untuk mencatat pesanan &amp; menerima nomor antrean dapur.
                    @endauth
                </p>
            </div>

            @if(session('status'))
                <div class="rounded-xl border border-grab-border bg-grab-soft px-4 py-3 text-sm text-grab-hover font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('auth_error'))
                <div class="rounded-xl border border-marun/30 bg-marun/6 px-4 py-3 text-sm text-marun">
                    {{ session('auth_error') }}
                </div>
            @endif

            <livewire:checkout-flow />
        </div>
    </section>
</x-layouts.app>
