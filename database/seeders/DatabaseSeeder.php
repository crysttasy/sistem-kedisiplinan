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

            // Sebelumnya dua seeder ini TIDAK dipanggil, sehingga tabel konsekuensi, aturan konsekuensi,
            // template surat, dan penandatangan kosong. Akibatnya tidak ada konsekuensi "Berat"
            // dan menu Buat Surat tidak pernah menampilkan siswa.
            KonsekuensiSeeder::class,
            SuratSeeder::class,

            // Data contoh tambahan (banyak siswa, laporan, poin, tindak lanjut, surat).
            DataDummySeeder::class,
        ]);
    }
}
