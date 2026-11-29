<?php

namespace App\Http\Middleware;

use App\Support\RoleAktif;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Akun nonaktif langsung dikeluarkan (validasi status di setiap request)
        if (! $user || ! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['username' => 'Akun tidak aktif atau tidak ditemukan.']);
        }

        // Tanpa parameter role: hanya cek akun aktif
        if ($roles !== []) {
            // Akses mengikuti ROLE AKTIF (mode yang sedang dipilih), bukan gabungan semua role
            $aktif = RoleAktif::aktif($user);

            if ($aktif === '' || ! RoleAktif::cocok($aktif, $roles)) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini pada mode saat ini.');
            }
        }

        return $next($request);
    }
}