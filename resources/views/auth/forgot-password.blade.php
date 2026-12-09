<x-layouts.app
    title="Lupa Kata Sandi"
    metaDescription="Atur ulang kata sandi akun KAPAU 99 Anda melalui verifikasi kode 6 digit ke Gmail."
>
    <section class="pt-24 sm:pt-28 pb-20 bg-[#F6F4EF] min-h-screen flex items-center">
        <div class="max-w-[520px] mx-auto w-full px-4 sm:px-6">
            <div class="bg-white rounded-3xl border border-garis shadow-xs p-6 sm:p-10 space-y-6">
                <!-- Indikator 2 Langkah -->
                <div class="flex items-center justify-center gap-3 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5 text-kopi">
                        <span class="w-5 h-5 rounded-full bg-kopi text-gading inline-flex items-center justify-center text-[10px]">1</span>
                        1. Masukkan Gmail
                    </span>
                    <span class="w-8 h-px bg-garis"></span>
                    <span class="inline-flex items-center gap-1.5 text-kopi-dim">
                        <span class="w-5 h-5 rounded-full bg-[#F2EFE9] border border-garis text-kopi-dim inline-flex items-center justify-center text-[10px]">2</span>
                        2. Verifikasi &amp; Sandi Baru
                    </span>
                </div>

                <div class="text-center space-y-2 border-b border-garis pb-5">
                    <p class="text-[11px] uppercase tracking-[0.22em] text-grab font-semibold">Pemulihan Akun</p>
                    <h1 class="font-serif text-3xl sm:text-4xl text-kopi leading-tight">
                        Lupa Kata Sandi?
                    </h1>
                    <p class="text-xs sm:text-sm text-kopi-muted leading-relaxed">
                        Masukkan alamat email Gmail yang terdaftar. Kami akan mengirimkan kode verifikasi 6 digit untuk mengatur ulang kata sandi Anda.
                    </p>
                </div>

                @if(session('status'))
                    <div class="rounded-xl border border-grab-border bg-grab-soft px-4 py-3 text-xs sm:text-sm text-grab-hover font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if(session('auth_error'))
                    <div class="rounded-xl border border-marun/30 bg-marun/8 px-4 py-3 text-xs sm:text-sm text-marun">
                        {{ session('auth_error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.send-otp') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="forgot_email" class="block text-xs font-semibold text-kopi mb-1.5">Alamat Email / Gmail Terdaftar</label>
                        <input
                            id="forgot_email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@gmail.com"
                            class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-3 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                        >
                        @error('email')
                            <p class="text-xs text-marun mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-grab w-full cursor-pointer">
                        Kirim Kode Verifikasi ke Gmail
                    </button>
                </form>

                <div class="pt-4 border-t border-garis text-center">
                    <a href="{{ route('customer.login') }}" class="text-xs font-semibold text-kopi-muted hover:text-grab transition-colors">
                        &larr; Kembali ke Halaman Masuk
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
