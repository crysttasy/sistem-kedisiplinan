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
                'perihal'               => 'Panggilan Orang Tua/Wali Siswa',
                'isi_template'          => <<<'TXT'
Yth. Bapak/Ibu Orang Tua/Wali dari
Nama  : {{nama_siswa}}
NIS   : {{nis}}
Kelas : {{kelas}}

Dengan hormat,

Berdasarkan catatan kedisiplinan {{nama_sekolah}}, putra/putri Bapak/Ibu tercatat melakukan pelanggaran sebagai berikut:

{{daftar_pelanggaran}}

Sehubungan dengan hal tersebut, kami mohon kehadiran Bapak/Ibu di sekolah untuk berdiskusi bersama pihak Kesiswaan. Waktu pertemuan akan disampaikan oleh pihak sekolah.

Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.
TXT,
                'tanggal_mulai_berlaku' => now()->toDateString(),
                'status'                => 'aktif',
                'created_at'            => now(),
                'updated_at'            => now(),
            ]);
        }

        if (! DB::table('penandatangan_surat')->exists()) {
            DB::table('penandatangan_surat')->insert([
                'nama_penandatangan'    => '(Isi nama Kepala Sekolah)',
                'jabatan'               => 'Kepala Sekolah',
                'tanggal_mulai_berlaku' => now()->toDateString(),
                'status'                => 'aktif',
                'created_at'            => now(),
                'updated_at'            => now(),
            ]);
        }
    }
}