<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            // Mantém a URL pretendida (ex.: link do QR Code) para redirecionar após o login.
            return redirect()->guest(route('login'));
        }

        return $next($request);
    }
}
