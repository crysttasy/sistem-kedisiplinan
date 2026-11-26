<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class InitialUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $roles = [
                [
                    'nama_role' => 'Admin',
                    'deskripsi' => 'Mengelola data master dan konfigurasi sistem.',
                ],
                [
                    'nama_role' => 'OSIS',
                    'deskripsi' => 'Membuat dan memantau laporan dugaan pelanggaran.',
                ],
                [
                    'nama_role' => 'Guru Mata Pelajaran',
                    'deskripsi' => 'Membuat laporan dugaan pelanggaran siswa.',
                ],
                [
                    'nama_role' => 'Guru Piket/Kesiswaan',
                    'deskripsi' => 'Memeriksa laporan dan mengelola tindak lanjut pelanggaran.',
                ],
                [
                    'nama_role' => 'Wali Kelas',
                    'deskripsi' => 'Memantau riwayat dan rekap kedisiplinan siswa.',
                ],
            ];

            foreach ($roles as $role) {
                DB::table('roles')->updateOrInsert(
                    ['nama_role' => $role['nama_role']],
                    [
                        'deskripsi' => $role['deskripsi'],
                        'updated_at' => now(),
                    ]
                );
            }

            $admin = User::firstOrCreate(
                ['username' => 'admin'],
                [
                    'name' => 'Administrator',
                    'email' => null,
                    'password' => Hash::make('Admin123!'),
                    'status' => 'aktif',
                ]
            );

            $adminRole = DB::table('roles')
                ->where('nama_role', 'Admin')
                ->first();

            DB::table('user_roles')->updateOrInsert(
                [
                    'user_id' => $admin->id,
                    'role_id' => $adminRole->id,
                ],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });
    }
}
