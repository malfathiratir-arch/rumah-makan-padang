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
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    private const PENDING_REG_KEY = 'kapau99_pending_registration';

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

        // Pengaman jika ada akun lama yang belum terverifikasi
        if (! $user->is_admin && $user->email_verified_at === null) {
            $email = $user->email;
            $name = $user->name;
            Auth::logout();
            $request->session()->regenerateToken();

            $request->session()->put(self::PENDING_REG_KEY, [
                'existing_user_id' => $user->id,
                'name' => $name,
                'email' => $email,
                'redirect' => $target,
                'expires_at' => now()->addMinutes(30)->timestamp,
            ]);

            if ($this->otpService->remainingCooldown($email, EmailOtp::PURPOSE_REGISTER) === 0) {
                $sent = $this->otpService->issueAndSend($email, EmailOtp::PURPOSE_REGISTER, $name, false);

                return redirect()->route('customer.verify.show')
                    ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
                    ->with('dev_otp_code', $sent['dev_code'] ?? null);
            }

            return redirect()->route('customer.verify.show')
                ->with('status', 'Akun Anda belum terverifikasi. Masukkan kode 6 digit yang telah dikirim ke Gmail Anda.');
        }

        return redirect($target)->with('status', 'Selamat datang kembali, '.$user->name.'.');
    }

    /**
     * Langkah 1 Pendaftaran: JANGAN buat akun & JANGAN login dulu sebelum OTP Gmail diverifikasi!
     */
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

        $name = trim($validated['name']);
        $email = strtolower(trim($validated['email']));
        $target = $this->sanitizeRedirect((string) $request->input('redirect', session()->pull('url.intended', '/pesan')));

        // Simpan pendaftaran tertunda hanya di sesi terenkripsi — belum masuk tabel users & belum login!
        $request->session()->put(self::PENDING_REG_KEY, [
            'existing_user_id' => null,
            'name' => $name,
            'email' => $email,
            'password_hash' => Hash::make($validated['password']),
            'redirect' => $target,
            'expires_at' => now()->addMinutes(30)->timestamp,
        ]);

        $sent = $this->otpService->issueAndSend($email, EmailOtp::PURPOSE_REGISTER, $name, false);

        return redirect()->route('customer.verify.show')
            ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
            ->with('dev_otp_code', $sent['dev_code'] ?? null);
    }

    public function showVerify(Request $request): View|RedirectResponse
    {
        if (Auth::check() && (Auth::user()->is_admin || Auth::user()->email_verified_at !== null)) {
            return redirect()->route('order.index');
        }

        $pending = $this->getPendingRegistration($request);
        if (! $pending) {
            return redirect()->route('customer.login', ['mode' => 'daftar'])
                ->with('auth_error', 'Sesi verifikasi tidak ditemukan atau sudah berakhir. Silakan daftar ulang.');
        }

        return view('auth.verify-email', [
            'pendingEmail' => $pending['email'],
            'pendingName' => $pending['name'],
            'cooldown' => $this->otpService->remainingCooldown($pending['email'], EmailOtp::PURPOSE_REGISTER),
            'mailerLive' => EmailOtpService::isLiveMailerConfigured(),
            'cartSummary' => app(CartService::class)->summary(),
        ]);
    }

    /**
     * Langkah 2 Pendaftaran: Verifikasi OTP 6 digit -> BARU buat akun di database & login!
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $pending = $this->getPendingRegistration($request);
        if (! $pending) {
            return redirect()->route('customer.login', ['mode' => 'daftar'])
                ->with('auth_error', 'Sesi pendaftaran berakhir. Silakan isi ulang formulir pendaftaran.');
        }

        $request->validate([
            'code' => ['required', 'string', 'regex:/^\s*\d{6}\s*$/'],
        ], [
            'code.required' => 'Masukkan kode verifikasi 6 digit dari Gmail Anda.',
            'code.regex' => 'Kode verifikasi harus berupa 6 digit angka.',
        ]);

        $result = $this->otpService->verify($pending['email'], EmailOtp::PURPOSE_REGISTER, (string) $request->input('code'));

        if (! $result['ok']) {
            return back()->withErrors(['code' => $result['message']])->withInput();
        }

        // Kode OTP sah -> sekarang baru buat / aktifkan akun di database dan login!
        if (! empty($pending['existing_user_id'])) {
            $user = User::query()->find($pending['existing_user_id']);
            if (! $user) {
                $request->session()->forget(self::PENDING_REG_KEY);

                return redirect()->route('customer.login', ['mode' => 'daftar'])
                    ->with('auth_error', 'Akun tidak ditemukan. Silakan daftar ulang.');
            }
            $user->forceFill(['email_verified_at' => now()])->save();
        } else {
            $existing = User::query()->where('email', $pending['email'])->first();
            if ($existing) {
                $request->session()->forget(self::PENDING_REG_KEY);

                return redirect()->route('customer.login')
                    ->with('auth_error', 'Email ini sudah terdaftar. Silakan masuk di halaman Masuk.');
            }

            $user = User::query()->create([
                'name' => $pending['name'],
                'email' => $pending['email'],
                'password' => $pending['password_hash'],
                'is_admin' => false,
                'email_verified_at' => now(),
            ]);
        }

        $target = $this->sanitizeRedirect((string) ($pending['redirect'] ?? '/pesan'));
        $request->session()->forget(self::PENDING_REG_KEY);

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect($target)->with('status', 'Email Gmail terverifikasi dan akun aktif! Selamat datang, '.$user->name.'.');
    }

    public function resendCode(Request $request): RedirectResponse
    {
        $pending = $this->getPendingRegistration($request);
        if (! $pending) {
            return redirect()->route('customer.login', ['mode' => 'daftar'])
                ->with('auth_error', 'Sesi pendaftaran berakhir. Silakan daftar ulang.');
        }

        $sent = $this->otpService->issueAndSend($pending['email'], EmailOtp::PURPOSE_REGISTER, $pending['name'], true);

        return back()
            ->with($sent['ok'] ? 'status' : 'auth_error', $sent['message'])
            ->with('dev_otp_code', $sent['dev_code'] ?? null);
    }

    public function cancelVerify(Request $request): RedirectResponse
    {
        $request->session()->forget(self::PENDING_REG_KEY);

        return redirect()->route('customer.login', ['mode' => 'daftar'])
            ->with('status', 'Pendaftaran dibatalkan. Anda dapat mendaftar dengan alamat email lain.');
    }

    /**
     * @return array{existing_user_id: int|null, name: string, email: string, password_hash?: string, redirect: string, expires_at: int}|null
     */
    private function getPendingRegistration(Request $request): ?array
    {
        $pending = $request->session()->get(self::PENDING_REG_KEY);

        if (! is_array($pending) || empty($pending['email']) || empty($pending['expires_at'])) {
            return null;
        }

        if ((int) $pending['expires_at'] < now()->timestamp) {
            $request->session()->forget(self::PENDING_REG_KEY);

            return null;
        }

        return $pending;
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
