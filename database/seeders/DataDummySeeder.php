<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Data CONTOH tambahan untuk pengujian dan perbandingan tampilan.
 * Aman dijalankan ulang: siswa/guru memakai updateOrInsert, laporan dilewati bila sudah ada.
 *
 * Isi:
 *  - 5 kelas, 6 guru, 36 siswa, 3 akun OSIS, wali kelas tiap kelas
 *  - laporan dengan berbagai jumlah poin (tiap tingkat aturan konsekuensi)
 *  - tindak lanjut dengan berbagai status, termasuk konsekuensi "Berat"
 *  - surat berstatus draft dan diterbitkan
 *  - foto bukti contoh (dibuat otomatis)
 */
class DataDummySeeder extends Seeder
{
    private const PENANDA = 'Data contoh (seeder).';

    public function run(): void
    {
        $tahun = DB::table('tahun_ajaran')->where('nama_tahun_ajaran', '2026/2027')->first();
        if (! $tahun) {
            throw new \RuntimeException('Tahun ajaran 2026/2027 belum tersedia.');
        }

        DB::transaction(function () use ($tahun) {
            $kelasId  = $this->kelas();
            $guru     = $this->guru();
            $this->waliKelas($tahun->id, $kelasId, $guru);
            $siswa    = $this->siswa($tahun->id, $kelasId);
            $pelapor  = $this->akunPelapor($siswa, $guru);

            if (DB::table('laporan_pelanggaran')->where('kronologi', self::PENANDA)->exists()) {
                return; // laporan contoh sudah pernah dibuat
            }

            $this->laporan($siswa, $pelapor);
        });
    }

    // ------------------------------------------------------------------ kelas, guru, siswa

    private function kelas(): array
    {
        $now = now();
        $data = [
            ['VII A', 'VII'], ['VII B', 'VII'], ['VIII A', 'VIII'], ['VIII B', 'VIII'], ['IX A', 'IX'],
        ];

        foreach ($data as [$nama, $tingkat]) {
            DB::table('kelas')->updateOrInsert(
                ['nama_kelas' => $nama],
                ['tingkat' => $tingkat, 'jurusan' => null, 'keterangan' => 'Data sementara untuk pengujian sistem.',
                 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now]
            );
        }

        return DB::table('kelas')->whereIn('nama_kelas', array_column($data, 0))->pluck('id', 'nama_kelas')->all();
    }

    private function guru(): array
    {
        $daftar = [
            // [nip, nama, username, role, jk]
            ['DUMMY004', 'Dewi Anggraini',   'guru.mapel2',      'Guru Mata Pelajaran',  'Perempuan'],
            ['DUMMY005', 'Eko Prasetyo',     'guru.mapel3',      'Guru Mata Pelajaran',  'Laki-laki'],
            ['DUMMY006', 'Fitri Handayani',  'wali.kelas2',      'Wali Kelas',           'Perempuan'],
            ['DUMMY007', 'Gunawan Setiadi',  'wali.kelas3',      'Wali Kelas',           'Laki-laki'],
            ['DUMMY008', 'Hesti Rahmawati',  'wali.kelas4',      'Wali Kelas',           'Perempuan'],
            ['DUMMY009', 'Irwan Maulana',    'wali.kelas5',      'Wali Kelas',           'Laki-laki'],
            ['DUMMY010', 'Joko Susilo',      'guru.kesiswaan2',  'Guru Piket/Kesiswaan', 'Laki-laki'],
        ];

        $hasil = [
            'Andi Pratama'   => $this->idGuru('Andi Pratama'),
            'Budi Santoso'   => $this->idGuru('Budi Santoso'),
            'Citra Lestari'  => $this->idGuru('Citra Lestari'),
        ];

        foreach ($daftar as [$nip, $nama, $username, $role, $jk]) {
            $user = User::firstOrCreate(
                ['username' => $username],
                ['name' => $nama, 'email' => $username . '@example.test',
                 'password' => Hash::make('Guru123!'), 'status' => 'aktif']
            );
            $user->roles()->syncWithoutDetaching([Role::where('nama_role', $role)->firstOrFail()->id]);

            $guru = DB::table('guru')->where('nip', $nip)->first();
            if (! $guru) {
                $id = DB::table('guru')->insertGetId([
                    'nip' => $nip, 'nama_guru' => $nama, 'jenis_kelamin' => $jk,
                    'email' => $username . '@example.test', 'user_id' => $user->id,
                    'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
                ]);
            } else {
                $id = $guru->id;
            }
            $hasil[$nama] = $id;
        }

        return $hasil;
    }

