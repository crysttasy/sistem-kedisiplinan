<?php

namespace App\Http\Middleware;

use App\Support\CatatAktivitas;
use App\Support\CatatKonfigurasi;
use App\Support\DataBerantai;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pencatat tunggal untuk SEMUA role.
 *
 *  - log_aktivitas       : semua yang dilakukan pengguna sejak login sampai logout
 *                          (membuka halaman, tambah, ubah, hapus, cetak, dan seterusnya).
 *  - riwayat_konfigurasi : hanya perubahan data (tambah, ubah, hapus) oleh role mana pun.
 *
 * Untuk menu Admin, nilai sebelum dan sesudah ikut disimpan. Admin yang menonaktifkan sebuah data
 * juga memicu penonaktifan data terkait (lihat DataBerantai).
 */
class CatatAktivitasSistem
{
    /** kelompok route admin => [tabel, nama parameter route]. null = baris tunggal. */
    private const TABEL = [
        'akun'                 => ['users', 'user'],
        'guru'                 => ['guru', 'guru'],
        'siswa'                => ['siswa', 'siswa'],
        'kelas'                => ['kelas', 'kelas'],
        'tahun-ajaran'         => ['tahun_ajaran', 'tahunAjaran'],
        'penugasan-wali'       => ['penugasan_wali_kelas', 'penugasan'],
        'piket-guru'           => ['jadwal_piket_guru', 'jadwal'],
        'anggota-osis'         => ['anggota_osis', 'anggota'],
        'periode-osis'         => ['periode_osis', 'periode'],
        'kategori-pelanggaran' => ['kategori_pelanggaran', 'kategori'],
        'jenis-pelanggaran'    => ['jenis_pelanggaran', 'jenis'],
        'konsekuensi'          => ['konsekuensi', 'konsekuensi'],
        'periode-poin'         => ['periode_poin', 'periode'],
        'aturan-konsekuensi'   => ['aturan_konsekuensi', 'aturan'],
        'angkatan'             => ['angkatan', 'angkatan'],
        'template-surat'       => ['template_surat', 'template'],
        'penandatangan-surat'  => ['penandatangan_surat', 'penandatangan'],
        'jenis-surat'          => ['jenis_surat', 'jenis'],
        'identitas-sekolah'    => ['identitas_sekolah', null],
        'osis-ref'             => [null, 'id'],   // tabel ditentukan dari {jenis}
    ];

    /** Kelompok yang bila dinonaktifkan ikut menonaktifkan data terkait. */
    private const BERANTAI = [
        'guru', 'siswa', 'kelas', 'angkatan', 'periode_osis', 'jabatan_osis', 'seksi_bidang_osis',
        'kategori_pelanggaran', 'periode_poin', 'jenis_surat',
    ];

    private const LABEL = [
        'akun' => 'Akun', 'guru' => 'Data Guru', 'siswa' => 'Data Siswa', 'kelas' => 'Data Kelas',
        'tahun-ajaran' => 'Tahun Ajaran', 'penugasan-wali' => 'Penugasan Wali Kelas',
        'piket-guru' => 'Jadwal Piket Guru', 'anggota-osis' => 'Struktur OSIS', 'periode-osis' => 'Periode OSIS',
        'osis-ref' => 'Jabatan/Seksi OSIS', 'kategori-pelanggaran' => 'Kategori Pelanggaran',
        'jenis-pelanggaran' => 'Jenis Pelanggaran & Poin', 'konsekuensi' => 'Master Konsekuensi',
        'periode-poin' => 'Periode Poin', 'aturan-konsekuensi' => 'Aturan Konsekuensi', 'angkatan' => 'Angkatan',
        'identitas-sekolah' => 'Identitas Sekolah', 'template-surat' => 'Template Surat',
        'penandatangan-surat' => 'Penandatangan Surat', 'jenis-surat' => 'Jenis Surat',
        'log-aktivitas' => 'Log Aktivitas', 'riwayat-konfigurasi' => 'Riwayat Konfigurasi',
        'laporan' => 'Laporan Pelanggaran', 'kesiswaan.laporan' => 'Laporan Masuk', 'kesiswaan.pelanggaran' => 'Data Pelanggaran',
        'kesiswaan.poin' => 'Poin Siswa', 'kesiswaan.tindaklanjut' => 'Tindak Lanjut', 'kesiswaan.rekap' => 'Rekapitulasi',
        'kesiswaan.surat' => 'Surat', 'walikelas.siswa' => 'Siswa Kelas', 'walikelas.pelanggaran' => 'Pelanggaran Kelas',
        'walikelas.rekap' => 'Rekap Kelas', 'walikelas.surat' => 'Surat Kelas', 'dashboard' => 'Dashboard',
    ];

