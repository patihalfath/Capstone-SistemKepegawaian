<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserAkses
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$type): Response
    {
        // BUG-1 FIX: Jika user tidak login, redirect ke halaman login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Jika tipe user sesuai, lanjutkan request
        if (in_array($user->type, $type)) {
            return $next($request);
        }

        // Jika tipe tidak sesuai, redirect ke halaman yang tepat sesuai role
        if ($user->type === 'admin' || $user->type === 'manager') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->type === 'user') {
            return redirect()->route('home.pegawai');
        }

        abort(403);
    }
}
