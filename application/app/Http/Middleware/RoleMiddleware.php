<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles)) {
            // Pengalihan cerdas ke dashboard masing-masing jika peran salah
            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Akses dibatasi untuk peran Anda.'),
                'pengelola' => redirect()->route('pengelola.dashboard')->with('error', 'Akses dibatasi untuk peran Anda.'),
                default => redirect()->route('pelanggan.dashboard')->with('error', 'Akses dibatasi untuk peran Anda.'),
            };
        }

        return $next($request);
    }
}
