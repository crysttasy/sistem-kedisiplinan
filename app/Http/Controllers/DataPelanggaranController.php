<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataPelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $cari    = trim((string) $request->query('cari'));
        $periode = $request->query('periode');

        $data = DB::table('riwayat_pelanggaran as rp')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->join('periode_poin as p', 'p.id', '=', 'rp.periode_poin_id')
            ->join('laporan_pelanggaran as l', 'l.id', '=', 'rp.laporan_pelanggaran_id')
            ->join('riwayat_kelas_siswa as rk', 'rk.id', '=', 'l.riwayat_kelas_siswa_id')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->when($cari, fn ($q) => $q->where('s.nama_siswa', 'like', "%{$cari}%"))
            ->when($periode, fn ($q) => $q->where('rp.periode_poin_id', $periode))
            ->orderByDesc('rp.waktu_kejadian')
            ->select([
                'rp.id', 'rp.laporan_pelanggaran_id', 'rp.poin_diberikan', 'rp.waktu_kejadian',
                's.nama_siswa', 'k.nama_kelas', 'j.nama_pelanggaran', 'p.nama_periode',
            ])
            ->paginate(15)
            ->withQueryString();

        $periodeList = DB::table('periode_poin')->orderByDesc('tanggal_mulai')->get(['id', 'nama_periode']);

        return view('kesiswaan.pelanggaran.index', compact('data', 'cari', 'periode', 'periodeList'));
    }
}