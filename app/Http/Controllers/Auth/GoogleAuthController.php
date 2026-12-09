<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public static function isConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    public function redirect(Request $request): RedirectResponse
    {
        $intended = $this->sanitizeRedirectPath((string) $request->query('redirect', '/pesan'));
        $request->session()->put('google_auth_intended', $intended);

        if ($request->boolean('app_callback')) {
            $request->session()->put('google_auth_app_callback', true);
        } else {
            $request->session()->forget('google_auth_app_callback');
        }

        if (! self::isConfigured()) {
            return redirect()->route('customer.login', ['redirect' => $intended])->with(
                'auth_error',
                'Login Google belum dikonfigurasi di server. Silakan masuk atau daftar menggunakan email di bawah ini.'
            );
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->redirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
            'access_type' => 'online',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function callback(Request $request): RedirectResponse
    {
        $intended = $this->sanitizeRedirectPath((string) $request->session()->pull('google_auth_intended', '/pesan'));
        $isAppCallback = (bool) $request->session()->pull('google_auth_app_callback', false);
        $expectedState = (string) $request->session()->pull('google_oauth_state', '');

        if ($request->filled('error')) {
            return redirect()->route('customer.login', ['redirect' => $intended])->with('auth_error', 'Masuk dengan Google dibatalkan.');
        }

        $incomingState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || $incomingState === '' || ! hash_equals($expectedState, $incomingState) || $code === '') {
            return redirect()->route('customer.login', ['redirect' => $intended])->with('auth_error', 'Sesi login Google kedaluwarsa. Silakan coba masuk kembali.');
        }

        if (! self::isConfigured()) {
            return redirect()->route('customer.login', ['redirect' => $intended])->with('auth_error', 'Konfigurasi Google OAuth belum lengkap.');
        }

        try {
            $http = Http::timeout(12);
            if (PHP_OS_FAMILY === 'Windows' && ini_get('curl.cainfo') === '' && is_file('C:\\laragon\\etc\\ssl\\cacert.pem')) {
                $http = $http->withOptions(['verify' => 'C:\\laragon\\etc\\ssl\\cacert.pem']);
            }

            $tokenResponse = (clone $http)->asForm()->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => $this->redirectUri(),
                'grant_type' => 'authorization_code',
            ]);

            if (! $tokenResponse->successful() || ! $tokenResponse->json('access_token')) {
                Log::warning('Google OAuth token exchange failed', ['status' => $tokenResponse->status()]);

                return redirect()->route('customer.login', ['redirect' => $intended])->with('auth_error', 'Gagal memverifikasi akun Google. Silakan coba lagi.');
            }

            $userInfoResponse = (clone $http)
                ->withToken((string) $tokenResponse->json('access_token'))
                ->get('https://openidconnect.googleapis.com/v1/userinfo');

            if (! $userInfoResponse->successful()) {
                Log::warning('Google OAuth userinfo failed', ['status' => $userInfoResponse->status()]);

                return redirect()->route('customer.login', ['redirect' => $intended])->with('auth_error', 'Gagal mengambil profil Google. Silakan coba lagi.');
            }

            $googleId = (string) $userInfoResponse->json('sub', '');
            $email = strtolower(trim((string) $userInfoResponse->json('email', '')));
            $name = trim((string) $userInfoResponse->json('name', ''));
            $avatar = trim((string) $userInfoResponse->json('picture', ''));

            if ($googleId === '' || $email === '') {
                return redirect($intended)->with('auth_error', 'Data email Google tidak tersedia.');
            }

            if ($name === '') {
                $name = Str::before($email, '@');
            }

            $user = User::query()
                ->where('google_id', $googleId)
                ->orWhere('email', $email)
                ->first();

            if ($user) {
                $user->forceFill([
                    'google_id' => $googleId,
                    'name' => $user->name ?: $name,
                    'avatar' => $avatar !== '' ? $avatar : $user->avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ])->save();
            } else {
                $user = User::query()->create([
                    'name' => $name,
                    'email' => $email,
                    'google_id' => $googleId,
                    'avatar' => $avatar !== '' ? $avatar : null,
                    'password' => Str::random(32),
                    'is_admin' => false,
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            if ($isAppCallback) {
                $handoffToken = Str::random(64);
                Cache::put('kapau99_app_oauth:'.$handoffToken, [
                    'user_id' => $user->id,
                    'intended' => $intended,
                ], now()->addMinutes(2));

                return redirect()->away('kapau99://auth/callback?token='.urlencode($handoffToken));
            }

            return redirect($intended)->with('status', 'Berhasil masuk sebagai '.$user->name.'.');
        } catch (\Throwable $e) {
            Log::error('Google OAuth exception: '.$e->getMessage());

            return redirect($intended)->with('auth_error', 'Terjadi kendala koneksi ke Google. Silakan coba sesaat lagi.');
        }
    }

    public function appExchange(Request $request): RedirectResponse
    {
        $token = trim((string) $request->query('token', ''));

        if ($token === '' || strlen($token) < 32) {
            return redirect()->route('customer.login')->with('auth_error', 'Tautan masuk aplikasi tidak valid atau sudah kedaluwarsa.');
        }

        $payload = Cache::pull('kapau99_app_oauth:'.$token);

        if (! is_array($payload) || empty($payload['user_id'])) {
            return redirect()->route('customer.login')->with('auth_error', 'Sesi masuk Google di aplikasi sudah kedaluwarsa. Silakan coba masuk kembali.');
        }

        $user = User::query()->find((int) $payload['user_id']);

        if (! $user) {
            return redirect()->route('customer.login')->with('auth_error', 'Akun tidak ditemukan.');
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $intended = $this->sanitizeRedirectPath((string) ($payload['intended'] ?? '/pesan'));

        return redirect($intended)->with('status', 'Berhasil masuk di aplikasi sebagai '.$user->name.'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->regenerateToken();

        return redirect()->route('menu.index')->with('status', 'Anda telah keluar dari akun.');
    }

    private function redirectUri(): string
    {
        $configured = trim((string) config('services.google.redirect', ''));

        return $configured !== '' ? $configured : route('auth.google.callback');
    }

    private function sanitizeRedirectPath(string $path): string
    {
        $path = trim($path);

        if ($path === '' || ! str_starts_with($path, '/') || str_starts_with($path, '//')) {
            return '/pesan';
        }

        return $path;
    }
}
