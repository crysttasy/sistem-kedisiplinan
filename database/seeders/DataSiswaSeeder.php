<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Role;

class DataSiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $tahunAjaran = DB::table('tahun_ajaran')
                ->where('nama_tahun_ajaran', '2026/2027')
                ->first();

            $kelas = DB::table('kelas')
                ->where('nama_kelas', 'VII A')
                ->first();

            if (!$tahunAjaran || !$kelas) {
                throw new \RuntimeException(
                    'Data tahun ajaran atau kelas belum tersedia.'
                );
            }

            $dataSiswa = [
                [
                    'nis' => 'DUMMY001',
                    'nisn' => '0000000001',
                    'nama_siswa' => 'Aditya Pratama',
                    'jenis_kelamin' => 'Laki-laki',
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => '2013-01-15',
                    'alamat' => 'Bandung',
                    'nomor_telepon' => '080000000001',
                ],
                [
                    'nis' => 'DUMMY002',
                    'nisn' => '0000000002',
                    'nama_siswa' => 'Nabila Putri',
                    'jenis_kelamin' => 'Perempuan',
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => '2013-03-20',
                    'alamat' => 'Bandung',
                    'nomor_telepon' => '080000000002',
                ],
                [
                    'nis' => 'DUMMY003',
                    'nisn' => '0000000003',
                    'nama_siswa' => 'Rizky Ramadhan',
                    'jenis_kelamin' => 'Laki-laki',
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => '2013-06-10',
                    'alamat' => 'Bandung',
                    'nomor_telepon' => '080000000003',
                ],
            ];

            foreach ($dataSiswa as $index => $data) {
                $userId = null;

                // Akun OSIS untuk siswa pertama.
                if ($index === 0) {
                    $user = User::firstOrCreate(
                        ['username' => 'osis.siswa01'],
                        [
                            'name' => $data['nama_siswa'],
                            'email' => 'osis.siswa01@example.test',
                            'password' => Hash::make('Osis123!'),
                            'status' => 'aktif',
                        ]
                    );

                    $role = Role::where(
                        'nama_role',
                        'OSIS'
                    )->firstOrFail();

                    $user->roles()->syncWithoutDetaching([$role->id]);

                    $userId = $user->id;
                }

                $siswa = Siswa::updateOrCreate(
                    ['nis' => $data['nis']],
                    array_merge($data, [
                        'user_id' => $userId,
                        'status' => 'aktif',
                    ])
                );

                DB::table('riwayat_kelas_siswa')->updateOrInsert(
                    [
                        'siswa_id' => $siswa->id,
                        'tahun_ajaran_id' => $tahunAjaran->id,
                    ],
                    [
                        'kelas_id' => $kelas->id,
                        'tanggal_mulai' => '2026-07-01',
                        'tanggal_selesai' => null,
                        'status' => 'aktif',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        });
    }
}
