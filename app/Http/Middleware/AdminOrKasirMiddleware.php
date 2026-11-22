<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOrKasirMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || (!$user->isAdmin() && !$user->isKasir())) {
            abort(403, 'Anda tidak memiliki akses ke halaman Persediaan.');
        }

        return $next($request);
    }
}
