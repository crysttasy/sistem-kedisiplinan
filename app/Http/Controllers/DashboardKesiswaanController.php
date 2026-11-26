<?php

namespace App\Http\Controllers;

use App\Models\LaporanPelanggaran;
use Illuminate\Support\Facades\DB;

class DashboardKesiswaanController extends Controller
{
    public function __invoke()
    {
        $hitung = LaporanPelanggaran::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')->pluck('total', 'status');

        $totalPelanggaran = DB::table('riwayat_pelanggaran')->count();

        $menunggu = LaporanPelanggaran::with(['siswa', 'jenis'])
            ->where('status', LaporanPelanggaran::MENUNGGU)
            ->orderBy('waktu_dilaporkan')
            ->limit(5)
            ->get();

        return view('dashboards.kesiswaan', compact('hitung', 'totalPelanggaran', 'menunggu'));
    }
}