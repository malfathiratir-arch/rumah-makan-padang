<?php

namespace App\Services;

use App\Mail\VerificationOtpMail;
use App\Models\EmailOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailOtpService
{
    public const RESEND_COOLDOWN_SECONDS = 60;

    public const MAX_ATTEMPTS = 5;

    public static function isLiveMailerConfigured(): bool
    {
        $driver = (string) config('mail.default', 'log');

        if (in_array($driver, ['log', 'array', ''], true)) {
            return false;
        }

        if ($driver === 'smtp') {
            return filled(config('mail.mailers.smtp.host'))
                && filled(config('mail.mailers.smtp.username'))
                && filled(config('mail.mailers.smtp.password'));
        }

        return true;
    }

    public function remainingCooldown(string $email, string $purpose): int
    {
        $normalized = strtolower(trim($email));
        $latest = EmailOtp::query()
            ->where('email', $normalized)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $latest) {
            return 0;
        }

        $elapsed = (int) $latest->created_at->diffInSeconds(now(), false);

        return max(0, self::RESEND_COOLDOWN_SECONDS - $elapsed);
    }

    /**
     * @return array{ok: bool, message: string, cooldown?: int, mailer_live?: bool, dev_code?: string|null}
     */
    public function issueAndSend(string $email, string $purpose, string $recipientName, bool $respectCooldown = true): array
    {
        $normalized = strtolower(trim($email));

        if ($respectCooldown) {
            $wait = $this->remainingCooldown($normalized, $purpose);
            if ($wait > 0) {
                return [
                    'ok' => false,
                    'cooldown' => $wait,
                    'message' => "Tunggu {$wait} detik sebelum meminta kode verifikasi baru.",
                ];
            }
        }

        $expiresMinutes = $purpose === EmailOtp::PURPOSE_RESET_PASSWORD ? 15 : 10;
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Nonaktifkan OTP sebelumnya yang belum dipakai untuk tujuan yang sama
        EmailOtp::query()
            ->where('email', $normalized)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $otp = EmailOtp::query()->create([
            'email' => $normalized,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'attempts' => 0,
            'expires_at' => now()->addMinutes($expiresMinutes),
        ]);

        $mailerLive = self::isLiveMailerConfigured();
        $mailable = new VerificationOtpMail($recipientName, $code, $purpose, $expiresMinutes);

        try {
            if (! $mailerLive && (string) config('mail.default') === 'smtp') {
                // Hindari timeout SMTP jika MAIL_USERNAME / MAIL_PASSWORD belum diisi di server
                Mail::mailer('log')->to($normalized)->send($mailable);
            } else {
                Mail::to($normalized)->send($mailable);
            }
        } catch (\Throwable $e) {
            $otp->delete();
            Log::error('Gagal mengirim email OTP KAPAU 99: '.$e->getMessage(), [
                'email' => $normalized,
                'purpose' => $purpose,
            ]);

            return [
                'ok' => false,
                'mailer_live' => $mailerLive,
                'message' => 'Gagal mengirim kode ke Gmail Anda. Pastikan pengaturan SMTP Gmail server sudah aktif atau coba beberapa saat lagi.',
            ];
        }

        return [
            'ok' => true,
            'mailer_live' => $mailerLive,
            'dev_code' => (! $mailerLive && app()->environment('local')) ? $code : null,
            'message' => $mailerLive
                ? "Kode verifikasi 6 digit telah dikirim ke {$normalized}. Periksa Kotak Masuk atau folder Spam Gmail Anda."
                : "Kode verifikasi telah dibuat untuk {$normalized}. (Pengiriman SMTP Gmail belum diaktifkan di server.)",
        ];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function verify(string $email, string $purpose, string $code): array
    {
        $normalized = strtolower(trim($email));
        $cleanCode = preg_replace('/\D+/', '', $code) ?? '';

        $otp = EmailOtp::query()
            ->where('email', $normalized)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otp || $otp->expires_at->isPast()) {
            return [
                'ok' => false,
                'message' => 'Kode verifikasi sudah kedaluwarsa atau belum diminta. Silakan kirim ulang kode baru.',
            ];
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            return [
                'ok' => false,
                'message' => 'Terlalu banyak percobaan salah. Silakan tekan "Kirim Ulang Kode" untuk mendapatkan kode baru.',
            ];
        }

        if (strlen($cleanCode) !== 6 || ! Hash::check($cleanCode, $otp->code_hash)) {
            $otp->increment('attempts');

            return [
                'ok' => false,
                'message' => 'Kode 6 digit tidak sesuai. Periksa kembali angka di email Gmail Anda.',
            ];
        }

        $otp->forceFill(['used_at' => now()])->save();

        return [
            'ok' => true,
            'message' => 'Verifikasi berhasil.',
        ];
    }
}
