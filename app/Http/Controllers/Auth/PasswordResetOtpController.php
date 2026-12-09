<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailOtp;
use App\Models\User;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordResetOtpController extends Controller
{
    public function __construct(
        private readonly EmailOtpService $otpService
    ) {}

    public function showForgotForm(): View
    {
        return view('auth.forgot-password', [
            'mailerLive' => EmailOtpService::isLiveMailerConfigured(),
        ]);
    }

    public function sendResetCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Masukkan alamat email Gmail yang terdaftar.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            return back()
                ->withErrors(['email' => 'Email tersebut belum terdaftar di KAPAU 99. Silakan daftar akun baru terlebih dahulu.'])
                ->withInput();
        }

        $sent = $this->otpService->issueAndSend(
            $user->email,
            EmailOtp::PURPOSE_RESET_PASSWORD,
            $user->name,
            true
        );

        $request->session()->put('password_reset_email', $user->email);

        if (! $sent['ok'] && ! isset($sent['cooldown'])) {
            return back()->with('auth_error', $sent['message'])->withInput();
        }

        return redirect()->route('password.reset.form')
            ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
            ->with('dev_otp_code', $sent['dev_code'] ?? null);
    }

    public function showResetForm(Request $request): View|RedirectResponse
    {
        $email = strtolower(trim((string) $request->session()->get('password_reset_email', $request->old('email', ''))));

        if ($email === '') {
            return redirect()->route('password.forgot')
                ->with('auth_error', 'Masukkan alamat email Gmail Anda terlebih dahulu untuk menerima kode reset.');
        }

        return view('auth.reset-password', [
            'email' => $email,
            'cooldown' => $this->otpService->remainingCooldown($email, EmailOtp::PURPOSE_RESET_PASSWORD),
            'mailerLive' => EmailOtpService::isLiveMailerConfigured(),
        ]);
    }

    public function resendResetCode(Request $request): RedirectResponse
    {
        $email = strtolower(trim((string) $request->session()->get('password_reset_email', $request->input('email', ''))));
        $user = $email !== '' ? User::query()->where('email', $email)->first() : null;

        if (! $user) {
            return redirect()->route('password.forgot')
                ->with('auth_error', 'Sesi reset kata sandi berakhir. Silakan masukkan ulang email Anda.');
        }

        $sent = $this->otpService->issueAndSend(
            $user->email,
            EmailOtp::PURPOSE_RESET_PASSWORD,
            $user->name,
            true
        );

        return back()
            ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
            ->with('dev_otp_code', $sent['dev_code'] ?? null);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'regex:/^\s*\d{6}\s*$/'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'email.required' => 'Alamat email wajib ada.',
            'code.required' => 'Masukkan kode verifikasi 6 digit dari Gmail Anda.',
            'code.regex' => 'Kode verifikasi harus berupa 6 digit angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Akun dengan email tersebut tidak ditemukan.']);
        }

        $check = $this->otpService->verify($user->email, EmailOtp::PURPOSE_RESET_PASSWORD, $validated['code']);

        if (! $check['ok']) {
            return back()
                ->withErrors(['code' => $check['message']])
                ->withInput($request->only('email'));
        }

        $user->forceFill([
            'password' => $validated['password'],
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $request->session()->forget('password_reset_email');

        return redirect()->route('customer.login')
            ->with('status', 'Kata sandi Anda berhasil diatur ulang. Silakan masuk menggunakan kata sandi baru.')
            ->with('auth_tab', 'masuk');
    }
}
