<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatatAktivitas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RiwayatKonfigurasiController extends Controller
{
    /** Nama tampilan tiap kelompok data. Kelompok yang belum terdaftar tampil dengan nama otomatis. */
    private const KONFIGURASI = [
        'users' => 'Akun', 'guru' => 'Data Guru', 'siswa' => 'Data Siswa', 'kelas' => 'Data Kelas',
        'angkatan' => 'Angkatan', 'tahun_ajaran' => 'Tahun Ajaran', 'penugasan_wali_kelas' => 'Penugasan Wali Kelas',
        'jadwal_piket_guru' => 'Jadwal Piket Guru', 'anggota_osis' => 'Struktur OSIS', 'periode_osis' => 'Periode OSIS',
        'jabatan_osis' => 'Jabatan OSIS', 'seksi_bidang_osis' => 'Seksi/Bidang OSIS',
        'kategori_pelanggaran' => 'Kategori Pelanggaran', 'jenis_pelanggaran' => 'Jenis Pelanggaran & Poin',
        'bobot_poin' => 'Bobot Poin', 'konsekuensi' => 'Master Konsekuensi', 'aturan_konsekuensi' => 'Aturan Konsekuensi',
        'periode_poin' => 'Periode Poin', 'identitas_sekolah' => 'Identitas Sekolah', 'jenis_surat' => 'Jenis Surat',
        'template_surat' => 'Template Surat', 'penandatangan_surat' => 'Penandatangan Surat',
        'laporan' => 'Laporan Pelanggaran', 'kesiswaan_laporan' => 'Laporan Masuk', 'kesiswaan_poin' => 'Poin Siswa',
        'kesiswaan_tindaklanjut' => 'Tindak Lanjut', 'kesiswaan_surat' => 'Surat',
    ];

    private const JENIS = ['tambah' => 'Tambah', 'ubah' => 'Ubah', 'hapus' => 'Hapus'];

    private const LABEL_KOLOM = [
        'kode_kategori' => 'Kode kategori', 'nama_kategori' => 'Nama kategori',
        'kode_pelanggaran' => 'Kode pelanggaran', 'nama_pelanggaran' => 'Nama pelanggaran',
        'kategori_pelanggaran_id' => 'Kategori (ID)', 'tingkat_pelanggaran' => 'Tingkat',
        'kode_konsekuensi' => 'Kode konsekuensi', 'nama_konsekuensi' => 'Nama konsekuensi',
        'tingkat' => 'Tingkat', 'deskripsi' => 'Deskripsi', 'status' => 'Status',
        'nama_aturan' => 'Nama aturan', 'periode_poin_id' => 'Periode poin (ID)',
        'poin_minimum' => 'Poin minimum', 'poin_maksimum' => 'Poin maksimum',
        'daftar_konsekuensi' => 'Daftar konsekuensi',
        'nama_periode' => 'Nama periode', 'tahun_ajaran_id' => 'Tahun ajaran (ID)',
        'tanggal_mulai' => 'Tanggal mulai', 'tanggal_selesai' => 'Tanggal selesai',
        'jenis_pelanggaran_id' => 'Jenis pelanggaran (ID)', 'nilai_poin' => 'Nilai poin',
        'tanggal_mulai_berlaku' => 'Mulai berlaku', 'tanggal_selesai_berlaku' => 'Selesai berlaku',
    ];

    private array $namaJenis = [];

    public function index(Request $request)
    {
        [$q, $f] = $this->query($request);

        $data = $q->paginate(15)->withQueryString();
        $data->getCollection()->transform(fn ($r) => $this->olah($r));

        return view('admin.riwayat-konfigurasi.index', [
            'data'        => $data,
            'konfigurasi' => $this->daftarGrup(),
            'jenisList'   => self::JENIS,
        ] + $f);
    }

    public function cetak(Request $request)
    {
        [$q, $f] = $this->query($request);

        $batas = 500;
        $rows  = $q->limit($batas)->get()->map(fn ($r) => $this->olah($r));

        $baris = $rows->map(function ($r) {
            $rincian = collect($r->rincian)
                ->map(fn ($c) => $c['kolom'] . ': ' . $this->teks($c['sebelum']) . ' → ' . $this->teks($c['sesudah']))
                ->implode("\n");

            return [
                Carbon::parse($r->waktu_perubahan)->format('d/m/Y H:i'),
                $r->pembuat ?: '-',
                $r->label,
                $r->jenis_nama,
                $rincian !== '' ? $rincian : ($r->keterangan ?: '-'),
            ];
        })->all();

        $filter = [];
        if ($f['kode'] !== '') {
            $filter[] = 'Data: ' . (self::KONFIGURASI[$f['kode']] ?? Str::headline($f['kode']));
        }
        if (isset(self::JENIS[$f['jenis']])) {
            $filter[] = 'Jenis: ' . self::JENIS[$f['jenis']];
        }
        if ($f['dari']) {
            $filter[] = 'Dari: ' . Carbon::parse($f['dari'])->format('d/m/Y');
        }
        if ($f['sampai']) {
            $filter[] = 'Sampai: ' . Carbon::parse($f['sampai'])->format('d/m/Y');
        }

        CatatAktivitas::catat('Cetak Riwayat Konfigurasi', $filter ? implode(', ', $filter) : 'Semua riwayat');

        return view('admin.cetak-tabel', [
            'judul'    => 'Riwayat Konfigurasi Sistem',
            'filter'   => implode(' | ', $filter),
            'sekolah'  => DB::table('identitas_sekolah')->orderBy('id')->first(['nama_sekolah', 'alamat']),
            'kolom'    => ['Waktu', 'Pengguna', 'Konfigurasi', 'Jenis', 'Rincian perubahan'],
            'baris'    => $baris,
            'pencetak' => Auth::user()->name ?? '-',
            'dicetak'  => now()->format('d/m/Y H:i'),
            'catatan'  => count($baris) >= $batas ? "Menampilkan {$batas} data terbaru." : null,
        ]);
    }

    private function query(Request $request): array
    {
        $kode   = (string) $request->query('kode');
        $jenis  = (string) $request->query('jenis');
        $dari   = $this->tanggal($request->query('dari'));
        $sampai = $this->tanggal($request->query('sampai'));

        $grup = "substring_index(r.kode_konfigurasi, '.', 1)";

        $q = DB::table('riwayat_konfigurasi as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
            ->when($kode !== '', fn ($w) => $w->whereRaw($grup . ' = ?', [$kode]))
            ->when(isset(self::JENIS[$jenis]), fn ($w) => $w->where('r.jenis_perubahan', $jenis))
            ->when($dari, fn ($w) => $w->whereDate('r.waktu_perubahan', '>=', $dari))
            ->when($sampai, fn ($w) => $w->whereDate('r.waktu_perubahan', '<=', $sampai))
            ->orderByDesc('r.waktu_perubahan')
            ->orderByDesc('r.id')
            ->select(['r.*', 'u.name as pembuat']);

        return [$q, compact('kode', 'jenis', 'dari', 'sampai')];
    }

    private function olah(object $r): object
    {
        $sebelum = $r->nilai_sebelumnya ? (json_decode($r->nilai_sebelumnya, true) ?: []) : [];
        $sesudah = $r->nilai_sesudahnya ? (json_decode($r->nilai_sesudahnya, true) ?: []) : [];

        $rincian = [];
        foreach (array_unique(array_merge(array_keys($sebelum), array_keys($sesudah))) as $k) {
            $a = $sebelum[$k] ?? null;
            $b = $sesudah[$k] ?? null;

            if ($r->jenis_perubahan === 'ubah' && $a === $b) {
                continue;
            }

            $rincian[] = [
                'kolom'   => self::LABEL_KOLOM[$k] ?? ucfirst(str_replace('_', ' ', $k)),
                'sebelum' => $a,
                'sesudah' => $b,
            ];
        }

        $r->rincian    = $rincian;
        $r->label      = $this->label($r->kode_konfigurasi, $sesudah ?: $sebelum);
        $r->jenis_nama = self::JENIS[$r->jenis_perubahan] ?? ucfirst($r->jenis_perubahan);

        return $r;
    }

    private function label(string $kode, array $nilai): string
    {
        [$grup, $id] = array_pad(explode('.', $kode, 2), 2, null);

        $nama = $grup === 'bobot_poin' ? $this->namaBobot($nilai) : null;

        foreach (['nama_kategori', 'nama_pelanggaran', 'nama_konsekuensi', 'nama_aturan', 'nama_periode', 'nama_guru',
                  'nama_siswa', 'nama_kelas', 'nama_tahun_ajaran', 'nama_template', 'nama_penandatangan', 'nama_sekolah',
                  'nama_jenis_surat', 'nama_jabatan', 'nama_bidang', 'name', 'username'] as $kolom) {
            if (! $nama && ! empty($nilai[$kolom])) {
                $nama = $nilai[$kolom];
            }
        }

        $id = $id !== null && $id !== '0' ? $id : null;

        return (self::KONFIGURASI[$grup] ?? Str::headline($grup)) . ($nama ? ': ' . $nama : ($id ? ': #' . $id : ''));
    }

    private function daftarGrup(): array
    {
        $ada = DB::table('riwayat_konfigurasi')
            ->selectRaw("substring_index(kode_konfigurasi, '.', 1) as grup")
            ->distinct()->pluck('grup');

        $hasil = [];
        foreach ($ada as $g) {
            $hasil[$g] = self::KONFIGURASI[$g] ?? Str::headline($g);
        }
        asort($hasil);

        return $hasil;
    }

    private function namaBobot(array $n): ?string
    {
        $id = (int) ($n['jenis_pelanggaran_id'] ?? 0);

        if (! $id) {
            return null;
        }

        $this->namaJenis[$id] ??= (string) DB::table('jenis_pelanggaran')->where('id', $id)->value('nama_pelanggaran');

        if ($this->namaJenis[$id] === '') {
            return null;
        }

        return $this->namaJenis[$id] . (isset($n['nilai_poin']) ? ' (' . $n['nilai_poin'] . ' poin)' : '');
    }

    private function teks($v): string
    {
        return $v !== null && $v !== '' ? (string) $v : '-';
    }

    private function tanggal($v): ?string
    {
        return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
    }
}