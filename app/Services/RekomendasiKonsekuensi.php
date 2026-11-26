<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class RekomendasiKonsekuensi
{
    public static function aturan(int $periodeId, int $totalPoin)
    {
        return DB::table('aturan_konsekuensi')
            ->where('periode_poin_id', $periodeId)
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
}