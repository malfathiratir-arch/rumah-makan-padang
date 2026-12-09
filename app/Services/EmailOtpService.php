<?php

namespace App\Services;

use App\Mail\VerificationOtpMail;
use App\Models\EmailOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailOtpService
{
    public const RESEND_COOLDOWN_SECONDS = 60;

    public const MAX_ATTEMPTS = 5;

    public static function isMailjetConfigured(): bool
    {
        return filled(config('services.mailjet.api_key'))
            && filled(config('services.mailjet.secret_key'))
            && filled(config('mail.from.address'))
            && config('mail.from.address') !== 'hello@example.com';
    }

    public static function isGasMailConfigured(): bool
    {
        return filled(config('services.gas_mail.url'))
            && filled(config('services.gas_mail.secret'));
    }

    public static function isBrevoConfigured(): bool
    {
        return filled(config('services.brevo.api_key'))
            && filled(config('mail.from.address'))
            && config('mail.from.address') !== 'hello@example.com';
    }

    public static function isLiveMailerConfigured(): bool
    {
        if (self::isMailjetConfigured() || self::isGasMailConfigured() || self::isBrevoConfigured()) {
            return true;
        }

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
            if (self::isGasMailConfigured()) {
                // Prioritas #1: Dikirim langsung dari server Google (SPF/DKIM/DMARC PASS -> masuk Kotak Masuk Utama, bukan Spam)
                $this->sendViaGasWebhook($normalized, $recipientName, $code, $purpose, $expiresMinutes);
            } elseif (self::isMailjetConfigured()) {
                $this->sendViaMailjetApi($normalized, $recipientName, $code, $purpose, $expiresMinutes);
            } elseif (self::isBrevoConfigured()) {
                $this->sendViaBrevoApi($normalized, $recipientName, $code, $purpose, $expiresMinutes);
            } elseif (! $mailerLive && (string) config('mail.default') === 'smtp') {
                // Hindari timeout SMTP jika kredensial SMTP belum diisi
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
                'message' => 'Gagal mengirim kode ke Gmail Anda. Periksa pengaturan email server atau coba beberapa saat lagi.',
            ];
        }

        return [
            'ok' => true,
            'mailer_live' => $mailerLive,
            'dev_code' => (! $mailerLive && app()->environment('local')) ? $code : null,
            'message' => $mailerLive
                ? "Kode verifikasi 6 digit telah dikirim ke {$normalized}. Periksa Kotak Masuk atau folder Spam Gmail Anda."
                : "Kode verifikasi telah dibuat untuk {$normalized}. (Pengiriman email otomatis belum diaktifkan di server.)",
        ];
    }

    private function sendViaMailjetApi(
        string $toEmail,
        string $recipientName,
        string $code,
        string $purpose,
        int $expiresMinutes
    ): void {
        $subject = $purpose === EmailOtp::PURPOSE_RESET_PASSWORD
            ? "Kode Reset Kata Sandi KAPAU 99: {$code}"
            : "Kode Verifikasi Akun KAPAU 99: {$code}";

        $html = view('emails.verification-otp', [
            'recipientName' => $recipientName,
            'code' => $code,
            'purpose' => $purpose,
            'expiresMinutes' => $expiresMinutes,
        ])->render();

        $http = Http::timeout(15)
            ->withBasicAuth(
                (string) config('services.mailjet.api_key'),
                (string) config('services.mailjet.secret_key')
            )
            ->acceptJson()
            ->asJson();

        if (PHP_OS_FAMILY === 'Windows' && ini_get('curl.cainfo') === '' && is_file('C:\\laragon\\etc\\ssl\\cacert.pem')) {
            $http = $http->withOptions(['verify' => 'C:\\laragon\\etc\\ssl\\cacert.pem']);
        }

        $response = $http->post('https://api.mailjet.com/v3.1/send', [
            'Messages' => [
                [
                    'From' => [
                        'Email' => (string) config('mail.from.address'),
                        'Name' => (string) config('mail.from.name', 'KAPAU 99'),
                    ],
                    'To' => [
                        [
                            'Email' => $toEmail,
                            'Name' => $recipientName,
                        ],
                    ],
                    'Subject' => $subject,
                    'TextPart' => "Kode verifikasi KAPAU 99 Anda: {$code} (berlaku {$expiresMinutes} menit).",
                    'HTMLPart' => $html,
                ],
            ],
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Mailjet API error '.$response->status().': '.mb_substr($response->body(), 0, 250));
        }

        $status = (string) ($response->json('Messages.0.Status') ?? '');
        if ($status !== 'success') {
            throw new \RuntimeException('Mailjet delivery rejected: '.mb_substr($response->body(), 0, 250));
        }
    }

    private function sendViaGasWebhook(
        string $toEmail,
        string $recipientName,
        string $code,
        string $purpose,
        int $expiresMinutes
    ): void {
        $subject = $purpose === EmailOtp::PURPOSE_RESET_PASSWORD
            ? "Kode Reset Kata Sandi KAPAU 99: {$code}"
            : "Kode Verifikasi Akun KAPAU 99: {$code}";

        $html = view('emails.verification-otp', [
            'recipientName' => $recipientName,
            'code' => $code,
            'purpose' => $purpose,
            'expiresMinutes' => $expiresMinutes,
        ])->render();

        $http = Http::timeout(20)->acceptJson()->asJson();

        if (PHP_OS_FAMILY === 'Windows' && ini_get('curl.cainfo') === '' && is_file('C:\\laragon\\etc\\ssl\\cacert.pem')) {
            $http = $http->withOptions(['verify' => 'C:\\laragon\\etc\\ssl\\cacert.pem']);
        }

        $response = $http->post((string) config('services.gas_mail.url'), [
            'secret' => (string) config('services.gas_mail.secret'),
            'to' => $toEmail,
            'subject' => $subject,
            'html' => $html,
            'from_name' => (string) config('mail.from.name', 'KAPAU 99'),
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException('GAS Mail Webhook HTTP error '.$response->status());
        }

        $json = $response->json();
        if (! is_array($json) || ($json['ok'] ?? false) !== true) {
            throw new \RuntimeException('GAS Mail Webhook rejected request: '.mb_substr($response->body(), 0, 200));
        }
    }

    private function sendViaBrevoApi(
        string $toEmail,
        string $recipientName,
        string $code,
        string $purpose,
        int $expiresMinutes
    ): void {
        $subject = $purpose === EmailOtp::PURPOSE_RESET_PASSWORD
            ? "Kode Reset Kata Sandi KAPAU 99: {$code}"
            : "Kode Verifikasi Akun KAPAU 99: {$code}";

        $html = view('emails.verification-otp', [
            'recipientName' => $recipientName,
            'code' => $code,
            'purpose' => $purpose,
            'expiresMinutes' => $expiresMinutes,
        ])->render();

        $http = Http::timeout(12)->withHeaders([
            'api-key' => (string) config('services.brevo.api_key'),
            'accept' => 'application/json',
            'content-type' => 'application/json',
        ]);

        if (PHP_OS_FAMILY === 'Windows' && ini_get('curl.cainfo') === '' && is_file('C:\\laragon\\etc\\ssl\\cacert.pem')) {
            $http = $http->withOptions(['verify' => 'C:\\laragon\\etc\\ssl\\cacert.pem']);
        }

        $response = $http->post('https://api.brevo.com/v3/smtp/email', [
            'sender' => [
                'name' => (string) config('mail.from.name', 'KAPAU 99'),
                'email' => (string) config('mail.from.address'),
            ],
            'to' => [
                [
                    'email' => $toEmail,
                    'name' => $recipientName,
                ],
            ],
            'subject' => $subject,
            'htmlContent' => $html,
        ]);

        if (! $response->successful()) {
            throw new \RuntimeException('Brevo API error '.$response->status().': '.$response->body());
        }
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
