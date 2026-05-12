<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckRole Middleware - Verifica se usuário tem a role necessária
 * Usar quando definir rotas, ex: Route::middleware('role:super_admin,professor')
 */
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }
        
        $userRole = auth()->user()->role;
        
        if (!in_array($userRole, $roles)) {
            abort(403, 'Unauthorized. Required roles: ' . implode(', ', $roles) . '. Your role: ' . $userRole);
        }
        
        return $next($request);
    }
}

