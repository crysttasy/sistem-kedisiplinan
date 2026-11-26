<?php

namespace App\Http\Controllers;

use App\Services\RekomendasiKonsekuensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WaliKelasController extends Controller
{
    public function siswa(Request $request)
    {
        $cari     = trim((string) $request->query('cari'));
        $kelasIds = $this->kelasPerwalian($request);

        $siswa = DB::table('riwayat_kelas_siswa as rk')
            ->join('siswa as s', 's.id', '=', 'rk.siswa_id')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->whereIn('rk.kelas_id', $kelasIds)
            ->where('rk.status', 'aktif')
            ->whereNull('s.deleted_at')
            ->when($cari, fn ($q) => $q->where('s.nama_siswa', 'like', "%{$cari}%"))
            ->orderBy('k.nama_kelas')
            ->orderBy('s.nama_siswa')
            ->get(['s.id', 's.nama_siswa', 's.nis', 'k.nama_kelas']);

        // Poin dan jumlah pelanggaran pada periode yang sedang berjalan
        $periodeIds = DB::table('periode_poin')
            ->where('status', 'aktif')
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->pluck('id');

        $poin = DB::table('riwayat_pelanggaran')
            ->whereIn('siswa_id', $siswa->pluck('id'))
            ->whereIn('periode_poin_id', $periodeIds)
            ->groupBy('siswa_id')
            ->selectRaw('siswa_id, SUM(poin_diberikan) as total_poin, COUNT(*) as jumlah')
            ->get()
            ->keyBy('siswa_id');

        return view('walikelas.siswa.index', compact('siswa', 'poin', 'cari'));
    }

    public function pelanggaran(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $data = DB::table('riwayat_pelanggaran as rp')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->whereIn('rp.siswa_id', $this->siswaKelasPerwalian($request))
            ->when($cari, fn ($q) => $q->where('s.nama_siswa', 'like', "%{$cari}%"))
            ->orderByDesc('rp.waktu_kejadian')
            ->select([
                'rp.id', 'rp.waktu_kejadian', 'rp.poin_diberikan', 'rp.keterangan',
                's.nama_siswa', 'j.nama_pelanggaran',
            ])
            ->paginate(15)
            ->withQueryString();

        return view('walikelas.pelanggaran.index', compact('data', 'cari'));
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