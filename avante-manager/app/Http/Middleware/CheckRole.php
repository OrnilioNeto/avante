<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
    // Middleware CheckRole - Verifica se usuário tem role de super_admin ou professor
    // Usar quando definir rotas, ex: Route::middleware('role:super_admin')
use Symfony\Component\HttpFoundation\Response;

        if (!auth()->check()) {
            return redirect('/login');
        }
        
        if ($role && auth()->user()->role !== $role) {
            abort(403, 'Unauthorized. Required role: ' . $role);
        }
        
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }
}
