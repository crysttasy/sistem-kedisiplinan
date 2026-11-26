<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StrukturOsisSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $tahunAjaran = DB::table('tahun_ajaran')
                ->where('nama_tahun_ajaran', '2026/2027')
                ->first();

            $siswa = DB::table('siswa')
                ->where('nis', 'DUMMY001')
                ->first();

            if (!$tahunAjaran || !$siswa) {
                throw new \RuntimeException(
                    'Data tahun ajaran atau siswa belum tersedia.'
                );
            }

            // Periode OSIS.
            DB::table('periode_osis')->updateOrInsert(
                [
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'nama_periode' => 'Periode OSIS 2026/2027',
                ],
                [
                    'tanggal_mulai' => '2026-07-01',
                    'tanggal_selesai' => '2027-06-30',
                    'status' => 'aktif',
                    'keterangan' => 'Data sementara untuk pengujian.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $periode = DB::table('periode_osis')
                ->where('tahun_ajaran_id', $tahunAjaran->id)
                ->where('nama_periode', 'Periode OSIS 2026/2027')
                ->first();

            // Jabatan OSIS.
            DB::table('jabatan_osis')->updateOrInsert(
                ['nama_jabatan' => 'Ketua OSIS'],
                [
                    'deskripsi' => 'Memimpin organisasi OSIS.',
                    'urutan' => 1,
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $jabatan = DB::table('jabatan_osis')
                ->where('nama_jabatan', 'Ketua OSIS')
                ->first();

            // Seksi bidang OSIS.
            DB::table('seksi_bidang_osis')->updateOrInsert(
                ['nama_bidang' => 'Keorganisasian'],
                [
                    'deskripsi' => 'Bidang keorganisasian OSIS.',
                    'urutan' => 1,
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            // Anggota OSIS.
            DB::table('anggota_osis')->updateOrInsert(
                [
                    'siswa_id' => $siswa->id,
                    'periode_osis_id' => $periode->id,
                ],
                [
                    'jabatan_osis_id' => $jabatan->id,
                    'seksi_bidang_osis_id' => null,
                    'tanggal_mulai' => '2026-07-01',
                    'tanggal_selesai' => null,
                    'status' => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });
    }
}
