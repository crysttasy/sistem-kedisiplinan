<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tahun_ajaran')->updateOrInsert(
            ['nama_tahun_ajaran' => '2026/2027'],
            [
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => '2027-06-30',
                'is_aktif' => true,
                'keterangan' => 'Data sementara untuk pengujian sistem.',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }
}