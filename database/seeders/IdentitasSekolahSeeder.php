<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IdentitasSekolahSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('identitas_sekolah')->updateOrInsert(
            ['id' => 1],
            [
                'nama_sekolah' => 'SMP Negeri 67 Bandung',
                'status' => 'aktif',
                'updated_at' => now(),
            ]
        );
    }
}

