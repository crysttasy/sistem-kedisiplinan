<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mengatur hubungan antar data master:
 *  - nonaktifkan(): bila satu data dinonaktifkan, data yang bergantung padanya ikut nonaktif.
 *  - hapus(): data yang sudah nonaktif bisa dihapus. Data turunan berupa konfigurasi ikut dibersihkan,
 *    sedangkan data riwayat (laporan, poin, surat, tindak lanjut) tidak pernah dihapus diam-diam.
 */
final class DataBerantai
{
    /** tabel induk => daftar [tabel anak, kolom penghubung] yang ikut nonaktif */
    private const ANAK = [
        'angkatan'             => [['kelas', 'angkatan_id']],
        'kelas'                => [['penugasan_wali_kelas', 'kelas_id'], ['riwayat_kelas_siswa', 'kelas_id']],
        'guru'                 => [['penugasan_wali_kelas', 'guru_id']],
        'siswa'                => [['anggota_osis', 'siswa_id'], ['riwayat_kelas_siswa', 'siswa_id']],
        'periode_osis'         => [['anggota_osis', 'periode_osis_id']],
        'jabatan_osis'         => [['anggota_osis', 'jabatan_osis_id']],
        'seksi_bidang_osis'    => [['anggota_osis', 'seksi_bidang_osis_id']],
        'kategori_pelanggaran' => [['jenis_pelanggaran', 'kategori_pelanggaran_id']],
        'periode_poin'         => [['aturan_konsekuensi', 'periode_poin_id']],
        'jenis_surat'          => [['template_surat', 'jenis_surat_id']],
    ];

    private const LABEL = [
        'angkatan' => 'angkatan', 'kelas' => 'kelas', 'penugasan_wali_kelas' => 'penugasan wali kelas',
        'riwayat_kelas_siswa' => 'keanggotaan kelas siswa', 'anggota_osis' => 'anggota OSIS',
        'jenis_pelanggaran' => 'jenis pelanggaran', 'aturan_konsekuensi' => 'aturan konsekuensi',
        'template_surat' => 'template surat', 'akun' => 'akun login',
    ];

    /** Nama tabel penghalang di pesan error database => sebutan yang mudah dipahami. */
    private const PENGHALANG = [
        'laporan_pelanggaran'  => 'laporan pelanggaran',
        'riwayat_pelanggaran'  => 'riwayat pelanggaran dan poin siswa',
        'detail_tindak_lanjut' => 'tindak lanjut siswa',
        'surat'                => 'surat yang sudah dibuat',
        'detail_surat_pelanggaran' => 'surat yang sudah dibuat',
        'riwayat_kelas_siswa'  => 'riwayat kelas siswa',
        'penugasan_wali_kelas' => 'penugasan wali kelas',
        'anggota_osis'         => 'anggota OSIS',
        'users'                => 'akun login',
        'bobot_poin'           => 'bobot poin',
    ];

    // ------------------------------------------------------------------ nonaktif berantai

    /**
     * Nonaktifkan semua data turunan. Mengembalikan jumlah data per jenis yang ikut nonaktif.
     *
     * @return array<string,int>
     */
    public static function nonaktifkan(string $tabel, int $id): array
    {
        $hasil = [];
        self::turun($tabel, $id, $hasil);

        // Akun login milik guru/siswa ikut nonaktif, kecuali akun Admin agar tidak terkunci.
        if (in_array($tabel, ['guru', 'siswa'], true)) {
            $userId = DB::table($tabel)->where('id', $id)->value('user_id');
            if ($userId && ! self::adaRoleAdmin((int) $userId)) {
                $n = DB::table('users')->where('id', $userId)->where('status', '!=', 'nonaktif')
                    ->update(['status' => 'nonaktif', 'updated_at' => now()]);
                if ($n) {
                    $hasil['akun'] = ($hasil['akun'] ?? 0) + $n;
                }
            }
        }

        return $hasil;
    }

