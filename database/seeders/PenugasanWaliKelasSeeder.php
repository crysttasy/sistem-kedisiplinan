<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenugasanWaliKelasSeeder extends Seeder
{
    public function run(): void
    {
        $guru = DB::table('guru')
            ->where('nama_guru', 'Citra Lestari')
            ->first();

        $kelas = DB::table('kelas')
            ->where('nama_kelas', 'VII A')
            ->first();

        $tahunAjaran = DB::table('tahun_ajaran')
            ->where('nama_tahun_ajaran', '2026/2027')
            ->first();

        if (!$guru || !$kelas || !$tahunAjaran) {
            throw new \RuntimeException(
                'Data guru, kelas, atau tahun ajaran belum tersedia.'
            );
        }

        DB::table('penugasan_wali_kelas')->updateOrInsert(
            [
                'kelas_id' => $kelas->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
            ],
            [
                'guru_id' => $guru->id,
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => null,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}