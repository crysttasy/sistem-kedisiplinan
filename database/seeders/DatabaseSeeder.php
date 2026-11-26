<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            InitialUserSeeder::class,
            IdentitasSekolahSeeder::class,
            GuruSeeder::class,
            TahunAjaranSeeder::class,
            KelasSeeder::class,

            DataSiswaSeeder::class,
            PenugasanWaliKelasSeeder::class,
            StrukturOsisSeeder::class,
            AturanPelanggaranSeeder::class,
        ]);
    }
}