    /** Rute yang tidak perlu dicatat (gambar, pencarian otomatis, dan sejenisnya). */
    private const ABAIKAN = ['login', 'login.process', 'logout', 'laporan.bukti', 'laporan.cariSiswa', 'laporan.cariJenis', 'logo.sekolah'];

    private const KOLOM_NAMA = [
        'nama_kategori', 'nama_pelanggaran', 'nama_konsekuensi', 'nama_aturan', 'nama_periode', 'nama_guru',
        'nama_siswa', 'nama_kelas', 'nama_tahun_ajaran', 'nama_template', 'nama_penandatangan', 'nama_sekolah',
        'nama_jenis_surat', 'nama_jabatan', 'nama_bidang', 'name', 'username', 'nama',
    ];

    private const RAHASIA = ['password', 'remember_token'];

    /**
     * Tabel dan id yang sedang dibuka/diubah pada route menu Admin, atau null.
     *
     * @return array{tabel: string, id: int, aksi: string, kelompok: string}|null
     */
    public static function sasaran(Request $request): ?array
    {
        $bagian = explode('.', $request->route()?->getName() ?? '');

        if (($bagian[0] ?? '') !== 'admin') {
            return null;
        }

        array_shift($bagian);
        $aksi     = count($bagian) > 1 ? array_pop($bagian) : ($bagian[0] ?? '');
        $kelompok = $bagian ? implode('.', $bagian) : $aksi;
        $def      = self::TABEL[$kelompok] ?? null;

        if (! $def) {
            return null;
        }

        $tabel = $kelompok === 'osis-ref'
            ? ($request->route('jenis') === 'seksi' ? 'seksi_bidang_osis' : 'jabatan_osis')
            : $def[0];

        if ($def[1] === null) {
            $id = (int) DB::table($tabel)->orderBy('id')->value('id');
        } else {
            $v  = $request->route($def[1]);
            $id = (int) (is_object($v) ? $v->getKey() : $v);
        }

        return ['tabel' => $tabel, 'id' => $id, 'aksi' => $aksi, 'kelompok' => $kelompok];
    }

    public function handle(Request $request, Closure $next): Response
    {
        $nama = $request->route()?->getName() ?? '';

        if ($nama === '' || in_array($nama, self::ABAIKAN, true) || $request->ajax() || $request->expectsJson()) {
            return $next($request);
        }

        CatatAktivitas::$manual   = false;
        CatatKonfigurasi::$manual = false;

        $mutasi  = in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true);
        $info    = $this->uraikan($nama);
        $tabel   = null;
        $sebelum = null;
        $idAwal  = 0;

