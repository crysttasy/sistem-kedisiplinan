<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KonsekuensiSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            $periodeList = DB::table('periode_poin')->get();
            if ($periodeList->isEmpty()) {
                throw new \RuntimeException('Periode poin belum ada. Jalankan AturanPelanggaranSeeder dulu.');
            }

            // Data CONTOH. Ganti dengan aturan resmi sekolah.
            $konsekuensi = [
                ['KS-01', 'Teguran lisan',                          'Ringan'],
                ['KS-02', 'Peringatan tertulis',                    'Sedang'],
                ['KS-03', 'Pemanggilan orang tua/wali',             'Sedang'],
                ['KS-04', 'Pembinaan oleh guru BK',                 'Sedang'],
                ['KS-05', 'Perjanjian tertulis siswa dan orang tua', 'Berat'],
                ['KS-06', 'Pertimbangan skorsing',                  'Berat'],
            ];

            foreach ($konsekuensi as [$kode, $nama, $tingkat]) {
                DB::table('konsekuensi')->updateOrInsert(
                    ['kode_konsekuensi' => $kode],
                    [
                        'nama_konsekuensi' => $nama,
                        'tingkat'          => $tingkat,
                        'status'           => 'aktif',
                        'created_at'       => $now,
                        'updated_at'       => $now,
                    ]
                );
            }

            $idKonsekuensi = DB::table('konsekuensi')->pluck('id', 'kode_konsekuensi');

            // [nama aturan, poin min, poin maks, [kode => is_utama]]
            $aturan = [
                ['Pembinaan Awal',         10, 24,   ['KS-01' => true]],
                ['Peringatan Tertulis',    25, 49,   ['KS-02' => true, 'KS-04' => false]],
                ['Pemanggilan Orang Tua',  50, 74,   ['KS-03' => true, 'KS-04' => false]],
                ['Perjanjian Pembinaan',   75, 99,   ['KS-05' => true, 'KS-03' => false]],
                ['Pertimbangan Skorsing', 100, null, ['KS-06' => true, 'KS-03' => false]],
            ];

            foreach ($periodeList as $periode) {
                foreach ($aturan as [$nama, $min, $maks, $detail]) {
                    DB::table('aturan_konsekuensi')->updateOrInsert(
                        ['periode_poin_id' => $periode->id, 'nama_aturan' => $nama],
                        [
                            'poin_minimum'  => $min,
                            'poin_maksimum' => $maks,
                            'deskripsi'     => 'Aturan contoh untuk pengujian.',
                            'status'        => 'aktif',
                            'created_at'    => $now,
                            'updated_at'    => $now,
                        ]
                    );

                    $aturanId = DB::table('aturan_konsekuensi')
                        ->where('periode_poin_id', $periode->id)
                        ->where('nama_aturan', $nama)
                        ->value('id');

                    foreach ($detail as $kode => $utama) {
                        DB::table('aturan_konsekuensi_detail')->updateOrInsert(
                            [
                                'aturan_konsekuensi_id' => $aturanId,
                                'konsekuensi_id'        => $idKonsekuensi[$kode],
                            ],
                            [
                                'is_utama'   => $utama,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]
                        );
                    }
                }
            }
        });
    }
}