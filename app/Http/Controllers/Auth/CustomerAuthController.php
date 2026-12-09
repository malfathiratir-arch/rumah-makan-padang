<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailOtp;
use App\Models\User;
use App\Services\CartService;
use App\Services\EmailOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function __construct(
        private readonly EmailOtpService $otpService
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $redirect = $this->sanitizeRedirect((string) $request->query('redirect', session('url.intended', '/pesan')));

        if (Auth::check()) {
            $user = Auth::user();
            if (! $user->is_admin && $user->email_verified_at === null) {
                return redirect()->route('customer.verify.show');
            }

            return redirect($redirect);
        }

        if ($request->filled('redirect')) {
            $request->session()->put('url.intended', $redirect);
        }

        $tab = $request->query('mode') === 'daftar' ? 'daftar' : 'masuk';

        return view('auth.customer-login', [
            'activeTab' => $tab,
            'redirectTo' => $redirect,
            'cartSummary' => app(CartService::class)->summary(),
            'googleConfigured' => GoogleAuthController::isConfigured(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember', true);

        if (! Auth::attempt([
            'email' => strtolower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ], $remember)) {
            return back()
                ->withErrors(['login_email' => 'Email atau kata sandi tidak cocok.'])
                ->withInput($request->only('email', 'redirect'))
                ->with('auth_tab', 'masuk');
        }

        $request->session()->regenerate();
        $user = Auth::user();
        $target = $this->sanitizeRedirect((string) $request->input('redirect', session()->pull('url.intended', '/pesan')));

        if (! $user->is_admin && $user->email_verified_at === null) {
            $request->session()->put('verify_email_intended', $target);

            if ($this->otpService->remainingCooldown($user->email, EmailOtp::PURPOSE_REGISTER) === 0) {
                $sent = $this->otpService->issueAndSend($user->email, EmailOtp::PURPOSE_REGISTER, $user->name, false);

                return redirect()->route('customer.verify.show')
                    ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
                    ->with('dev_otp_code', $sent['dev_code'] ?? null);
            }

            return redirect()->route('customer.verify.show')
                ->with('status', 'Akun Anda belum terverifikasi. Masukkan kode 6 digit yang telah dikirim ke Gmail Anda.');
        }

        return redirect($target)->with('status', 'Selamat datang kembali, '.$user->name.'.');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk di tab Masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $user = User::query()->create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'is_admin' => false,
            'email_verified_at' => null,
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        $target = $this->sanitizeRedirect((string) $request->input('redirect', session()->pull('url.intended', '/pesan')));
        $request->session()->put('verify_email_intended', $target);

        $sent = $this->otpService->issueAndSend($user->email, EmailOtp::PURPOSE_REGISTER, $user->name, false);

        return redirect()->route('customer.verify.show')
            ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
            ->with('dev_otp_code', $sent['dev_code'] ?? null);
    }

    public function showVerify(Request $request): View|RedirectResponse
    {
        $user = Auth::user();
        $target = $this->sanitizeRedirect((string) $request->session()->get('verify_email_intended', '/pesan'));

        if ($user->is_admin || $user->email_verified_at !== null) {
            return redirect($target);
        }

        return view('auth.verify-email', [
            'user' => $user,
            'cooldown' => $this->otpService->remainingCooldown($user->email, EmailOtp::PURPOSE_REGISTER),
            'mailerLive' => EmailOtpService::isLiveMailerConfigured(),
            'cartSummary' => app(CartService::class)->summary(),
        ]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'regex:/^\s*\d{6}\s*$/'],
        ], [
            'code.required' => 'Masukkan kode verifikasi 6 digit dari Gmail Anda.',
            'code.regex' => 'Kode verifikasi harus berupa 6 digit angka.',
        ]);

        $user = Auth::user();
        $result = $this->otpService->verify($user->email, EmailOtp::PURPOSE_REGISTER, (string) $request->input('code'));

        if (! $result['ok']) {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }

        $user->forceFill(['email_verified_at' => now()])->save();

        $target = $this->sanitizeRedirect((string) $request->session()->pull('verify_email_intended', '/pesan'));

        return redirect($target)->with('status', 'Email Gmail terverifikasi! Selamat datang, '.$user->name.'.');
    }

    public function resendCode(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user->email_verified_at !== null) {
            return redirect()->route('order.index');
        }

        $sent = $this->otpService->issueAndSend($user->email, EmailOtp::PURPOSE_REGISTER, $user->name, true);

        return back()
            ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
            ->with('dev_otp_code', $sent['dev_code'] ?? null);
    }

    private function sanitizeRedirect(string $path): string
    {
        $path = trim($path);

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $parsedPath = parse_url($path, PHP_URL_PATH);
            $path = is_string($parsedPath) ? $parsedPath : '/pesan';
        }

        if (
            $path === ''
            || ! str_starts_with($path, '/')
            || str_starts_with($path, '//')
            || str_starts_with($path, '/masuk')
            || str_starts_with($path, '/verifikasi-email')
        ) {
            return '/pesan';
        }

        return $path;
    }
}
