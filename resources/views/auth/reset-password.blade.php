<x-layouts.app
    title="Reset Kata Sandi"
    metaDescription="Masukkan kode verifikasi 6 digit dari Gmail dan buat kata sandi baru akun KAPAU 99 Anda."
>
    <section class="pt-24 sm:pt-28 pb-20 bg-[#F6F4EF] min-h-screen flex items-center">
        <div class="max-w-[540px] mx-auto w-full px-4 sm:px-6">
            <div class="bg-white rounded-3xl border border-garis shadow-xs p-6 sm:p-10 space-y-6" x-data="{ wait: {{ (int) $cooldown }} }" x-init="if (wait > 0) { const t = setInterval(() => { wait--; if (wait <= 0) clearInterval(t); }, 1000); }">
                <!-- Indikator 2 Langkah -->
                <div class="flex items-center justify-center gap-3 text-[11px] font-semibold">
                    <span class="inline-flex items-center gap-1.5 text-grab">
                        <span class="w-5 h-5 rounded-full bg-grab text-white inline-flex items-center justify-center text-[10px]">&#10003;</span>
                        1. Kirim Kode
                    </span>
                    <span class="w-8 h-px bg-grab"></span>
                    <span class="inline-flex items-center gap-1.5 text-kopi">
                        <span class="w-5 h-5 rounded-full bg-kopi text-gading inline-flex items-center justify-center text-[10px]">2</span>
                        2. Verifikasi &amp; Sandi Baru
                    </span>
                </div>

                <div class="text-center space-y-2 border-b border-garis pb-5">
                    <p class="text-[11px] uppercase tracking-[0.22em] text-grab font-semibold">Langkah 2 dari 2</p>
                    <h1 class="font-serif text-3xl sm:text-4xl text-kopi leading-tight">
                        Atur Kata Sandi Baru
                    </h1>
                    <p class="text-xs sm:text-sm text-kopi-muted leading-relaxed">
                        Masukkan kode verifikasi 6 digit yang kami kirim ke <strong class="text-kopi">{{ $email }}</strong>, lalu buat kata sandi baru Anda.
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

                @if(session('dev_otp_code') && app()->environment('local'))
                    <div class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-xs text-amber-900">
                        <strong>Mode Lokal (MAIL_MAILER=log):</strong> Kode reset percobaan Anda adalah <strong class="font-mono text-sm tracking-widest">{{ session('dev_otp_code') }}</strong>.
                    </div>
                @elseif(! $mailerLive && ! app()->environment('local'))
                    <div class="rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-xs text-amber-900 leading-relaxed">
                        Pengiriman email otomatis ke Gmail sedang disiapkan oleh pengelola (SMTP Gmail). Anda tetap bisa menggunakan tombol <strong>Masuk dengan Google</strong> di halaman Masuk.
                    </div>
                @endif

                <form method="POST" action="{{ route('password.reset.submit') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div>
                        <label for="reset_code" class="block text-xs font-semibold text-kopi mb-1.5">Kode Verifikasi 6 Digit dari Gmail</label>
                        <input
                            id="reset_code"
                            type="text"
                            name="code"
                            value="{{ old('code') }}"
                            inputmode="numeric"
                            pattern="[0-9]{6}"
                            maxlength="6"
                            autocomplete="one-time-code"
                            required
                            autofocus
                            placeholder="000000"
                            class="w-full text-center font-mono text-2xl font-bold tracking-[0.45em] pl-[0.45em] py-3.5 rounded-2xl border-2 border-garis bg-[#FAF8F4] text-kopi focus:outline-none focus:border-grab focus:bg-white transition-colors"
                        >
                        @error('code')
                            <p class="text-xs text-marun mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="block text-xs font-semibold text-kopi mb-1.5">Kata Sandi Baru</label>
                        <input
                            id="new_password"
                            type="password"
                            name="password"
                            required
                            minlength="6"
                            placeholder="Minimal 6 karakter"
                            class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                        >
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-semibold text-kopi mb-1.5">Ulangi Kata Sandi Baru</label>
                        <input
                            id="new_password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            minlength="6"
                            placeholder="Ulangi kata sandi baru"
                            class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"
                        >
                        @error('password')
                            <p class="text-xs text-marun mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-grab w-full cursor-pointer mt-2">
                        Simpan Kata Sandi Baru
                    </button>
                </form>

                <div class="pt-4 border-t border-garis flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                    <form method="POST" action="{{ route('password.resend-otp') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <button
                            type="submit"
                            :disabled="wait > 0"
                            class="font-semibold text-grab hover:text-grab-hover disabled:text-kopi-dim disabled:cursor-not-allowed cursor-pointer"
                        >
                            <span x-show="wait <= 0">Kirim Ulang Kode ke Gmail</span>
                            <span x-show="wait > 0" x-cloak class="tabular-nums">Kirim ulang dalam <span x-text="wait"></span> dtk</span>
                        </button>
                    </form>

                    <a href="{{ route('password.forgot') }}" class="text-kopi-dim hover:text-kopi">
                        Ganti alamat email
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
