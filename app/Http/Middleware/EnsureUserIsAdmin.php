<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->is_admin) {
            if ($request->expectsJson()) {
                abort(403, 'Akses khusus pengelola Kapau 99.');
            }

            return redirect()->route('admin.login')
                ->with('error', 'Silakan masuk menggunakan akun admin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
