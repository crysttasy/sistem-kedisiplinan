<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Mencari wali kelas dari kelas aktif seorang siswa, lewat Penugasan Wali Kelas.
 * Dipakai untuk tanda tangan surat pemanggilan.
 */
final class WaliKelasSurat
{
    /** @return array{nama: string, nip: ?string, jabatan: string}|null */
    public static function untukSiswa(int $siswaId): ?array
    {
        $kelas = DB::table('riwayat_kelas_siswa as rk')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rk.siswa_id', $siswaId)
            ->where('rk.status', 'aktif')
            ->orderByDesc('rk.tanggal_mulai')
            ->first(['rk.kelas_id', 'rk.tahun_ajaran_id', 'k.nama_kelas']);

        if (! $kelas) {
            return null;
        }

        $guru = DB::table('penugasan_wali_kelas as p')
            ->join('guru as g', 'g.id', '=', 'p.guru_id')
            ->where('p.kelas_id', $kelas->kelas_id)
            ->where('p.tahun_ajaran_id', $kelas->tahun_ajaran_id)
            ->where('p.status', 'aktif')
            ->whereNull('g.deleted_at')
            ->orderByDesc('p.tanggal_mulai')
            ->first(['g.nama_guru', 'g.gelar_depan', 'g.gelar_belakang', 'g.nip']);

        if (! $guru) {
            return null;
        }

        return [
            'nama'    => FormatNama::guru($guru),
            'nip'     => $guru->nip,
            'jabatan' => 'Wali Kelas ' . $kelas->nama_kelas,
        ];
    }
}