        if ($mutasi && Auth::check()) {
            try {
                $tabel = $this->tabel($info['kelompok'], $request);
                if ($tabel) {
                    if ($info['aksi'] === 'store') {
                        $idAwal = (int) DB::table($tabel)->max('id');
                    } else {
                        $sebelum = $this->baris($tabel, $this->idDari($info['kelompok'], $request, $tabel));
                    }
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Data yang sudah dipakai riwayat tidak boleh diubah isinya (hanya status), sama seperti tidak boleh dihapus.
        if ($mutasi && $tabel && $info['aksi'] === 'update' && $sebelum && Auth::check()) {
            try {
                $kunci = DataBerantai::kunci($tabel, $this->idDari($info['kelompok'], $request, $tabel));

                if ($kunci && ($berubah = DataBerantai::kolomTerkunciBerubah($kunci, $sebelum, $request))) {
                    return redirect()->back()
                        ->withInput($request->except(['_token', 'password', 'password_confirmation']))
                        ->with('error', $kunci['pesan'] . ($kunci['catatan'] ? ' ' . $kunci['catatan'] : ''));
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $response = $next($request);

        if (! Auth::check()) {
            return $response;
        }

        try {
            if ($mutasi) {
                if ($this->berhasil($request, $response)) {
                    $this->catatPerubahan($request, $info, $tabel, $sebelum, $idAwal);
                }
            } elseif ($request->isMethod('GET') && $response->getStatusCode() === 200) {
                $this->catatHalaman($request, $nama, $info);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $response;
    }

    // ------------------------------------------------------------------ pencatatan

    private function catatHalaman(Request $request, string $nama, array $info): void
    {
        if (CatatAktivitas::$manual) {
            return; // controller sudah mencatat aktivitas ini dengan keterangan sendiri
        }

        // Cegah catatan ganda akibat refresh beruntun.
        $kunci = $nama . '|' . $request->fullUrl();
        $akhir = $request->session()->get('log_halaman_akhir');
        if (is_array($akhir) && $akhir[0] === $kunci && (time() - $akhir[1]) < 8) {
            return;
        }
        $request->session()->put('log_halaman_akhir', [$kunci, time()]);

        $awalan = match ($info['aksi']) {
            'create' => 'Membuka form tambah',
            'edit'   => 'Membuka form ubah',
            'show'   => 'Membuka detail',
            'cetak'  => 'Membuka cetak',
            default  => 'Membuka',
        };

        CatatAktivitas::catatOtomatis(
            Str::limit($awalan . ' ' . $info['label'], 145, ''),
            '/' . ltrim($request->path(), '/') . ($request->getQueryString() ? '?' . Str::limit($request->getQueryString(), 150, '') : '')
        );
    }

    private function catatPerubahan(Request $request, array $info, ?string $tabel, ?array $sebelum, int $idAwal): void
    {
        $aksi    = $this->jenisAksi($info['aksi']);          // tambah | ubah | hapus
        $label   = $info['label'];
        $sesudah = null;
        $idData  = null;

        if ($tabel) {
            if ($info['aksi'] === 'store') {
                $baru    = DB::table($tabel)->where('id', '>', $idAwal)->orderBy('id')->first();
                $idData  = $baru->id ?? null;
                $sesudah = $baru ? $this->baris($tabel, (int) $baru->id) : null;
            } else {
                $idData = $this->idDari($info['kelompok'], $request, $tabel);
                if ($aksi !== 'hapus') {
                    $sesudah = $this->baris($tabel, (int) $idData);
                }
            }
        } else {
            $idData = collect($request->route()->parameters())->first(fn ($v) => is_numeric($v));
        }

        $nama = $this->namaData($request, $sesudah ?? $sebelum);

        $deskripsi = $label . ($nama ? ': ' . $nama : '') . ($idData ? ' (ID ' . $idData . ')' : '');

        // Nonaktif berantai
        $tambahan = null;
        if ($tabel && $aksi === 'ubah' && in_array($tabel, self::BERANTAI, true) && $idData
            && ($sebelum['status'] ?? null) !== 'nonaktif' && ($sesudah['status'] ?? null) === 'nonaktif') {
            $tambahan = DataBerantai::ringkasan(DataBerantai::nonaktifkan($tabel, (int) $idData));

            if ($tambahan) {
                $request->session()->flash('success', trim(($request->session()->get('success') ?? 'Data diperbarui.') . ' ' . $tambahan));
                $deskripsi .= '. ' . $tambahan;
            }
        }

        // Riwayat konfigurasi (kecuali controller sudah mencatat sendiri)
        if (! CatatKonfigurasi::$manual) {
            $kode = ($tabel ?: Str::snake(str_replace(['.', '-'], '_', $info['kelompok']))) . '.' . ($idData ?: 0);

            DB::table('riwayat_konfigurasi')->insert([
                'user_id'          => Auth::id(),
                'kode_konfigurasi' => Str::limit($kode, 100, ''),
                'jenis_perubahan'  => $aksi,
                'nilai_sebelumnya' => $aksi === 'tambah' || ! $sebelum ? null : $this->json($sebelum),
                'nilai_sesudahnya' => $aksi === 'hapus' || ! $sesudah ? null : $this->json($sesudah),
                'keterangan'       => Str::limit($this->keterangan($info, $nama, $tambahan), 480, ''),
                'waktu_perubahan'  => now(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        if (! CatatAktivitas::$manual) {
            $kata = ['tambah' => 'Tambah', 'ubah' => 'Ubah', 'hapus' => 'Hapus'][$aksi];
            $judul = in_array($info['aksi'], ['store', 'update', 'destroy'], true)
                ? $kata . ' ' . $label
                : Str::headline($info['aksi']) . ' ' . $label;

            CatatAktivitas::catatOtomatis(Str::limit($judul, 145, ''), Str::limit($deskripsi, 480, ''));
        }
    }

    // ------------------------------------------------------------------ bantu

    /** @return array{kelompok:string, aksi:string, label:string, admin:bool} */
    private function uraikan(string $nama): array
    {
        $bagian = explode('.', $nama);
        $admin  = ($bagian[0] ?? '') === 'admin';
        if ($admin) {
            array_shift($bagian);
        }

        $aksi     = count($bagian) > 1 ? array_pop($bagian) : $bagian[0];
        $kelompok = $bagian ? implode('.', $bagian) : $aksi;

        return [
            'kelompok' => $kelompok,
            'aksi'     => $aksi,
            'label'    => self::LABEL[$kelompok] ?? Str::headline(str_replace(['.', '-'], ' ', $kelompok)),
            'admin'    => $admin,
        ];
    }

    private function jenisAksi(string $aksi): string
    {
        return match (true) {
            in_array($aksi, ['store', 'simpan'], true)       => 'tambah',
            in_array($aksi, ['destroy', 'hapus'], true)      => 'hapus',
            default                                          => 'ubah',
        };
    }

    private function keterangan(array $info, ?string $nama, ?string $tambahan): string
    {
        $dasar = match ($info['aksi']) {
            'store'   => 'Menambah ',
            'update'  => 'Mengubah ',
            'destroy' => 'Menghapus ',
            default   => Str::headline($info['aksi']) . ' ',
        };

        return $dasar . $info['label'] . ($nama ? ' "' . $nama . '"' : '') . ($tambahan ? '. ' . $tambahan : '') . '.';
    }

    private function tabel(string $kelompok, Request $request): ?string
    {
        $def = self::TABEL[$kelompok] ?? null;

        if (! $def) {
            return null;
        }

        if ($kelompok === 'osis-ref') {
            return $request->route('jenis') === 'seksi' ? 'seksi_bidang_osis' : 'jabatan_osis';
        }

        return $def[0];
    }

    private function idDari(string $kelompok, Request $request, string $tabel): int
    {
        $def = self::TABEL[$kelompok] ?? [null, null];

        if ($def[1] === null) {
            return (int) DB::table($tabel)->orderBy('id')->value('id');
        }

        $v = $request->route($def[1]);

        return (int) (is_object($v) ? $v->getKey() : $v);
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

    private function json(array $data): string
    {
        ksort($data);

        return json_encode(array_map(fn ($v) => $v === null ? null : (string) $v, $data), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private function baris(string $tabel, int $id): ?array
    {
        if (! $id) {
            return null;
        }

        $row = DB::table($tabel)->where('id', $id)->first();

        if (! $row) {
            return null;
        }

        $data = (array) $row;
        unset($data['id'], $data['created_at'], $data['updated_at'], $data['deleted_at']);
        foreach (self::RAHASIA as $k) {
            unset($data[$k]);
        }

        if ($tabel === 'jenis_pelanggaran') {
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
