<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $dataKelas = [
            [
                'nama_kelas' => 'VII A',
                'tingkat' => 'VII',
                'jurusan' => null,
                'keterangan' => 'Data sementara untuk pengujian sistem.',
                'status' => 'aktif',
            ],
            [
                'nama_kelas' => 'VIII A',
                'tingkat' => 'VIII',
                'jurusan' => null,
                'keterangan' => 'Data sementara untuk pengujian sistem.',
                'status' => 'aktif',
            ],
            [
                'nama_kelas' => 'IX A',
                'tingkat' => 'IX',
                'jurusan' => null,
                'keterangan' => 'Data sementara untuk pengujian sistem.',
                'status' => 'aktif',
            ],
        ];

        foreach ($dataKelas as $kelas) {
            DB::table('kelas')->updateOrInsert(
                ['nama_kelas' => $kelas['nama_kelas']],
                array_merge($kelas, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
