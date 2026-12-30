<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware AdminOnly
 * Membatasi akses route tertentu agar hanya dapat dibuka oleh pengguna dengan peran admin.
 */
class AdminOnly
{
    /**
     * Memeriksa status admin pengguna; mengembalikan 403 Forbidden jika bukan admin.
     */
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        return $next($request);
    }
}
