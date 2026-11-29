<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Mencari bobot poin dan periode poin yang berlaku pada suatu tanggal.
 * Dipakai saat laporan masuk (poin langsung tercatat) dan saat Kesiswaan melihat detail.
 */
class PencatatanPelanggaran
{
    public static function bobotBerlaku(int $jenisId, string $tanggal): ?object
    {
        return DB::table('bobot_poin')
            ->where('jenis_pelanggaran_id', $jenisId)
            ->whereDate('tanggal_mulai_berlaku', '<=', $tanggal)
            ->where(function ($q) use ($tanggal) {
                $q->whereNull('tanggal_selesai_berlaku')
                  ->orWhereDate('tanggal_selesai_berlaku', '>=', $tanggal);
            })
            ->orderByDesc('tanggal_mulai_berlaku')
            ->first();
    }

    public static function periodeBerlaku(string $tanggal): ?object
    {
        return DB::table('periode_poin')
            ->where('status', 'aktif')
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->first();
    }
}
