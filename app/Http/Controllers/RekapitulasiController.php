<?php

namespace App\Http\Controllers;

use App\Services\RekomendasiKonsekuensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapitulasiController extends Controller
{
    public function index(Request $request)
    {
        $periodeList = DB::table('periode_poin')->orderByDesc('tanggal_mulai')->get();
        $periodeId   = $this->periodeId($request, $periodeList);
        $kelasId     = (int) $request->query('kelas');
        $kelasList   = DB::table('kelas')->orderBy('nama_kelas')->get(['id', 'nama_kelas']);

        $rekap = DB::table('kelas as k')
            ->leftJoin('riwayat_kelas_siswa as rk', function ($j) {
                $j->on('rk.kelas_id', '=', 'k.id')->where('rk.status', 'aktif');
            })
            ->leftJoin('riwayat_pelanggaran as rp', function ($j) use ($periodeId) {
                $j->on('rp.siswa_id', '=', 'rk.siswa_id')->where('rp.periode_poin_id', $periodeId);
            })
            ->when($kelasId, fn ($q) => $q->where('k.id', $kelasId))
            ->groupBy('k.id', 'k.nama_kelas')
            ->orderBy('k.nama_kelas')
            ->selectRaw('k.id as kelas_id, k.nama_kelas,
                COUNT(DISTINCT rk.siswa_id) as jumlah_siswa,
                COUNT(DISTINCT rp.siswa_id) as siswa_melanggar,
                COUNT(rp.id) as jumlah_pelanggaran,
                COALESCE(SUM(rp.poin_diberikan), 0) as total_poin')
            ->get();

        $tindakLanjut = DB::table('detail_tindak_lanjut as d')
            ->join('riwayat_pelanggaran as r', 'r.id', '=', 'd.riwayat_pelanggaran_id')
            ->join('riwayat_kelas_siswa as rk', function ($j) {
                $j->on('rk.siswa_id', '=', 'r.siswa_id')->where('rk.status', 'aktif');
            })
            ->where('r.periode_poin_id', $periodeId)
            ->groupBy('rk.kelas_id')
            ->selectRaw('rk.kelas_id, COUNT(*) as jumlah')
            ->pluck('jumlah', 'kelas_id');

        return view('kesiswaan.rekap.index', compact(
            'rekap', 'tindakLanjut', 'periodeList', 'periodeId', 'kelasList', 'kelasId'
        ));
    }

    public function show(int $kelasId, int $periodeId)
    {
        $kelas   = DB::table('kelas')->where('id', $kelasId)->first();
        $periode = DB::table('periode_poin')->where('id', $periodeId)->first();
        abort_unless($kelas && $periode, 404);

        $siswa = DB::table('riwayat_kelas_siswa as rk')
            ->join('siswa as s', 's.id', '=', 'rk.siswa_id')
            ->leftJoin('riwayat_pelanggaran as rp', function ($j) use ($periodeId) {
                $j->on('rp.siswa_id', '=', 's.id')->where('rp.periode_poin_id', $periodeId);
            })
            ->where('rk.kelas_id', $kelasId)
            ->where('rk.status', 'aktif')
            ->whereNull('s.deleted_at')
            ->groupBy('s.id', 's.nama_siswa', 's.nis')
            ->orderByDesc('total_poin')
            ->orderBy('s.nama_siswa')
            ->selectRaw('s.id, s.nama_siswa, s.nis, COUNT(rp.id) as jumlah,
                COALESCE(SUM(rp.poin_diberikan), 0) as total_poin')
            ->get();

        $siswa->transform(function ($row) use ($periodeId) {
            $row->aturan = $row->total_poin > 0
                ? RekomendasiKonsekuensi::aturan($periodeId, (int) $row->total_poin)
                : null;
            $row->ditetapkan = DB::table('detail_tindak_lanjut as d')
                ->join('riwayat_pelanggaran as r', 'r.id', '=', 'd.riwayat_pelanggaran_id')
                ->where('r.siswa_id', $row->id)
                ->where('r.periode_poin_id', $periodeId)
                ->count();

            return $row;
        });

        return view('kesiswaan.rekap.show', compact('kelas', 'periode', 'siswa'));
    }

    public function cetak(Request $request)
    {
        $periodeList = DB::table('periode_poin')->orderByDesc('tanggal_mulai')->get();
        $periodeId   = $this->periodeId($request, $periodeList);
        $periode     = DB::table('periode_poin')->where('id', $periodeId)->first();
        abort_unless($periode, 404);

        $kelasId = (int) $request->query('kelas');

        $rekap = DB::table('kelas as k')
            ->leftJoin('riwayat_kelas_siswa as rk', function ($j) {
                $j->on('rk.kelas_id', '=', 'k.id')->where('rk.status', 'aktif');
            })
            ->leftJoin('riwayat_pelanggaran as rp', function ($j) use ($periodeId) {
                $j->on('rp.siswa_id', '=', 'rk.siswa_id')->where('rp.periode_poin_id', $periodeId);
            })
            ->when($kelasId, fn ($q) => $q->where('k.id', $kelasId))
            ->groupBy('k.id', 'k.nama_kelas')
            ->orderBy('k.nama_kelas')
            ->selectRaw('k.id as kelas_id, k.nama_kelas,
                COUNT(DISTINCT rk.siswa_id) as jumlah_siswa,
                COUNT(DISTINCT rp.siswa_id) as siswa_melanggar,
                COUNT(rp.id) as jumlah_pelanggaran,
                COALESCE(SUM(rp.poin_diberikan), 0) as total_poin')
            ->get();

        // Rincian pelanggaran per siswa
        $pelanggaran = DB::table('riwayat_pelanggaran as rp')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->join('riwayat_kelas_siswa as rk', function ($j) {
                $j->on('rk.siswa_id', '=', 's.id')->where('rk.status', 'aktif');
            })
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rp.periode_poin_id', $periodeId)
            ->when($kelasId, fn ($q) => $q->where('k.id', $kelasId))
            ->orderBy('k.nama_kelas')
            ->orderBy('s.nama_siswa')
            ->orderBy('rp.waktu_kejadian')
            ->get([
                'k.id as kelas_id', 'k.nama_kelas',
                's.id as siswa_id', 's.nama_siswa', 's.nis',
                'rp.waktu_kejadian', 'rp.poin_diberikan', 'rp.keterangan',
                'j.nama_pelanggaran',
            ])
            ->groupBy('kelas_id');

        // Konsekuensi yang ditetapkan per siswa
        $tindakLanjut = DB::table('detail_tindak_lanjut as d')
            ->join('riwayat_pelanggaran as rp', 'rp.id', '=', 'd.riwayat_pelanggaran_id')
            ->join('konsekuensi as ks', 'ks.id', '=', 'd.konsekuensi_id')
            ->join('users as u', 'u.id', '=', 'd.petugas_id')
            ->where('rp.periode_poin_id', $periodeId)
            ->orderBy('d.tanggal_tindak_lanjut')
            ->get([
                'rp.siswa_id', 'd.tanggal_tindak_lanjut', 'd.status', 'd.catatan',
                'ks.nama_konsekuensi', 'ks.tingkat', 'u.name as petugas',
            ])
            ->groupBy('siswa_id');

        return view('kesiswaan.rekap.cetak', [
            'periode'      => $periode,
            'rekap'        => $rekap,
            'pelanggaran'  => $pelanggaran,
            'tindakLanjut' => $tindakLanjut,
            'pencetak'     => $request->user()->name,
        ]);
    }

    private function periodeId(Request $request, $periodeList)
    {
        $hari = now()->toDateString();

        return $request->query('periode')
            ?: ($periodeList->first(fn ($p) => $p->tanggal_mulai <= $hari && $p->tanggal_selesai >= $hari)?->id
                ?? $periodeList->first()?->id);
    }
}