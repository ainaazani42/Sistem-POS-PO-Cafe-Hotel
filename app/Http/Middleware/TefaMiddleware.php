<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TefaMiddleware
{
    /**
     * Portal TEFA (kasir, dapur, tutup shift) hanya untuk akun terminal kasir & admin/guru.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'admin') {
            abort(403, 'Akses sistem kasir hanya melalui akun Admin.');
        }

        return $next($request);
    }
}
