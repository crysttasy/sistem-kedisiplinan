<?php

namespace App\Http\Controllers;

use App\Models\LaporanPelanggaran;
use Illuminate\Http\Request;

class DashboardPelaporController extends Controller
{
    public function __invoke(Request $request)
    {
        $peran  = $request->routeIs('dashboard.osis') ? 'OSIS' : 'Guru Mata Pelajaran';
        $userId = $request->user()->id;

        $hitung = LaporanPelanggaran::where('user_id', $userId)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $terbaru = LaporanPelanggaran::with(['siswa', 'jenis'])
            ->where('user_id', $userId)
            ->latest('waktu_dilaporkan')
            ->limit(5)
            ->get();

        return view('dashboards.pelapor', compact('peran', 'hitung', 'terbaru'));
    }
}