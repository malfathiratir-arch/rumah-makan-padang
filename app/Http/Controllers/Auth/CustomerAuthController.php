<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $redirect = $this->sanitizeRedirect((string) $request->query('redirect', session('url.intended', '/pesan')));

        if (Auth::check()) {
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
        $target = $this->sanitizeRedirect((string) $request->input('redirect', session()->pull('url.intended', '/pesan')));

        return redirect($target)->with('status', 'Selamat datang kembali, '.Auth::user()->name.'.');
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
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        $target = $this->sanitizeRedirect((string) $request->input('redirect', session()->pull('url.intended', '/pesan')));

        return redirect($target)->with('status', 'Akun berhasil dibuat. Selamat datang, '.$user->name.'.');
    }

    private function sanitizeRedirect(string $path): string
    {
        $path = trim($path);

        // Jika berisi full URL lokal, ambil path-nya saja
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $parsedPath = parse_url($path, PHP_URL_PATH);
            $path = is_string($parsedPath) ? $parsedPath : '/pesan';
        }

        if ($path === '' || ! str_starts_with($path, '/') || str_starts_with($path, '//') || str_starts_with($path, '/masuk')) {
            return '/pesan';
        }

        return $path;
    }
}
