<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Pengelola — KAPAU 99</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gading text-kopi antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Sisi Kiri: Fotografi Ruang Makan Penuh (Desktop) -->
        <aside class="hidden lg:flex lg:col-span-7 relative bg-gelap overflow-hidden flex-col justify-between p-12 border-r border-garis">
            <img
                src="{{ asset('images/gallery/interior.webp') }}"
                alt="Ruang makan KAPAU 99"
                class="absolute inset-0 w-full h-full object-cover opacity-85"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-gelap/70 via-gelap/15 to-gelap/30"></div>

            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-block">
                    <x-brand-mark light />
                </a>
            </div>

            <div class="relative z-10 max-w-md space-y-3 text-gading">
                <p class="text-[11px] uppercase tracking-[0.26em] text-gading/75">Buku Operasional Harian</p>
                <p class="font-serif italic text-3xl leading-snug text-gading">
                    Kelola dapur, hidangan tambusu hingga rendang, serta jadwal meja tamu dalam satu catatan tenang.
                </p>
            </div>
        </aside>

        <!-- Sisi Kanan: Lembar Masuk Editorial Tanpa Kotak Melayang -->
        <main class="lg:col-span-5 flex flex-col justify-between px-6 sm:px-12 lg:px-16 py-10 lg:py-14 bg-gading">
            <div class="flex items-center justify-between lg:justify-end">
                <a href="{{ route('home') }}" class="lg:hidden">
                    <x-brand-mark compact />
                </a>
                <a href="{{ route('home') }}" class="text-[11px] uppercase tracking-[0.2em] text-kopi-dim hover:text-kopi transition-colors">
                    &larr; Beranda
                </a>
            </div>

            <div class="w-full max-w-sm mx-auto my-auto py-12 space-y-10">
                <header class="space-y-3 border-b border-garis pb-7">
                    <p class="eyebrow">Akses Pengelola</p>
                    <h1 class="font-serif text-4xl sm:text-[2.75rem] text-kopi leading-[1.05]">
                        Masuk ke Buku<br>Operasional
                    </h1>
                    <p class="text-sm text-kopi-muted leading-relaxed">
                        Gunakan akun staf KAPAU 99 untuk memperbarui pesanan, menu, dan reservasi meja.
                    </p>
                </header>

                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-7">
                    @csrf

                    @if(session('status'))
                        <div class="border-l-2 border-l-champagne border-y border-r border-garis bg-kertas px-4 py-3 text-xs text-kopi">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="border-l-2 border-l-marun border-y border-r border-marun/30 bg-marun/6 px-4 py-3 text-xs text-marun">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="space-y-5">
                        <div>
                            <label for="email" class="block text-[11px] uppercase tracking-[0.22em] text-kopi-dim mb-2">Alamat Email</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                placeholder="admin@kapau99.test"
                                class="input-editorial"
                            >
                            @error('email') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-[11px] uppercase tracking-[0.22em] text-kopi-dim mb-2">Kata Sandi</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                placeholder="Masukkan kata sandi"
                                class="input-editorial"
                            >
                            @error('password') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <label class="inline-flex items-center gap-2.5 text-xs text-kopi-muted cursor-pointer pt-1">
                            <input type="checkbox" name="remember" class="accent-kopi">
                            <span>Tetap masuk di peramban ini</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-ink w-full cursor-pointer">
                        Masuk Pengelola
                    </button>
                </form>
            </div>

            <footer class="pt-6 border-t border-garis flex items-center justify-between text-[11px] text-kopi-dim">
                <span>KAPAU 99 · Cisarua, Bogor</span>
                <span>Akses Internal</span>
            </footer>
        </main>
    </div>
</body>
</html>
