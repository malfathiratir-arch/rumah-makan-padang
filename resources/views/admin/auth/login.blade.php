<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Pengelola — KAPAU 99</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gading text-kopi flex items-center justify-center p-5">
    <div class="w-full max-w-md space-y-8">
        <div class="text-center space-y-4">
            <a href="{{ route('home') }}" class="inline-block">
                <x-brand-mark />
            </a>
            <div class="pt-2">
                <p class="eyebrow">Akses Terbatas</p>
                <h1 class="font-serif text-4xl text-kopi mt-1">Panel Pengelola</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="card-luxury p-8 space-y-6">
            @csrf

            @if(session('status'))
                <div class="rounded-lg border border-champagne/60 bg-gading px-4 py-3 text-xs text-kopi">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-lg border border-marun/40 bg-marun/8 px-4 py-3 text-xs text-marun">
                    {{ session('error') }}
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@kapau99.test" class="input-editorial">
                    @error('email') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">Kata Sandi</label>
                    <input id="password" type="password" name="password" required placeholder="Masukkan kata sandi" class="input-editorial">
                    @error('password') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                </div>

                <label class="inline-flex items-center gap-2.5 text-xs text-kopi-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="accent-marun">
                    <span>Tetap masuk di peramban ini</span>
                </label>
            </div>

            <button type="submit" class="btn-primary w-full cursor-pointer">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs uppercase tracking-[0.2em] text-kopi-dim hover:text-marun transition-colors">
                &larr; Kembali ke Beranda KAPAU 99
            </a>
        </div>
    </div>
</body>
</html>
