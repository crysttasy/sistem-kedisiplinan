<?php

namespace App\Http\Controllers;

use App\Services\RekomendasiKonsekuensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WaliKelasController extends Controller
{
    public function dashboard(Request $request)
    {
        $kelasIds = $this->kelasPerwalian($request);
        $periode  = $this->periodeBerjalan();

        $kelas = DB::table('kelas')->whereIn('id', $kelasIds)->orderBy('nama_kelas')->pluck('nama_kelas');

        $jumlahSiswa = $this->queryAnggota($kelasIds)->count('s.id');

        $ringkas = (object) ['jumlah' => 0, 'poin' => 0, 'siswa' => 0];
        $perhatian = collect();

        if ($periode) {
            $ringkas = $this->queryPelanggaran($kelasIds)
                ->where('rp.periode_poin_id', $periode->id)
                ->selectRaw('COUNT(rp.id) as jumlah, COALESCE(SUM(rp.poin_diberikan), 0) as poin, COUNT(DISTINCT rp.siswa_id) as siswa')
                ->first();

            $memo = [];
            $perhatian = $this->queryAnggota($kelasIds)
                ->join('riwayat_pelanggaran as rp', function ($j) use ($periode) {
                    $j->on('rp.siswa_id', '=', 's.id')->where('rp.periode_poin_id', $periode->id);
                })
                ->groupBy('s.id', 's.nama_siswa', 's.nis', 'k.nama_kelas')
                ->orderByDesc('total_poin')
                ->orderBy('s.nama_siswa')
                ->limit(5)
                ->selectRaw('s.id, s.nama_siswa, s.nis, k.nama_kelas, COUNT(rp.id) as jumlah, SUM(rp.poin_diberikan) as total_poin')
                ->get()
                ->each(function ($r) use ($periode, &$memo) {
                    [$r->status_teks, $r->status_kelas] = $this->statusPoin((int) $r->total_poin, (int) $periode->id, $memo);
                });
        }

        $terbaru = $this->queryPelanggaran($kelasIds)
            ->orderByDesc('rp.waktu_kejadian')
            ->limit(6)
            ->select($this->kolomPelanggaran())
            ->get();

        $suratQuery = DB::table('surat as su')
            ->join('siswa as s', 's.id', '=', 'su.siswa_id')
            ->where('su.status', 'diterbitkan')
            ->whereIn('su.siswa_id', $this->siswaKelasPerwalian($request));

        $jumlahSurat = (clone $suratQuery)->count('su.id');
        $suratTerbaru = $suratQuery
            ->orderByDesc('su.waktu_diterbitkan')->orderByDesc('su.id')
            ->limit(3)
            ->get(['su.id', 'su.nomor_surat', 'su.perihal', 'su.tanggal_surat', 's.nama_siswa']);

        return view('dashboards.wali-kelas', compact(
            'kelas', 'periode', 'jumlahSiswa', 'ringkas', 'perhatian', 'terbaru', 'jumlahSurat', 'suratTerbaru'
        ));
    }

    public function siswa(Request $request)
    {
        $cari     = trim((string) $request->query('cari'));
        $kelasIds = $this->kelasPerwalian($request);
        $periode  = $this->periodeBerjalan();

        $siswa = $this->queryAnggota($kelasIds)
            ->when($cari, fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('s.nama_siswa', 'like', "%{$cari}%")->orWhere('s.nis', 'like', "%{$cari}%");
            }))
            ->orderBy('k.nama_kelas')
            ->orderBy('s.nama_siswa')
            ->get(['s.id', 's.nama_siswa', 's.nis', 's.jenis_kelamin', 'k.nama_kelas']);

        // Poin dan jumlah pelanggaran pada periode yang sedang berjalan
        $poin = $periode
            ? DB::table('riwayat_pelanggaran')
                ->whereIn('siswa_id', $siswa->pluck('id'))
                ->where('periode_poin_id', $periode->id)
                ->groupBy('siswa_id')
                ->selectRaw('siswa_id, SUM(poin_diberikan) as total_poin, COUNT(*) as jumlah')
                ->get()
                ->keyBy('siswa_id')
            : collect();

        $memo = [];
        $siswa->each(function ($r) use ($poin, $periode, &$memo) {
            $r->jumlah     = (int) ($poin[$r->id]->jumlah ?? 0);
            $r->total_poin = (int) ($poin[$r->id]->total_poin ?? 0);
            [$r->status_teks, $r->status_kelas] = $this->statusPoin($r->total_poin, $periode?->id, $memo);
        });

        return view('walikelas.siswa.index', compact('siswa', 'cari', 'periode'));
    }

    /**
     * Profil lengkap satu siswa di kelas perwalian: biodata, poin per periode, riwayat pelanggaran, surat.
     */
    public function siswaDetail(Request $request, int $siswa)
    {
        $kelasIds = $this->kelasPerwalian($request);

        $profil = $this->queryAnggota($kelasIds)
            ->where('s.id', $siswa)
            ->first([
                's.id', 's.nis', 's.nisn', 's.nama_siswa', 's.jenis_kelamin', 's.tempat_lahir',
                's.tanggal_lahir', 's.alamat', 's.nomor_telepon', 'k.nama_kelas',
            ]);

        // 404 (bukan 403) supaya keberadaan siswa kelas lain tidak terungkap
        abort_unless($profil, 404);

        $periode = $this->periodeBerjalan();

        $perPeriode = DB::table('riwayat_pelanggaran as rp')
            ->join('periode_poin as p', 'p.id', '=', 'rp.periode_poin_id')
            ->where('rp.siswa_id', $siswa)
            ->groupBy('p.id', 'p.nama_periode', 'p.tanggal_mulai')
            ->orderByDesc('p.tanggal_mulai')
            ->selectRaw('p.id, p.nama_periode, COUNT(rp.id) as jumlah, SUM(rp.poin_diberikan) as total_poin')
            ->get();

        $poinBerjalan = (int) ($perPeriode->firstWhere('id', $periode?->id)->total_poin ?? 0);
        $memo = [];
        [$statusTeks, $statusKelas] = $this->statusPoin($poinBerjalan, $periode?->id, $memo);

        $riwayat = $this->queryPelanggaran($kelasIds)
            ->where('rp.siswa_id', $siswa)
            ->orderByDesc('rp.waktu_kejadian')
            ->select($this->kolomPelanggaran())
            ->get();

        $surat = DB::table('surat')
            ->where('siswa_id', $siswa)
            ->where('status', 'diterbitkan')
            ->orderByDesc('waktu_diterbitkan')->orderByDesc('id')
            ->get(['id', 'nomor_surat', 'perihal', 'tanggal_surat']);

        return view('walikelas.siswa.show', compact(
            'profil', 'periode', 'perPeriode', 'poinBerjalan', 'statusTeks', 'statusKelas', 'riwayat', 'surat'
        ));
    }

    public function pelanggaran(Request $request)
    {
        $cari      = trim((string) $request->query('cari'));
        $periodeId = $request->query('periode');
        $kelasIds  = $this->kelasPerwalian($request);

        $dasar = $this->queryPelanggaran($kelasIds)
            ->when($cari, fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('s.nama_siswa', 'like', "%{$cari}%")->orWhere('s.nis', 'like', "%{$cari}%");
            }))
            ->when($periodeId, fn ($q) => $q->where('rp.periode_poin_id', $periodeId));

        $ringkas = (clone $dasar)
            ->selectRaw('COUNT(rp.id) as jumlah, COALESCE(SUM(rp.poin_diberikan), 0) as poin, COUNT(DISTINCT rp.siswa_id) as siswa')
            ->first();

        $data = $dasar
            ->orderByDesc('rp.waktu_kejadian')
            ->select($this->kolomPelanggaran())
            ->paginate(15)
            ->withQueryString();

        $periodeList = DB::table('periode_poin')->orderByDesc('tanggal_mulai')->get(['id', 'nama_periode']);

        return view('walikelas.pelanggaran.index', compact('data', 'cari', 'ringkas', 'periodeList', 'periodeId'));
    }

    public function rekap(Request $request)
    {
        $kelasIds    = $this->kelasPerwalian($request);
        $periodeList = DB::table('periode_poin')->orderByDesc('tanggal_mulai')->get();
        $periodeId   = $this->periodeId($request, $periodeList);

        $siswa = DB::table('riwayat_kelas_siswa as rk')
            ->join('siswa as s', 's.id', '=', 'rk.siswa_id')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->leftJoin('riwayat_pelanggaran as rp', function ($j) use ($periodeId) {
                $j->on('rp.siswa_id', '=', 's.id')->where('rp.periode_poin_id', $periodeId);
            })
            ->whereIn('rk.kelas_id', $kelasIds)
            ->where('rk.status', 'aktif')
            ->whereNull('s.deleted_at')
            ->groupBy('s.id', 's.nama_siswa', 's.nis', 'k.nama_kelas')
            ->orderBy('k.nama_kelas')
            ->orderByDesc('total_poin')
            ->orderBy('s.nama_siswa')
            ->selectRaw('s.id, s.nama_siswa, s.nis, k.nama_kelas, COUNT(rp.id) as jumlah,
                COALESCE(SUM(rp.poin_diberikan), 0) as total_poin')
            ->get();

        $siswa->transform(function ($row) use ($periodeId) {
            $row->aturan = $row->total_poin > 0
                ? RekomendasiKonsekuensi::aturan((int) $periodeId, (int) $row->total_poin)
                : null;

            return $row;
        });

        return view('walikelas.rekap.index', compact('siswa', 'periodeList', 'periodeId'));
    }

    public function cetak(Request $request)
    {
        $kelasIds    = $this->kelasPerwalian($request);
        $periodeList = DB::table('periode_poin')->orderByDesc('tanggal_mulai')->get();
        $periodeId   = $this->periodeId($request, $periodeList);
        $periode     = DB::table('periode_poin')->where('id', $periodeId)->first();
        abort_unless($periode, 404);

        $rekap = DB::table('kelas as k')
            ->leftJoin('riwayat_kelas_siswa as rk', function ($j) {
                $j->on('rk.kelas_id', '=', 'k.id')->where('rk.status', 'aktif');
            })
            ->leftJoin('riwayat_pelanggaran as rp', function ($j) use ($periodeId) {
                $j->on('rp.siswa_id', '=', 'rk.siswa_id')->where('rp.periode_poin_id', $periodeId);
            })
            ->whereIn('k.id', $kelasIds)
            ->groupBy('k.id', 'k.nama_kelas')
            ->orderBy('k.nama_kelas')
            ->selectRaw('k.id as kelas_id, k.nama_kelas,
                COUNT(DISTINCT rk.siswa_id) as jumlah_siswa,
                COUNT(DISTINCT rp.siswa_id) as siswa_melanggar,
                COUNT(rp.id) as jumlah_pelanggaran,
                COALESCE(SUM(rp.poin_diberikan), 0) as total_poin')
            ->get();

        $pelanggaran = DB::table('riwayat_pelanggaran as rp')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->join('riwayat_kelas_siswa as rk', function ($j) {
                $j->on('rk.siswa_id', '=', 's.id')->where('rk.status', 'aktif');
            })
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rp.periode_poin_id', $periodeId)
            ->whereIn('k.id', $kelasIds)
            ->orderBy('k.nama_kelas')
            ->orderBy('s.nama_siswa')
            ->orderBy('rp.waktu_kejadian')
            ->get([
                'k.id as kelas_id',
                's.id as siswa_id', 's.nama_siswa', 's.nis',
                'rp.waktu_kejadian', 'rp.poin_diberikan', 'rp.keterangan',
                'j.nama_pelanggaran',
            ])
            ->groupBy('kelas_id');

        return view('walikelas.rekap.cetak', [
            'periode'     => $periode,
            'rekap'       => $rekap,
            'pelanggaran' => $pelanggaran,
            'waliKelas'   => $request->user()->name,
            'pencetak'    => $request->user()->name,
        ]);
    }

    // ---------- helper tampilan ----------

    /** Periode poin yang sedang berjalan hari ini (null bila belum ada). */
    private function periodeBerjalan(): ?object
    {
        $hari = now()->toDateString();

        return DB::table('periode_poin')
            ->where('status', 'aktif')
            ->where('tanggal_mulai', '<=', $hari)
            ->where('tanggal_selesai', '>=', $hari)
            ->orderByDesc('tanggal_mulai')
            ->first();
    }

    /** Siswa aktif di kelas perwalian (satu baris per siswa, dengan nama kelasnya). */
    private function queryAnggota($kelasIds)
    {
        return DB::table('riwayat_kelas_siswa as rk')
            ->join('siswa as s', 's.id', '=', 'rk.siswa_id')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->whereIn('rk.kelas_id', $kelasIds)
            ->where('rk.status', 'aktif')
            ->whereNull('s.deleted_at');
    }

    /** Pelanggaran resmi siswa di kelas perwalian, lengkap dengan jenis, periode, dan pelapor. */
    private function queryPelanggaran($kelasIds)
    {
        $idSiswa = DB::table('riwayat_kelas_siswa')
            ->whereIn('kelas_id', $kelasIds)
            ->where('status', 'aktif')
            ->select('siswa_id');

        return DB::table('riwayat_pelanggaran as rp')
            ->join('laporan_pelanggaran as lp', 'lp.id', '=', 'rp.laporan_pelanggaran_id')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->join('riwayat_kelas_siswa as rkl', 'rkl.id', '=', 'lp.riwayat_kelas_siswa_id')
            ->join('kelas as k', 'k.id', '=', 'rkl.kelas_id')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->leftJoin('kategori_pelanggaran as kt', 'kt.id', '=', 'j.kategori_pelanggaran_id')
            ->join('periode_poin as p', 'p.id', '=', 'rp.periode_poin_id')
            ->leftJoin('users as u', 'u.id', '=', 'lp.user_id')
            ->whereNull('s.deleted_at')
            ->whereIn('rp.siswa_id', $idSiswa);
    }

    private function kolomPelanggaran(): array
    {
        return [
            'rp.id', 'rp.siswa_id', 'rp.waktu_kejadian', 'rp.poin_diberikan', 'rp.keterangan',
            's.nama_siswa', 's.nis', 'k.nama_kelas',
            'j.kode_pelanggaran', 'j.nama_pelanggaran', 'j.tingkat_pelanggaran',
            'kt.nama_kategori', 'p.nama_periode',
            'lp.lokasi', 'lp.peran_pelapor', 'u.name as nama_pelapor',
        ];
    }

    /**
     * Label status poin siswa. Nama aturan diambil dari aturan konsekuensi yang berlaku.
     * Hasil disimpan per nilai poin supaya tidak menanyakan database berulang kali.
     *
     * @return array{0: string, 1: string} [teks, kelas css: aman|waspada|info]
     */
    private function statusPoin(int $poin, ?int $periodeId, array &$memo): array
    {
        if ($poin <= 0) {
            return ['Aman', 'aman'];
        }

        if (! $periodeId) {
            return ['Ada pelanggaran', 'info'];
        }

        if (! array_key_exists($poin, $memo)) {
            $memo[$poin] = RekomendasiKonsekuensi::aturan($periodeId, $poin) ?: null;
        }

        $aturan = $memo[$poin];

        return ($aturan && $aturan->nama_aturan)
            ? [$aturan->nama_aturan, 'waspada']
            : ['Ada pelanggaran', 'info'];
    }

    // ---------- helper ----------

    private function periodeId(Request $request, $periodeList)
    {
        $hari = now()->toDateString();

        return $request->query('periode')
            ?: ($periodeList->first(fn ($p) => $p->tanggal_mulai <= $hari && $p->tanggal_selesai >= $hari)?->id
                ?? $periodeList->first()?->id);
    }

    private function kelasPerwalian(Request $request)
    {
        $guruId = DB::table('guru')->where('user_id', $request->user()->id)->value('id');
        $hari   = now()->toDateString();

        if (! $guruId) {
            return collect();
        }

        return DB::table('penugasan_wali_kelas')
            ->where('guru_id', $guruId)
            ->where('status', 'aktif')
            ->where('tanggal_mulai', '<=', $hari)
            ->where(fn ($q) => $q->whereNull('tanggal_selesai')->orWhere('tanggal_selesai', '>=', $hari))
            ->pluck('kelas_id');
    }

    private function siswaKelasPerwalian(Request $request)
    {
        return DB::table('riwayat_kelas_siswa')
            ->whereIn('kelas_id', $this->kelasPerwalian($request))
            ->where('status', 'aktif')
            ->select('siswa_id');
    }
}