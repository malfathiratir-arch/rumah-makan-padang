<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_admin && $user->email_verified_at === null) {
            if ($request->expectsJson()) {
                abort(403, 'Silakan verifikasi alamat email Gmail Anda terlebih dahulu.');
            }

            $request->session()->put('verify_email_intended', $request->getRequestUri());

            return redirect()->route('customer.verify.show')
                ->with('status', 'Selesaikan langkah 2: masukkan kode verifikasi 6 digit yang kami kirim ke Gmail Anda.');
        }

        return $next($request);
    }
}
