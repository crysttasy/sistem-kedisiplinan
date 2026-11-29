<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CatatKonfigurasi
{
    /** true bila controller sudah mencatat riwayat konfigurasi pada request ini. */
    public static bool $manual = false;

    /**
     * Catat satu perubahan konfigurasi ke riwayat_konfigurasi.
     *
     * @param string     $kode     contoh: identitas_sekolah, template_surat.3
     * @param string     $jenis    tambah | ubah | hapus
     * @param array|null $sebelum  nilai sebelum (null untuk tambah)
     * @param array|null $sesudah  nilai sesudah (null untuk hapus)
     */
    public static function catat(string $kode, string $jenis, ?array $sebelum, ?array $sesudah, ?string $keterangan = null): void
    {
        self::$manual = true;

        $sebelum = $sebelum === null ? null : self::normal($sebelum);
        $sesudah = $sesudah === null ? null : self::normal($sesudah);

        // Simpan tanpa perubahan tidak perlu dicatat.
        if ($jenis === 'ubah' && $sebelum === $sesudah) {
            return;
        }

        DB::table('riwayat_konfigurasi')->insert([
            'user_id'           => Auth::id(),
            'kode_konfigurasi'  => $kode,
            'jenis_perubahan'   => $jenis,
            'nilai_sebelumnya'  => $sebelum === null ? null : json_encode($sebelum, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'nilai_sesudahnya'  => $sesudah === null ? null : json_encode($sesudah, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'keterangan'        => $keterangan,
            'waktu_perubahan'   => now(),
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }

    /** Samakan tipe nilai (angka dan teks) supaya perbandingan sebelum/sesudah akurat. */
    private static function normal(array $data): array
    {
        ksort($data);

        return array_map(fn ($v) => $v === null ? null : (string) $v, $data);
    }
}