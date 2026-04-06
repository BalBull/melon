<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        // Check if authenticated and session data is valid
        if (!session('authenticated') || !session('user_role') || !session('user_phone')) {
            session()->flush();
            return redirect()->route('login')->with('error', 'Anda harus login terlebih dahulu');
        }

        // Validate role is one of the allowed roles
        $validRoles = ['admin', 'petugas', 'owner'];
        if (!in_array(session('user_role'), $validRoles)) {
            session()->flush();
            return redirect()->route('login')->with('error', 'Session tidak valid. Silakan login kembali');
        }

        return $next($request);
    }
}
