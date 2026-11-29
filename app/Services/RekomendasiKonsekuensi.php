<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RekomendasiKonsekuensi
{
    public static function aturan(int $periodeId, int $totalPoin)
    {
        return DB::table('aturan_konsekuensi')
            ->where('periode_poin_id', self::periodeSumber($periodeId))
            ->where('status', 'aktif')
            ->where('poin_minimum', '<=', $totalPoin)
            ->where(function ($q) use ($totalPoin) {
                $q->whereNull('poin_maksimum')
                  ->orWhere('poin_maksimum', '>=', $totalPoin);
            })
            ->orderByDesc('poin_minimum')
            ->first();
    }

    public static function konsekuensi(int $aturanId)
    {
        return DB::table('aturan_konsekuensi_detail as d')
            ->join('konsekuensi as k', 'k.id', '=', 'd.konsekuensi_id')
            ->where('d.aturan_konsekuensi_id', $aturanId)
            ->where('k.status', 'aktif')
            ->whereNull('k.deleted_at')
            ->orderByDesc('d.is_utama')
            ->orderBy('k.kode_konsekuensi')
            ->get(['k.id', 'k.kode_konsekuensi', 'k.nama_konsekuensi', 'k.tingkat', 'd.is_utama', 'd.keterangan']);
    }

    /**
     * Aturan konsekuensi disimpan per periode poin. Bila periode ini belum punya aturan aktif
     * (misalnya periode baru yang belum dikonfigurasi), pakai aturan dari periode terbaru yang punya,
     * supaya rekomendasi konsekuensi dan pembuatan surat tidak mati.
     */
    private static function periodeSumber(int $periodeId): int
    {
        $punya = DB::table('aturan_konsekuensi')
            ->where('periode_poin_id', $periodeId)->where('status', 'aktif')->exists();

        if ($punya) {
            return $periodeId;
        }

        $cadangan = DB::table('aturan_konsekuensi as a')
            ->join('periode_poin as p', 'p.id', '=', 'a.periode_poin_id')
            ->where('a.status', 'aktif')
            ->orderByDesc('p.tanggal_mulai')
            ->value('a.periode_poin_id');

        return (int) ($cadangan ?: $periodeId);
    }
}