    /** Kalimat ringkas untuk pesan sukses, contoh: "3 kelas dan 1 akun login ikut dinonaktifkan." */
    public static function ringkasan(array $hasil): ?string
    {
        $bagian = [];
        foreach ($hasil as $kunci => $jumlah) {
            if ($jumlah > 0) {
                $bagian[] = $jumlah . ' ' . (self::LABEL[$kunci] ?? str_replace('_', ' ', $kunci));
            }
        }

        if (! $bagian) {
            return null;
        }

        $terakhir = array_pop($bagian);
        $daftar   = $bagian ? implode(', ', $bagian) . ' dan ' . $terakhir : $terakhir;

        return 'Data terkait ikut dinonaktifkan: ' . $daftar . '.';
    }

    private static function turun(string $tabel, int $id, array &$hasil): void
    {
        foreach (self::ANAK[$tabel] ?? [] as [$anak, $fk]) {
            if (! Schema::hasTable($anak) || ! Schema::hasColumn($anak, 'status')) {
                continue;
            }

            $q = DB::table($anak)->where($fk, $id)->where('status', '!=', 'nonaktif');
            if (Schema::hasColumn($anak, 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            $ids = $q->pluck('id');
            if ($ids->isEmpty()) {
                continue;
            }

            DB::table($anak)->whereIn('id', $ids)->update(['status' => 'nonaktif', 'updated_at' => now()]);
            $hasil[$anak] = ($hasil[$anak] ?? 0) + $ids->count();

            foreach ($ids as $anakId) {
                self::turun($anak, (int) $anakId, $hasil);
            }
        }
    }

    // ------------------------------------------------------------------ hapus

    /**
     * Hapus satu data master. Mengembalikan pesan error, atau null bila berhasil.
     */
    public static function hapus(string $tabel, int $id): ?string
    {
        $row = DB::table($tabel)->where('id', $id)->first();

        if (! $row) {
            return 'Data tidak ditemukan.';
        }

        if ($tabel === 'tahun_ajaran' && ! empty($row->is_aktif)) {
            return 'Tahun ajaran yang sedang aktif tidak bisa dihapus. Aktifkan tahun ajaran lain dulu.';
        }

        // Data yang masih aktif dan punya turunan harus dinonaktifkan dulu supaya turunannya ikut nonaktif.
        if (isset($row->status) && $row->status === 'aktif' && self::punyaTurunan($tabel, $id)) {
            return 'Data ini masih aktif dan punya data terkait. Nonaktifkan dulu lewat menu Ubah '
                . '(data terkait ikut nonaktif otomatis), setelah itu baru bisa dihapus.';
        }

        try {
            DB::transaction(function () use ($tabel, $id, $row) {
                self::bersihkanTurunan($tabel, $id);
                self::hapusBaris($tabel, $row);
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            return self::pesanTerpakai($e);
        }

        return null;
    }

    private static function punyaTurunan(string $tabel, int $id): bool
    {
        foreach (self::ANAK[$tabel] ?? [] as [$anak, $fk]) {
            if (! Schema::hasTable($anak)) {
                continue;
            }

            $q = DB::table($anak)->where($fk, $id);
            if (Schema::hasColumn($anak, 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            if ($q->exists()) {
                return true;
            }
        }

        return false;
    }

    /** Hapus turunan yang hanya berupa konfigurasi. Data riwayat sengaja dibiarkan. */
    private static function bersihkanTurunan(string $tabel, int $id): void
    {
        switch ($tabel) {
            case 'angkatan':
                DB::table('kelas')->where('angkatan_id', $id)->update(['angkatan_id' => null, 'updated_at' => now()]);
                break;

            case 'kelas':
                DB::table('penugasan_wali_kelas')->where('kelas_id', $id)->delete();
                break;

            case 'guru':
                DB::table('penugasan_wali_kelas')->where('guru_id', $id)->delete();
                DB::table('detail_piket_guru')->where('guru_id', $id)->delete();
                break;

            case 'siswa':
                self::hapusAnggotaOsis(DB::table('anggota_osis')->where('siswa_id', $id)->pluck('id')->all());
                break;

            case 'periode_osis':
                self::hapusAnggotaOsis(DB::table('anggota_osis')->where('periode_osis_id', $id)->pluck('id')->all());
                $jadwalIds = DB::table('jadwal_piket_osis')->where('periode_osis_id', $id)->pluck('id');
                DB::table('detail_piket_osis')->whereIn('jadwal_piket_osis_id', $jadwalIds)->delete();
                DB::table('jadwal_piket_osis')->where('periode_osis_id', $id)->delete();
                break;

            case 'jabatan_osis':
                self::hapusAnggotaOsis(DB::table('anggota_osis')->where('jabatan_osis_id', $id)->pluck('id')->all());
                break;

            case 'seksi_bidang_osis':
                self::hapusAnggotaOsis(DB::table('anggota_osis')->where('seksi_bidang_osis_id', $id)->pluck('id')->all());
                break;

            case 'anggota_osis':
                self::hapusAnggotaOsis([$id], false);
                break;

            case 'kategori_pelanggaran':
                DB::table('jenis_pelanggaran')->where('kategori_pelanggaran_id', $id)->whereNull('deleted_at')
                    ->update(['deleted_at' => now(), 'updated_at' => now()]);
                break;

            case 'periode_poin':
                DB::table('aturan_konsekuensi')->where('periode_poin_id', $id)->delete();
                break;

            case 'konsekuensi':
                DB::table('aturan_konsekuensi_detail')->where('konsekuensi_id', $id)->delete();
                break;

            case 'jenis_surat':
                DB::table('template_surat')->where('jenis_surat_id', $id)->delete();
                break;

            case 'tahun_ajaran':
                DB::table('penugasan_wali_kelas')->where('tahun_ajaran_id', $id)->delete();
                DB::table('jadwal_piket_guru')->where('tahun_ajaran_id', $id)->delete();
                foreach (DB::table('periode_osis')->where('tahun_ajaran_id', $id)->pluck('id') as $pid) {
                    self::bersihkanTurunan('periode_osis', (int) $pid);
                    DB::table('periode_osis')->where('id', $pid)->delete();
                }
                foreach (DB::table('periode_poin')->where('tahun_ajaran_id', $id)->pluck('id') as $pid) {
                    self::bersihkanTurunan('periode_poin', (int) $pid);
                    DB::table('periode_poin')->where('id', $pid)->delete();
                }
                DB::table('riwayat_kelas_siswa')->where('tahun_ajaran_id', $id)->delete();
                break;
        }
    }

    private static function hapusAnggotaOsis(array $ids, bool $hapusAnggota = true): void
    {
        if (! $ids) {
            return;
        }

        DB::table('detail_piket_osis')->whereIn('anggota_osis_id', $ids)->delete();

        if ($hapusAnggota) {
            DB::table('anggota_osis')->whereIn('id', $ids)->delete();
        }
    }

    private static function hapusBaris(string $tabel, object $row): void
    {
        if (Schema::hasColumn($tabel, 'deleted_at')) {
            $data = ['deleted_at' => now()];

            if (Schema::hasColumn($tabel, 'updated_at')) {
                $data['updated_at'] = now();
            }
            if (in_array($tabel, ['guru', 'siswa'], true)) {
                $data['user_id'] = null;          // tautan akun dilepas, akun login tidak ikut dihapus
            }
            if ($tabel === 'kategori_pelanggaran') {
                $data['kode_kategori'] = null;    // kode bisa dipakai lagi
            }

            DB::table($tabel)->where('id', $row->id)->update($data);

            return;
        }

        DB::table($tabel)->where('id', $row->id)->delete();
    }

    /** Pesan ramah untuk kegagalan karena data riwayat masih memakainya. */
    public static function pesanTerpakai(QueryException $e): string
    {
        $penghalang = null;

        if (preg_match('/foreign key constraint fails \(`[^`]+`\.`([^`]+)`/i', $e->getMessage(), $m)) {
            $penghalang = self::PENGHALANG[$m[1]] ?? str_replace('_', ' ', $m[1]);
        }

        return 'Data ini tidak bisa dihapus karena masih dipakai oleh '
            . ($penghalang ?: 'data riwayat')
            . '. Data riwayat sengaja dipertahankan, jadi biarkan statusnya nonaktif.';
    }

    // ------------------------------------------------------------------ kunci ubah (sama seperti kunci hapus)

    /**
     * Kolom yang terkunci bila data sudah dipakai oleh data riwayat. Status (aktif/nonaktif) dan
     * tanggal berakhir tidak pernah dikunci supaya data lama masih bisa dipensiunkan.
     */
    private const KOLOM_KUNCI = [
        'tahun_ajaran'         => ['nama_tahun_ajaran', 'tanggal_mulai', 'tanggal_selesai'],
        'angkatan'             => ['nomor_angkatan', 'tahun_masuk'],
        'kelas'                => ['nama_kelas', 'tingkat', 'jurusan', 'angkatan_id'],
        'siswa'                => ['nis', 'nisn', 'nama_siswa'],
        'kategori_pelanggaran' => ['nama_kategori', 'kode_kategori'],
        'jenis_pelanggaran'    => ['kode_pelanggaran', 'nama_pelanggaran', 'kategori_pelanggaran_id', 'tingkat_pelanggaran'],
        'konsekuensi'          => ['kode_konsekuensi', 'nama_konsekuensi', 'tingkat'],
        'periode_poin'         => ['nama_periode', 'tanggal_mulai', 'tanggal_selesai', 'tahun_ajaran_id'],
        'jenis_surat'          => ['kode_surat', 'nama_jenis_surat'],
        'template_surat'       => ['jenis_surat_id', 'nama_template', 'versi', 'perihal', 'isi_template'],
        'penandatangan_surat'  => ['pangkat_golongan'],
    ];

    /** Keterangan tambahan agar admin tahu apa yang masih boleh dilakukan. */
    private const CATATAN_KUNCI = [
        'jenis_pelanggaran'   => 'Bobot poin tetap bisa diubah: nilai baru berlaku sejak tanggal yang dipilih dan poin lama tidak berubah.',
        'template_surat'      => 'Butuh isi baru? Buat template baru dengan versi berikutnya, lalu nonaktifkan atau akhiri masa berlaku template ini.',
        'penandatangan_surat' => 'Ada pergantian pejabat? Tambah penandatangan baru, masa berlaku yang lama otomatis diakhiri.',
    ];

    /**
     * Mengembalikan info kunci bila data ini sudah dipakai riwayat, atau null bila bebas diubah.
     *
     * @return array{kolom: string[], oleh: string, pesan: string, catatan: ?string}|null
     */
    public static function kunci(string $tabel, int $id): ?array
    {
        $kolom = self::KOLOM_KUNCI[$tabel] ?? null;

        if (! $kolom || ! $id) {
            return null;
        }

        $oleh = self::terpakaiOleh($tabel, $id);

        if (! $oleh) {
            return null;
        }

        return [
            'kolom'   => $kolom,
            'oleh'    => $oleh,
            'pesan'   => 'Data ini sudah dipakai oleh ' . $oleh . ', jadi isinya tidak bisa diubah. '
                . 'Yang masih bisa diubah hanya statusnya (aktif/nonaktif).',
            'catatan' => self::CATATAN_KUNCI[$tabel] ?? null,
        ];
    }

    /** Sebutan data riwayat yang memakai data ini, atau null bila belum dipakai. */
    public static function terpakaiOleh(string $tabel, int $id): ?string
    {
        $langsung = [
            'tahun_ajaran'        => [['riwayat_kelas_siswa', 'tahun_ajaran_id', 'riwayat kelas siswa']],
            'kelas'               => [['riwayat_kelas_siswa', 'kelas_id', 'riwayat kelas siswa']],
            'siswa'               => [['laporan_pelanggaran', 'siswa_id', 'laporan pelanggaran'],
                                      ['riwayat_pelanggaran', 'siswa_id', 'riwayat poin siswa'],
                                      ['surat', 'siswa_id', 'surat']],
            'jenis_pelanggaran'   => [['laporan_pelanggaran', 'jenis_pelanggaran_id', 'laporan pelanggaran'],
                                      ['riwayat_pelanggaran', 'jenis_pelanggaran_id', 'riwayat pelanggaran siswa']],
            'konsekuensi'         => [['detail_tindak_lanjut', 'konsekuensi_id', 'tindak lanjut siswa']],
            'periode_poin'        => [['riwayat_pelanggaran', 'periode_poin_id', 'riwayat pelanggaran siswa']],
            'template_surat'      => [['surat', 'template_surat_id', 'surat yang sudah dibuat']],
            'penandatangan_surat' => [['surat', 'penandatangan_surat_id', 'surat yang sudah dibuat']],
        ];

        foreach ($langsung[$tabel] ?? [] as [$tbl, $fk, $label]) {
            if (Schema::hasTable($tbl) && DB::table($tbl)->where($fk, $id)->exists()) {
                return $label;
            }
        }

        // Dipakai tidak langsung, lewat data turunannya.
        switch ($tabel) {
            case 'angkatan':
                $kelas = DB::table('kelas')->where('angkatan_id', $id)->pluck('id');
                if ($kelas->isNotEmpty() && DB::table('riwayat_kelas_siswa')->whereIn('kelas_id', $kelas)->exists()) {
                    return 'riwayat kelas siswa';
                }
                break;

            case 'kategori_pelanggaran':
                $jenis = DB::table('jenis_pelanggaran')->where('kategori_pelanggaran_id', $id)->pluck('id');
                if ($jenis->isNotEmpty()
                    && (DB::table('laporan_pelanggaran')->whereIn('jenis_pelanggaran_id', $jenis)->exists()
                        || DB::table('riwayat_pelanggaran')->whereIn('jenis_pelanggaran_id', $jenis)->exists())) {
                    return 'laporan pelanggaran';
                }
                break;

            case 'jenis_surat':
                $template = DB::table('template_surat')->where('jenis_surat_id', $id)->pluck('id');
                if ($template->isNotEmpty() && DB::table('surat')->whereIn('template_surat_id', $template)->exists()) {
                    return 'surat yang sudah dibuat';
                }
                break;
        }

        return null;
    }

    /** Kunci untuk halaman ubah yang sedang dibuka (dipakai layout untuk mengunci kolom di form). */
    public static function kunciHalaman(\Illuminate\Http\Request $request): ?array
    {
        $sasaran = \App\Http\Middleware\CatatAktivitasSistem::sasaran($request);

        if (! $sasaran || $sasaran['aksi'] !== 'edit') {
            return null;
        }

        return self::kunci($sasaran['tabel'], $sasaran['id']);
    }

    /**
     * Daftar kolom terkunci yang nilainya hendak diubah lewat request ini.
     *
     * @return string[]
     */
    public static function kolomTerkunciBerubah(array $kunci, array $nilaiLama, \Illuminate\Http\Request $request): array
    {
        $berubah = [];

        foreach ($kunci['kolom'] as $kolom) {
            if (! $request->has($kolom) || ! array_key_exists($kolom, $nilaiLama)) {
                continue;
            }

            if (! self::sama($request->input($kolom), $nilaiLama[$kolom])) {
                $berubah[] = $kolom;
            }
        }

        return $berubah;
    }

    private static function sama($baru, $lama): bool
    {
        $a = trim((string) ($baru ?? ''));
        $b = trim((string) ($lama ?? ''));

        if ($a === $b) {
            return true;
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $a) && preg_match('/^\d{4}-\d{2}-\d{2}/', $b)) {
            return substr($a, 0, 10) === substr($b, 0, 10);
        }

        if (is_numeric($a) && is_numeric($b)) {
            return (float) $a === (float) $b;
        }

        // Pergantian baris dari browser (CRLF) tidak dianggap perubahan.
        return str_replace("\r\n", "\n", $a) === str_replace("\r\n", "\n", $b);
    }

    private static function adaRoleAdmin(int $userId): bool
    {
        return DB::table('user_roles as ur')
            ->join('roles as r', 'r.id', '=', 'ur.role_id')
            ->where('ur.user_id', $userId)
            ->where('r.nama_role', 'Admin')
            ->exists();
    }
}
