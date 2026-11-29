<?php

namespace App\Http\Middleware;

use App\Support\CatatAktivitas;
use App\Support\CatatKonfigurasi;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencatat setiap tambah/ubah/hapus di menu Admin ke log_aktivitas.
 * Khusus aturan kedisiplinan, nilai sebelum dan sesudah juga masuk riwayat_konfigurasi.
 */
class CatatPerubahanAdmin
{
    private const AKSI = ['store' => 'Tambah', 'update' => 'Ubah', 'destroy' => 'Hapus'];

    private const JENIS_RIWAYAT = ['store' => 'tambah', 'update' => 'ubah', 'destroy' => 'hapus'];

    private const MENU = [
        'akun'                 => 'Akun',
        'guru'                 => 'Guru',
        'siswa'                => 'Siswa',
        'kelas'                => 'Kelas',
        'tahun-ajaran'         => 'Tahun Ajaran',
        'penugasan-wali'       => 'Penugasan Wali Kelas',
        'piket-guru'           => 'Jadwal Piket Guru',
        'anggota-osis'         => 'Anggota OSIS',
        'periode-osis'         => 'Periode OSIS',
        'osis-ref'             => 'Jabatan/Seksi OSIS',
        'kategori-pelanggaran' => 'Kategori Pelanggaran',
        'jenis-pelanggaran'    => 'Jenis Pelanggaran',
        'konsekuensi'          => 'Konsekuensi',
        'periode-poin'         => 'Periode Poin',
        'aturan-konsekuensi'   => 'Aturan Konsekuensi',
        'angkatan'             => 'Angkatan',
        'identitas-sekolah'    => 'Identitas Sekolah',
        'template-surat'       => 'Template Surat',
        'penandatangan-surat'  => 'Penandatangan Surat',
        'jenis-surat'          => 'Jenis Surat',
    ];

    /** kelompok route => [tabel, nama parameter route]. Inilah aturan kedisiplinan. */
    private const ATURAN = [
        'kategori-pelanggaran' => ['kategori_pelanggaran', 'kategori'],
        'jenis-pelanggaran'    => ['jenis_pelanggaran', 'jenis'],
        'konsekuensi'          => ['konsekuensi', 'konsekuensi'],
        'periode-poin'         => ['periode_poin', 'periode'],
        'aturan-konsekuensi'   => ['aturan_konsekuensi', 'aturan'],
    ];

    private const KOLOM_NAMA = [
        'nama_kategori', 'nama_pelanggaran', 'nama_konsekuensi', 'nama_aturan', 'nama_periode',
        'nama_guru', 'nama_siswa', 'nama_kelas', 'nama_tahun_ajaran', 'nama_template',
        'nama_penandatangan', 'nama_sekolah', 'nama_jenis_surat', 'nama_angkatan',
        'name', 'username', 'nama',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $nama = $request->route()?->getName() ?? '';

        if (! preg_match('/^admin\.([a-z0-9-]+)\.(store|update|destroy)$/', $nama, $m)) {
            return $next($request);
        }

        [, $kelompok, $aksi] = $m;
        $aturan  = self::ATURAN[$kelompok] ?? null;
        $sebelum = null;
        $idAwal  = 0;

        try {
            if ($aturan) {
                if ($aksi === 'store') {
                    $idAwal = (int) DB::table($aturan[0])->max('id');
                } else {
                    $sebelum = $this->baris($aturan[0], (int) $request->route($aturan[1]));
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $response = $next($request);

        if (! $this->berhasil($request, $response)) {
            return $response;
        }

        try {
            $this->catat($request, $kelompok, $aksi, $aturan, $sebelum, $idAwal);
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    /** Berhasil = redirect tanpa pesan error. */
    private function berhasil(Request $request, Response $response): bool
    {
        if (! $response->isRedirection() || ! $request->hasSession()) {
            return false;
        }

        $s = $request->session();

        return ! $s->has('errors') && ! $s->has('error');
    }

    private function catat(Request $request, string $kelompok, string $aksi, ?array $aturan, ?array $sebelum, int $idAwal): void
    {
        $label   = self::MENU[$kelompok] ?? Str::headline(str_replace('-', ' ', $kelompok));
        $sesudah = null;
        $idData  = null;

        if ($aturan) {
            if ($aksi === 'store') {
                $baru    = DB::table($aturan[0])->where('id', '>', $idAwal)->orderBy('id')->first();
                $idData  = $baru->id ?? null;
                $sesudah = $baru ? $this->baris($aturan[0], (int) $baru->id) : null;
            } else {
                $idData = (int) $request->route($aturan[1]);

                if ($aksi === 'update') {
                    $sesudah = $this->baris($aturan[0], $idData);
                }
            }

            if ($idData) {
                CatatKonfigurasi::catat(
                    $aturan[0] . '.' . $idData,
                    self::JENIS_RIWAYAT[$aksi],
                    $aksi === 'store' ? null : $sebelum,
                    $aksi === 'destroy' ? null : $sesudah
                );
            }
        } else {
            $idData = collect($request->route()->parameters())->first(fn ($v) => is_numeric($v));
        }

        $nama = $this->namaData($request, $sesudah ?? $sebelum);

        $deskripsi = $label
            . ($nama ? ': ' . $nama : '')
            . ($idData ? ' (ID ' . $idData . ')' : '');

        CatatAktivitas::catat(self::AKSI[$aksi] . ' ' . $label, Str::limit($deskripsi, 250, ''));
    }

    private function namaData(Request $request, ?array $snapshot): ?string
    {
        foreach (self::KOLOM_NAMA as $kolom) {
            $v = $snapshot[$kolom] ?? $request->input($kolom);

            if (is_string($v) && trim($v) !== '') {
                return trim($v);
            }
        }

        return null;
    }

    private function baris(string $tabel, int $id): ?array
    {
        $row = DB::table($tabel)->where('id', $id)->first();

        if (! $row) {
            return null;
        }

        $data = (array) $row;
        unset($data['id'], $data['created_at'], $data['updated_at'], $data['deleted_at']);

        if ($tabel === 'jenis_pelanggaran') {
            // Bobot poin kini diatur dari form jenis pelanggaran, jadi ikut dicatat di riwayat.
            $data['nilai_poin'] = DB::table('bobot_poin')
                ->where('jenis_pelanggaran_id', $id)
                ->orderByDesc('tanggal_mulai_berlaku')
                ->orderByDesc('id')
                ->value('nilai_poin');
        }

        if ($tabel === 'aturan_konsekuensi') {
            $data['daftar_konsekuensi'] = DB::table('aturan_konsekuensi_detail as d')
                ->join('konsekuensi as k', 'k.id', '=', 'd.konsekuensi_id')
                ->where('d.aturan_konsekuensi_id', $id)
                ->orderByDesc('d.is_utama')
                ->orderBy('k.kode_konsekuensi')
                ->get(['k.kode_konsekuensi', 'k.nama_konsekuensi', 'd.is_utama'])
                ->map(fn ($k) => $k->kode_konsekuensi . ' - ' . $k->nama_konsekuensi . ($k->is_utama ? ' (utama)' : ''))
                ->implode('; ');
        }

        return $data;
    }
}