    private function idGuru(string $nama): ?int
    {
        return DB::table('guru')->where('nama_guru', $nama)->value('id');
    }

    private function waliKelas(int $tahunId, array $kelasId, array $guru): void
    {
        $peta = [
            'VII A'  => 'Citra Lestari',
            'VII B'  => 'Fitri Handayani',
            'VIII A' => 'Gunawan Setiadi',
            'VIII B' => 'Hesti Rahmawati',
            'IX A'   => 'Irwan Maulana',
        ];

        foreach ($peta as $namaKelas => $namaGuru) {
            if (empty($guru[$namaGuru]) || empty($kelasId[$namaKelas])) {
                continue;
            }

            DB::table('penugasan_wali_kelas')->updateOrInsert(
                ['kelas_id' => $kelasId[$namaKelas], 'tahun_ajaran_id' => $tahunId],
                ['guru_id' => $guru[$namaGuru], 'tanggal_mulai' => '2026-07-01', 'tanggal_selesai' => null,
                 'status' => 'aktif', 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    /** @return array<int, array{id:int, riwayat:int, nama:string, kelas:string}> daftar siswa berindeks 0..n */
    private function siswa(int $tahunId, array $kelasId): array
    {
        $laki = ['Aditya', 'Bagas', 'Candra', 'Dimas', 'Eka', 'Fajar', 'Galih', 'Hafiz', 'Ilham', 'Johan', 'Kevin', 'Lutfi',
                 'Mario', 'Naufal', 'Oscar', 'Putra', 'Qori', 'Rafi'];
        $perempuan = ['Aisyah', 'Bunga', 'Cantika', 'Dinda', 'Evi', 'Farah', 'Gita', 'Hana', 'Intan', 'Jasmine', 'Kirana',
                      'Laila', 'Maya', 'Nadia', 'Olivia', 'Putri', 'Qonita', 'Rani'];
        $belakang = ['Pratama', 'Wijaya', 'Saputra', 'Nugraha', 'Ramadhan', 'Kusuma', 'Hidayat', 'Permana', 'Firmansyah',
                     'Maharani', 'Lestari', 'Anggraini', 'Safitri', 'Utami', 'Purnama', 'Yulianti', 'Setiawan', 'Gunawan'];

        $kelasUrut = ['VII A', 'VII B', 'VIII A', 'VIII B', 'IX A'];
        $hasil = [];

        // 36 siswa baru: DUMMY004 s.d. DUMMY039. Tiga siswa awal (DUMMY001-003) ikut dipakai di akhir.
        for ($i = 0; $i < 36; $i++) {
            $nomor = $i + 4;
            $nis   = sprintf('DUMMY%03d', $nomor);
            $pria  = $i % 2 === 0;
            $nama  = ($pria ? $laki[intdiv($i, 2) % count($laki)] : $perempuan[intdiv($i, 2) % count($perempuan)])
                   . ' ' . $belakang[($i * 5 + 3) % count($belakang)];
            $kelas = $kelasUrut[$i % 5];

            DB::table('siswa')->updateOrInsert(
                ['nis' => $nis],
                [
                    'nisn' => sprintf('00000000%02d', $nomor), 'nama_siswa' => $nama,
                    'jenis_kelamin' => $pria ? 'Laki-laki' : 'Perempuan',
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => Carbon::create(2011 + ($i % 3), 1 + ($i % 12), 1 + ($i % 27))->toDateString(),
                    'alamat' => 'Bandung', 'nomor_telepon' => sprintf('0811000%04d', $nomor),
                    'status' => 'aktif', 'created_at' => now(), 'updated_at' => now(),
                ]
            );

            $id = DB::table('siswa')->where('nis', $nis)->value('id');
            $this->masukKelas($id, $kelasId[$kelas], $tahunId);

            $hasil[] = ['id' => $id, 'nama' => $nama, 'kelas' => $kelas];
        }

        // Tiga siswa dari DataSiswaSeeder (kelas VII A) ikut dipakai untuk skenario laporan.
        foreach (['DUMMY001', 'DUMMY002', 'DUMMY003'] as $nis) {
            $s = DB::table('siswa')->where('nis', $nis)->first();
            if ($s) {
                $hasil[] = ['id' => $s->id, 'nama' => $s->nama_siswa, 'kelas' => 'VII A'];
            }
        }

        foreach ($hasil as $k => $h) {
            $hasil[$k]['riwayat'] = (int) DB::table('riwayat_kelas_siswa')
                ->where('siswa_id', $h['id'])->where('tahun_ajaran_id', $tahunId)->value('id');
        }

        return $hasil;
    }

    private function masukKelas(int $siswaId, int $kelasId, int $tahunId): void
    {
        DB::table('riwayat_kelas_siswa')->updateOrInsert(
            ['siswa_id' => $siswaId, 'tahun_ajaran_id' => $tahunId],
            ['kelas_id' => $kelasId, 'tanggal_mulai' => '2026-07-01', 'tanggal_selesai' => null,
             'status' => 'aktif', 'created_at' => now(), 'updated_at' => now()]
        );
    }

    /** @return array{osis: int[], guruMapel: int[]} id user pelapor */
    private function akunPelapor(array &$siswa, array $guru): array
    {
        $roleOsis = Role::where('nama_role', 'OSIS')->firstOrFail();
        $osis = [];

        $osisUser = User::where('username', 'osis.siswa01')->first();
        if ($osisUser) {
            $osis[] = $osisUser->id;
        }

        // Dua siswa tambahan menjadi akun OSIS.
        foreach ([0 => 'osis.siswa02', 1 => 'osis.siswa03'] as $idx => $username) {
            $user = User::firstOrCreate(
                ['username' => $username],
                ['name' => $siswa[$idx]['nama'], 'email' => $username . '@example.test',
                 'password' => Hash::make('Osis123!'), 'status' => 'aktif']
            );
            $user->roles()->syncWithoutDetaching([$roleOsis->id]);
            DB::table('siswa')->where('id', $siswa[$idx]['id'])->whereNull('user_id')->update(['user_id' => $user->id]);
            $osis[] = $user->id;
        }

        $guruMapel = User::whereIn('username', ['guru.mapel', 'guru.mapel2', 'guru.mapel3'])->pluck('id')->all();

        return ['osis' => $osis, 'guruMapel' => $guruMapel];
    }

    // ------------------------------------------------------------------ laporan, poin, tindak lanjut, surat

    private function laporan(array $siswa, array $pelapor): void
    {
        $jenis   = DB::table('jenis_pelanggaran')->pluck('id', 'kode_pelanggaran');
        $periode = DB::table('periode_poin')->where('nama_periode', 'like', 'Semester Ganjil%')->first();
        $petugas = User::where('username', 'guru.kesiswaan')->first() ?? User::where('username', 'admin')->first();

        if ($jenis->isEmpty() || ! $periode || ! $petugas) {
            return; // aturan pelanggaran belum ada, laporan contoh dilewati
        }

        /**
         * Skenario per siswa: indeks siswa => [kode pelanggaran => hari yang lalu]
         * Total poin (bobot contoh): KD-01/KD-02/KR-01/KR-02 = 5, KD-03 = 10, TK-01 = 15, TK-03 = 40, TK-02 = 50.
         */
        $skenario = [
            2  => ['KD-01' => 40],                                              //   5 poin
            3  => ['KD-01' => 50, 'KR-01' => 20],                               //  10 -> Pembinaan Awal
            4  => ['KD-03' => 45, 'KD-03.' => 12],                              //  20 -> Pembinaan Awal
            5  => ['TK-01' => 30, 'KD-03' => 8],                                //  25 -> Peringatan Tertulis
            6  => ['KD-01' => 55, 'KR-02' => 35, 'TK-01' => 14, 'KD-02' => 3],  //  30 -> Peringatan Tertulis
            7  => ['TK-02' => 25],                                              //  50 -> Pemanggilan Orang Tua
            8  => ['TK-03' => 28, 'KD-03' => 10, 'KD-01' => 2],                 //  55 -> Pemanggilan Orang Tua
            9  => ['TK-02' => 60, 'TK-01' => 22, 'KD-03' => 9],                 //  75 -> Perjanjian (Berat)
            10 => ['TK-03' => 58, 'TK-01' => 33, 'KD-03' => 15, 'KR-01' => 4, 'KD-01' => 1], // 75 -> Berat
            11 => ['TK-02' => 70, 'TK-03' => 41, 'TK-01' => 19],                // 105 -> Pertimbangan Skorsing (Berat)
            12 => ['TK-02' => 65, 'TK-03' => 36, 'KD-03' => 16, 'TK-01' => 5],  // 115 -> Pertimbangan Skorsing
            13 => ['KD-02' => 6],                                               //   5 poin
            14 => ['KD-03' => 22, 'KR-02' => 9],                                //  15 -> Pembinaan Awal
            15 => ['TK-01' => 18, 'TK-01.' => 7],                               //  30 -> Peringatan Tertulis
            16 => ['TK-03' => 11, 'KD-03' => 4],                                //  50 -> Pemanggilan Orang Tua
            17 => ['KD-01' => 26, 'KD-02' => 13],                               //  10 -> Pembinaan Awal
            18 => ['TK-02' => 38, 'TK-01' => 17, 'KD-03' => 6],                 //  75 -> Berat (surat draft)
        ];

        // Siswa yang sudah ditindaklanjuti: indeks => [status tindak lanjut, kode konsekuensi tambahan]
        $tindakLanjut = [
            4  => 'selesai',
            5  => 'selesai',
            7  => 'berlangsung',
            8  => 'direncanakan',
            9  => 'berlangsung',
            10 => 'direncanakan',
            11 => 'berlangsung',
            12 => 'direncanakan',
            14 => 'selesai',
            16 => 'direncanakan',
            18 => 'berlangsung',
        ];

        $semuaPelapor = [];
        foreach ($pelapor['osis'] as $u) {
            $semuaPelapor[] = [$u, 'OSIS', 'Gerbang Masuk'];
        }
        foreach ($pelapor['guruMapel'] as $u) {
            $semuaPelapor[] = [$u, 'Guru Mata Pelajaran', null];
        }

        $urutPelapor = 0;
        $riwayatTerbaru = []; // indeks siswa => id riwayat terbaru (dasar tindak lanjut)

        foreach ($skenario as $idx => $daftar) {
            $s = $siswa[$idx] ?? null;
            if (! $s) {
                continue;
            }

            foreach ($daftar as $kodeMentah => $hariLalu) {
                $kode = rtrim($kodeMentah, '.');
                if (empty($jenis[$kode])) {
                    continue;
                }

                [$userId, $peran, $lokasi] = $semuaPelapor[$urutPelapor++ % count($semuaPelapor)];
                $lokasi = $lokasi ?? 'Kelas ' . $s['kelas'];
                $waktu  = Carbon::now()->subDays($hariLalu)->setTime(7 + ($urutPelapor % 6), 10 + ($urutPelapor * 7) % 45);

                $riwayatId = $this->catatLaporan($s, (int) $jenis[$kode], $userId, $peran, $lokasi, $waktu, $periode);
                $riwayatTerbaru[$idx] = $riwayatId;
            }
        }

        // Dua laporan yang dikoreksi Kesiswaan (tidak punya poin).
        foreach ([[19, 'KD-02', 'Salah orang, siswa yang dimaksud berada di kelas lain.'],
                  [20, 'KR-01', 'Foto bukti tidak sesuai dengan jenis pelanggaran.']] as [$idx, $kode, $alasan]) {
            $s = $siswa[$idx] ?? null;
            if (! $s || empty($jenis[$kode])) {
                continue;
            }
            [$userId, $peran, $lokasi] = $semuaPelapor[$urutPelapor++ % count($semuaPelapor)];
            $laporanId = $this->buatLaporan($s, (int) $jenis[$kode], $userId, $peran, $lokasi ?? 'Kelas ' . $s['kelas'],
                Carbon::now()->subDays(6), 'dibatalkan', $alasan);
            $this->statusAwal($laporanId, $userId, 'disetujui');
            DB::table('riwayat_status_laporan')->insert([
                'laporan_pelanggaran_id' => $laporanId, 'user_id' => $petugas->id,
                'status_sebelumnya' => 'disetujui', 'status_baru' => 'dibatalkan',
                'keterangan' => 'Dikoreksi Kesiswaan: ' . $alasan,
                'waktu_perubahan' => Carbon::now()->subDays(5), 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $this->tindakLanjut($tindakLanjut, $siswa, $periode->id, $petugas->id);
        $this->surat($siswa, $periode->id, $petugas->id);
    }

    private function catatLaporan(array $s, int $jenisId, int $userId, string $peran, string $lokasi, Carbon $waktu, object $periode): int
    {
        $laporanId = $this->buatLaporan($s, $jenisId, $userId, $peran, $lokasi, $waktu, 'disetujui', null);
        $this->statusAwal($laporanId, $userId, 'disetujui');

        $bobot = DB::table('bobot_poin')
            ->where('jenis_pelanggaran_id', $jenisId)
            ->whereDate('tanggal_mulai_berlaku', '<=', $waktu->toDateString())
            ->orderByDesc('tanggal_mulai_berlaku')
            ->first();

        // Bobot belum ada: laporan tidak mungkin tercatat sebagai poin.
        if (! $bobot) {
            return 0;
        }

        return (int) DB::table('riwayat_pelanggaran')->insertGetId([
            'laporan_pelanggaran_id' => $laporanId, 'siswa_id' => $s['id'], 'jenis_pelanggaran_id' => $jenisId,
            'bobot_poin_id' => $bobot->id, 'periode_poin_id' => $periode->id,
            'poin_diberikan' => $bobot->nilai_poin, 'waktu_kejadian' => $waktu,
            'waktu_disetujui' => $waktu->copy()->addMinutes(1), 'keterangan' => null,
            'created_at' => $waktu, 'updated_at' => $waktu,
        ]);
    }

    private function buatLaporan(array $s, int $jenisId, int $userId, string $peran, string $lokasi, Carbon $waktu, string $status, ?string $alasan): int
    {
        $id = DB::table('laporan_pelanggaran')->insertGetId([
            'user_id' => $userId, 'peran_pelapor' => $peran, 'siswa_id' => $s['id'],
            'riwayat_kelas_siswa_id' => $s['riwayat'], 'jenis_pelanggaran_id' => $jenisId,
            'waktu_kejadian' => $waktu, 'lokasi' => $lokasi, 'kronologi' => self::PENANDA,
            'status' => $status, 'waktu_dilaporkan' => $waktu,
            'dibatalkan_at' => $status === 'dibatalkan' ? Carbon::now()->subDays(5) : null,
            'alasan_pembatalan' => $alasan,
            'created_at' => $waktu, 'updated_at' => $waktu,
        ]);

        $this->buktiContoh($id, 1 + ($id % 3));

        return (int) $id;
    }

    private function statusAwal(int $laporanId, int $userId, string $status): void
    {
        DB::table('riwayat_status_laporan')->insert([
            'laporan_pelanggaran_id' => $laporanId, 'user_id' => $userId,
            'status_sebelumnya' => null, 'status_baru' => $status,
            'keterangan' => 'Laporan dikirim dan poin langsung tercatat.',
            'waktu_perubahan' => now()->subDays(7), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function tindakLanjut(array $peta, array $siswa, int $periodeId, int $petugasId): void
    {
        foreach ($peta as $idx => $status) {
            $s = $siswa[$idx] ?? null;
            if (! $s) {
                continue;
            }

            $riwayat = DB::table('riwayat_pelanggaran')
                ->where('siswa_id', $s['id'])->where('periode_poin_id', $periodeId)
                ->orderByDesc('waktu_kejadian')->orderByDesc('id')->get();
            if ($riwayat->isEmpty()) {
                continue;
            }

            $total = (int) $riwayat->sum('poin_diberikan');
            $aturan = DB::table('aturan_konsekuensi')
                ->where('periode_poin_id', $periodeId)->where('status', 'aktif')
                ->where('poin_minimum', '<=', $total)
                ->where(fn ($q) => $q->whereNull('poin_maksimum')->orWhere('poin_maksimum', '>=', $total))
                ->orderByDesc('poin_minimum')->first();
            if (! $aturan) {
                continue;
            }

            $utama = DB::table('aturan_konsekuensi_detail')
                ->where('aturan_konsekuensi_id', $aturan->id)->orderByDesc('is_utama')->value('konsekuensi_id');
            if (! $utama) {
                continue;
            }

            $dasar   = $riwayat->first();
            $dibuat  = Carbon::parse($dasar->waktu_disetujui)->addDay();
            $selesai = $status === 'selesai';

            DB::table('detail_tindak_lanjut')->updateOrInsert(
                ['riwayat_pelanggaran_id' => $dasar->id, 'konsekuensi_id' => $utama],
                [
                    'petugas_id' => $petugasId, 'catatan' => 'Data contoh.',
                    'tanggal_tindak_lanjut' => $dibuat, 'status' => $status,
                    'tanggal_penyelesaian' => $selesai ? $dibuat->copy()->addDays(5) : null,
                    'hasil_tindak_lanjut' => $selesai ? 'Siswa dan orang tua sudah dibina, perilaku membaik.' : null,
                    'created_at' => $dibuat, 'updated_at' => $dibuat,
                ]
            );
        }
    }

    private function surat(array $siswa, int $periodeId, int $petugasId): void
    {
        $template = DB::table('template_surat')->where('status', 'aktif')->orderBy('id')->first();
        $ttd      = DB::table('penandatangan_surat')->where('status', 'aktif')->orderBy('id')->first();
        $identitas = DB::table('identitas_sekolah')->where('status', 'aktif')->first();

        if (! $template || ! $ttd) {
            return; // SuratSeeder belum dijalankan
        }

        // Siswa dengan konsekuensi Berat. indeks 9 = diterbitkan, 11 = draft, 18 = draft.
        foreach ([9 => 'diterbitkan', 11 => 'draft', 18 => 'draft'] as $idx => $status) {
            $s = $siswa[$idx] ?? null;
            if (! $s) {
                continue;
            }

            $riwayat = DB::table('riwayat_pelanggaran as rp')
                ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
                ->where('rp.siswa_id', $s['id'])->where('rp.periode_poin_id', $periodeId)
                ->orderBy('rp.waktu_kejadian')
                ->get(['rp.id', 'rp.waktu_kejadian', 'j.nama_pelanggaran']);
            if ($riwayat->isEmpty()) {
                continue;
            }

            $tanggal = Carbon::now()->subDays($status === 'diterbitkan' ? 4 : 1);
            $daftar  = $riwayat->values()->map(fn ($r, $i) => ($i + 1) . '. ' . $r->nama_pelanggaran
                . ' (' . Carbon::parse($r->waktu_kejadian)->translatedFormat('d F Y') . ')')->implode("\n");

            $isi = strtr($template->isi_template, [
                '{{nama_siswa}}' => $s['nama'], '{{nis}}' => DB::table('siswa')->where('id', $s['id'])->value('nis') ?? '-',
                '{{kelas}}' => $s['kelas'], '{{nama_sekolah}}' => $identitas->nama_sekolah ?? '',
                '{{tanggal_surat}}' => $tanggal->translatedFormat('d F Y'), '{{daftar_pelanggaran}}' => $daftar,
                '{{hari_panggilan}}' => $tanggal->copy()->addDays(4)->translatedFormat('l'),
                '{{tanggal_panggilan}}' => $tanggal->copy()->addDays(4)->translatedFormat('d F Y'),
                '{{jam_panggilan}}' => '09.00', '{{tempat_panggilan}}' => 'Ruang Kesiswaan',
            ]);

            $urut  = DB::table('surat')->whereYear('tanggal_surat', $tanggal->year)->count() + 1;
            $nomor = sprintf('%03d/KESISWAAN/%s/%d', $urut, $this->romawi($tanggal->month), $tanggal->year);

            $wali = \Illuminate\Support\Facades\Schema::hasColumn('surat', 'nama_wali_kelas')
                ? \App\Support\WaliKelasSurat::untukSiswa($s['id']) : null;

            $suratId = DB::table('surat')->insertGetId(($wali ? [
                'nama_wali_kelas' => $wali['nama'], 'nip_wali_kelas' => $wali['nip'], 'jabatan_wali_kelas' => $wali['jabatan'],
            ] : []) + [
                'template_surat_id' => $template->id, 'siswa_id' => $s['id'], 'dibuat_oleh' => $petugasId,
                'penandatangan_surat_id' => $ttd->id, 'nama_penandatangan' => $ttd->nama_penandatangan,
                'jabatan_penandatangan' => $ttd->jabatan, 'nip_penandatangan' => $ttd->nip,
                'nomor_surat' => $nomor, 'perihal' => $template->perihal ?: 'Pemanggilan Orang Tua/Wali Siswa',
                'tanggal_surat' => $tanggal->toDateString(), 'isi_surat' => $isi, 'status' => $status,
                'waktu_diterbitkan' => $status === 'diterbitkan' ? $tanggal : null,
                'created_at' => $tanggal, 'updated_at' => $tanggal,
            ]);

            foreach ($riwayat as $r) {
                DB::table('detail_surat_pelanggaran')->insert([
                    'surat_id' => $suratId, 'riwayat_pelanggaran_id' => $r->id,
                    'created_at' => $tanggal, 'updated_at' => $tanggal,
                ]);
            }
        }
    }

    private function romawi(int $bulan): string
    {
        return ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$bulan];
    }

    // ------------------------------------------------------------------ foto bukti contoh

    private function buktiContoh(int $laporanId, int $jumlah): void
    {
        for ($n = 1; $n <= $jumlah; $n++) {
            $png  = $this->buatGambar($laporanId, $n);
            $path = "bukti-laporan/{$laporanId}/contoh-{$n}.png";
            Storage::disk('local')->put($path, $png);

            DB::table('bukti_pelanggaran')->insert([
                'laporan_pelanggaran_id' => $laporanId, 'nama_file' => "contoh-{$n}.png", 'path_file' => $path,
                'jenis_file' => 'image/png', 'ukuran_file' => strlen($png),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    /** Gambar PNG contoh 640x480 tanpa GD (hanya zlib), berupa gradasi warna berbeda tiap laporan. */
    private function buatGambar(int $laporanId, int $n): string
    {
        $w = 640;
        $h = 480;
        $palet = [[49, 95, 173], [31, 122, 110], [176, 96, 60], [102, 80, 160], [60, 110, 150]];
        [$r0, $g0, $b0] = $palet[($laporanId + $n) % count($palet)];

        $raw = '';
        for ($y = 0; $y < $h; $y++) {
            $t = $y / $h;
            $r = (int) ($r0 + (235 - $r0) * $t * 0.7);
            $g = (int) ($g0 + (235 - $g0) * $t * 0.7);
            $b = (int) ($b0 + (240 - $b0) * $t * 0.7);
            $raw .= "\x00" . str_repeat(chr($r) . chr($g) . chr($b), $w);
        }

        $chunk = fn (string $tipe, string $data) => pack('N', strlen($data)) . $tipe . $data
            . pack('N', crc32($tipe . $data));

        return "\x89PNG\r\n\x1a\n"
            . $chunk('IHDR', pack('NNCCCCC', $w, $h, 8, 2, 0, 0, 0))
            . $chunk('IDAT', gzcompress($raw, 6))
            . $chunk('IEND', '');
    }
}
