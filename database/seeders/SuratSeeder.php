<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SuratSeeder extends Seeder
{
    public function run(): void
    {
        $jenis = DB::table('jenis_surat')->where('kode_surat', 'PANGGIL_ORTU')->first();

        if (! $jenis) {
            $id = DB::table('jenis_surat')->insertGetId([
                'kode_surat'       => 'PANGGIL_ORTU',
                'nama_jenis_surat' => 'Surat Panggilan Orang Tua/Wali',
                'deskripsi'        => 'Pemanggilan orang tua/wali terkait pelanggaran siswa.',
                'status'           => 'aktif',
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        } else {
            $id = $jenis->id;
        }

        if (! DB::table('template_surat')->where('jenis_surat_id', $id)->exists()) {
            DB::table('template_surat')->insert([
                'jenis_surat_id'        => $id,
                'nama_template'         => 'Panggilan Orang Tua (contoh)',
                'versi'                 => '1.0',
                'perihal'               => 'Pemanggilan Orang Tua/Wali Siswa',
                'isi_template'          => <<<'TXT'
Kepada Yth.
Bapak/Ibu Orang Tua/Wali dari
{{nama_siswa}}
Kelas {{kelas}} (NIS {{nis}})
di Tempat

Dengan hormat,

Untuk menjalin hubungan dan komunikasi yang baik antara orang tua/wali siswa dengan pihak {{nama_sekolah}}, serta sebagai wujud tanggung jawab bersama dalam mendidik putra/putri Bapak/Ibu, kami memberitahukan bahwa berdasarkan catatan kedisiplinan, putra/putri Bapak/Ibu tercatat melakukan pelanggaran tata tertib sebagai berikut:

{{daftar_pelanggaran}}

Sehubungan dengan hal tersebut, kami mengundang Bapak/Ibu untuk hadir ke sekolah pada:

Hari/Tanggal : {{hari_panggilan}}, {{tanggal_panggilan}}
Pukul : {{jam_panggilan}} WIB
Tempat : {{tempat_panggilan}}

Demikian surat pemberitahuan ini kami sampaikan agar dapat diketahui oleh orang tua/wali siswa. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.
TXT,
                'tanggal_mulai_berlaku' => now()->toDateString(),
                'status'                => 'aktif',
                'created_at'            => now(),
                'updated_at'            => now(),
            ]);
        }

        // Kepala Sekolah ditetapkan dari data guru (kolom jabatan), lalu penandatangan ditautkan ke guru itu.
        $kepala = DB::table('guru')->whereNull('deleted_at')->where('jabatan', 'Kepala Sekolah')->first();

        if (! $kepala) {
            $nip = '196805121993031004';

            DB::table('guru')->updateOrInsert(
                ['nip' => $nip],
                [
                    'nama_guru' => 'Hendra Gunawan', 'gelar_depan' => 'Drs.', 'gelar_belakang' => 'M.Pd.',
                    'jenis_kelamin' => 'Laki-laki', 'jabatan' => 'Kepala Sekolah',
                    'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
                ]
            );

            $kepala = DB::table('guru')->where('nip', $nip)->first();
        }

        if (! DB::table('penandatangan_surat')->exists() && $kepala) {
            $nama = trim(trim(($kepala->gelar_depan ?? '') . ' ' . $kepala->nama_guru)
                . ($kepala->gelar_belakang ? ', ' . $kepala->gelar_belakang : ''));

            DB::table('penandatangan_surat')->insert([
                'guru_id'               => $kepala->id,
                'nama_penandatangan'    => $nama,
                'jabatan'               => 'Kepala Sekolah',
                'nip'                   => $kepala->nip,
                'pangkat_golongan'      => 'Pembina Tk. I, IV/b',
                'tanggal_mulai_berlaku' => now()->toDateString(),
                'status'                => 'aktif',
                'created_at'            => now(),
                'updated_at'            => now(),
            ]);
        }
    }
}