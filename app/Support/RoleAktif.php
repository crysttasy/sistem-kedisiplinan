<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Mengelola "mode" role aktif untuk user yang punya lebih dari satu role,
 * dan menandai akun Administrator (super admin) yang terkunci + punya semua role.
 */
class RoleAktif
{
    /** Username akun Administrator bawaan. Akun ini terkunci dan otomatis punya semua role. */
    public const USERNAME_SUPER = 'admin';

    public const SESSION_KEY = 'role_aktif';

    public static function adalahSuperAdmin(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        // Setelah migrasi: penanda ada di kolom is_super_admin, jadi username boleh diganti.
        if (array_key_exists('is_super_admin', $user->getAttributes())) {
            return (bool) $user->getAttribute('is_super_admin');
        }

        // Cadangan sebelum kolom dibuat: dikenali dari username bawaan
        return strtolower((string) $user->username) === self::USERNAME_SUPER;
    }

    /** Semua nama_role yang boleh dipakai user ini. Super admin = semua role di tabel roles. */
    public static function daftar(User $user): array
    {
        if (self::adalahSuperAdmin($user)) {
            return DB::table('roles')->orderBy('id')->pluck('nama_role')->all();
        }

        return $user->roles()->orderBy('roles.id')->pluck('roles.nama_role')->all();
    }

    /** Role yang sedang dipakai. Kalau belum dipilih atau tidak valid, pakai default dan simpan di session. */
    public static function aktif(User $user): string
    {
        $daftar = self::daftar($user);

        if ($daftar === []) {
            return '';
        }

        $dipilih = session(self::SESSION_KEY);

        if (is_string($dipilih) && in_array($dipilih, $daftar, true)) {
            return $dipilih;
        }

        $default = in_array('Admin', $daftar, true) ? 'Admin' : $daftar[0];
        session([self::SESSION_KEY => $default]);

        return $default;
    }

    /** Apakah role aktif termasuk salah satu role yang diizinkan route (abaikan huruf besar/kecil, spasi, simbol). */
    public static function cocok(string $aktif, array $diizinkan): bool
    {
        $target = self::norm($aktif);

        foreach ($diizinkan as $r) {
            if (self::norm((string) $r) === $target) {
                return true;
            }
        }

        return false;
    }

    private static function norm(string $s): string
    {
        return strtolower(preg_replace('/[^A-Za-z0-9]/', '', $s));
    }
}