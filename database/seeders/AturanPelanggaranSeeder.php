<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AturanPelanggaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $tahunAjaran = DB::table('tahun_ajaran')
                ->where('nama_tahun_ajaran', '2026/2027')
                ->first();

            if (! $tahunAjaran) {
                throw new \RuntimeException('Tahun ajaran 2026/2027 belum tersedia.');
            }

            $adminId = DB::table('users')->where('username', 'admin')->value('id');
            $now = now();

            // Data CONTOH. Ganti dengan tata tertib resmi sekolah.
            $data = [
                'Kedisiplinan' => [
                    'deskripsi' => 'Pelanggaran terkait ketertiban dan kehadiran.',
                    'jenis' => [
                        ['KD-01', 'Terlambat masuk sekolah',        'Ringan', 5],
                        ['KD-02', 'Tidak memakai atribut lengkap',  'Ringan', 5],
                        ['KD-03', 'Keluar kelas tanpa izin',        'Sedang', 10],
                    ],
                ],
                'Kerapian' => [
                    'deskripsi' => 'Pelanggaran terkait seragam dan penampilan.',
                    'jenis' => [
                        ['KR-01', 'Seragam tidak sesuai ketentuan', 'Ringan', 5],
                        ['KR-02', 'Rambut tidak sesuai ketentuan',  'Ringan', 5],
                    ],
                ],
                'Tata Krama' => [
                    'deskripsi' => 'Pelanggaran terkait sikap dan perilaku.',
                    'jenis' => [
                        ['TK-01', 'Berkata tidak sopan',            'Sedang', 15],
                        ['TK-02', 'Berkelahi',                      'Berat',  50],
                        ['TK-03', 'Membawa barang terlarang',       'Berat',  40],
                    ],
                ],
            ];

            foreach ($data as $namaKategori => $kategori) {
                DB::table('kategori_pelanggaran')->updateOrInsert(
                    ['nama_kategori' => $namaKategori],
                    [
                        'deskripsi'  => $kategori['deskripsi'],
                        'status'     => 'aktif',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );

                $kategoriId = DB::table('kategori_pelanggaran')
                    ->where('nama_kategori', $namaKategori)
                    ->value('id');

                foreach ($kategori['jenis'] as [$kode, $nama, $tingkat, $poin]) {
                    DB::table('jenis_pelanggaran')->updateOrInsert(
                        ['kode_pelanggaran' => $kode],
                        [
                            'kategori_pelanggaran_id' => $kategoriId,
                            'nama_pelanggaran'        => $nama,
                            'tingkat_pelanggaran'     => $tingkat,
                            'status'                  => 'aktif',
                            'created_at'              => $now,
                            'updated_at'              => $now,
                        ]
                    );

                    $jenisId = DB::table('jenis_pelanggaran')
                        ->where('kode_pelanggaran', $kode)
                        ->value('id');

                    DB::table('bobot_poin')->updateOrInsert(
                        [
                            'jenis_pelanggaran_id'  => $jenisId,
                            'tanggal_mulai_berlaku' => '2026-07-01',
                        ],
                        [
                            'nilai_poin'              => $poin,
                            'tanggal_selesai_berlaku' => null,
                            'keterangan'              => 'Bobot contoh untuk pengujian.',
                            'dibuat_oleh'             => $adminId,
                            'created_at'              => $now,
                            'updated_at'              => $now,
                        ]
                    );
                }
            }

            // Periode poin per semester
            $periode = [
                ['Semester Ganjil 2026/2027', '2026-07-01', '2026-12-31'],
                ['Semester Genap 2026/2027',  '2027-01-01', '2027-06-30'],
            ];

            foreach ($periode as [$nama, $mulai, $selesai]) {
                DB::table('periode_poin')->updateOrInsert(
                    ['tahun_ajaran_id' => $tahunAjaran->id, 'nama_periode' => $nama],
                    [
                        'tanggal_mulai'   => $mulai,
                        'tanggal_selesai' => $selesai,
                        'status'          => 'aktif',
                        'keterangan'      => 'Periode contoh untuk pengujian.',
                        'created_at'      => $now,
                        'updated_at'      => $now,
                    ]
                );
            }
        });
    }
}