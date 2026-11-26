<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;
use App\Models\Role;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $dataGuru = [
                [
                    'nip' => 'DUMMY001',
                    'nama_guru' => 'Andi Pratama',
                    'username' => 'guru.mapel',
                    'email' => 'guru.mapel@example.test',
                    'role' => 'Guru Mata Pelajaran',
                ],
                [
                    'nip' => 'DUMMY002',
                    'nama_guru' => 'Budi Santoso',
                    'username' => 'guru.kesiswaan',
                    'email' => 'guru.kesiswaan@example.test',
                    'role' => 'Guru Piket/Kesiswaan',
                ],
                [
                    'nip' => 'DUMMY003',
                    'nama_guru' => 'Citra Lestari',
                    'username' => 'wali.kelas',
                    'email' => 'wali.kelas@example.test',
                    'role' => 'Wali Kelas',
                ],
            ];

            foreach ($dataGuru as $data) {

                $user = User::firstOrCreate(
                    ['username' => $data['username']],
                    [
                        'name' => $data['nama_guru'],
                        'email' => $data['email'],
                        'password' => Hash::make('Guru123!'),
                        'status' => 'aktif',
                    ]
                );

                $guru = Guru::firstOrCreate(
                    ['nip' => $data['nip']],
                    [
                        'nama_guru' => $data['nama_guru'],
                        'email' => $data['email'],
                        'user_id' => $user->id,
                        'status' => 'aktif',
                    ]
                );

                $role = Role::where(
                    'nama_role',
                    $data['role']
                )->firstOrFail();

                $user->roles()->syncWithoutDetaching([$role->id]);
            }
        });
    }
}
