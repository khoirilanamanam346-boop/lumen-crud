<?php

namespace App\Http\Middleware;

use Closure;

class WebAuth
{
    public function handle($request, Closure $next)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
        }
        $_SESSION['token'] ??= bin2hex(random_bytes(32));

        // Proteksi CSRF untuk semua form POST
        if ($request->isMethod('post') && !hash_equals($_SESSION['token'], (string) $request->input('_token'))) {
            return response('Sesi kedaluwarsa, muat ulang halaman.', 419);
        }
        if (!$request->is('login') && empty($_SESSION['user'])) {
            return redirect('/login');
        }
        return $next($request);
    }
}
