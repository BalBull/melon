<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!session('authenticated')) {
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu');
        }

        $userRole = session('user_role');

        if (!in_array($userRole, $roles)) {
            return abort(403, 'Unauthorized - Anda tidak memiliki akses ke halaman ini');
        }

        return $next($request);
    }
}
