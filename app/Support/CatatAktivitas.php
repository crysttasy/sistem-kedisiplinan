<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class CatatAktivitas
{
    /**
     * Catat satu aktivitas ke log_aktivitas.
     * Kegagalan mencatat tidak boleh mengganggu proses utama, jadi errornya ditelan.
     */
    public static function catat(string $aktivitas, ?string $deskripsi = null, ?int $userId = null): void
    {
        try {
            $request = request();

            DB::table('log_aktivitas')->insert([
                'user_id'         => $userId ?? Auth::id(),
                'aktivitas'       => $aktivitas,
                'deskripsi'       => $deskripsi,
                'ip_address'      => $request->ip(),
                'user_agent'      => $request->userAgent(),
                'waktu_aktivitas' => now(),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}