<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdministrator
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::guard('administrator')->check()) {
            return redirect()->route('login')->with('error', 'Akses ditolak! Silakan login sebagai administrator.');
        }

        $admin = Auth::guard('administrator')->user();

        if (!$admin->is_active) {
            Auth::guard('administrator')->logout();
            return redirect()->route('login')->with('error', 'Akun administrator Anda tidak aktif.');
        }

        if (!empty($roles) && !in_array($admin->role, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
