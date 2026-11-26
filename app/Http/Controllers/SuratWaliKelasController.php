<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratWaliKelasController extends Controller
{
    public function index(Request $request)
    {
        $cari      = trim((string) $request->query('cari'));
        $siswaIds  = $this->siswaKelasPerwalian($request);

        $data = DB::table('surat as su')
            ->join('siswa as s', 's.id', '=', 'su.siswa_id')
            ->where('su.status', 'diterbitkan')
            ->whereIn('su.siswa_id', $siswaIds)
            ->when($cari, fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('s.nama_siswa', 'like', "%{$cari}%")
                  ->orWhere('su.nomor_surat', 'like', "%{$cari}%");
            }))
            ->orderByDesc('su.waktu_diterbitkan')
            ->orderByDesc('su.id')
            ->select(['su.id', 'su.nomor_surat', 'su.perihal', 'su.tanggal_surat', 's.nama_siswa'])
            ->paginate(15)
            ->withQueryString();

        return view('walikelas.surat.index', ['data' => $data, 'cari' => $cari]);
    }

    public function show(Request $request, int $surat)
    {
        $row = DB::table('surat as su')
            ->join('siswa as s', 's.id', '=', 'su.siswa_id')
            ->where('su.id', $surat)
            ->where('su.status', 'diterbitkan')
            ->whereIn('su.siswa_id', $this->siswaKelasPerwalian($request))
            ->first(['su.*', 's.nama_siswa']);

        // 404, bukan 403, supaya keberadaan surat kelas lain tidak terungkap
        abort_unless($row, 404);

        return view('walikelas.surat.show', [
            'surat'     => $row,
            'identitas' => DB::table('identitas_sekolah')->where('status', 'aktif')->first(),
        ]);
    }

    /**
     * Subquery id siswa yang sedang aktif di kelas perwalian guru yang login.
     */
    private function siswaKelasPerwalian(Request $request)
    {
        $guruId = DB::table('guru')->where('user_id', $request->user()->id)->value('id');
        $hari   = now()->toDateString();

        $kelasIds = $guruId
            ? DB::table('penugasan_wali_kelas')
                ->where('guru_id', $guruId)
                ->where('status', 'aktif')
                ->where('tanggal_mulai', '<=', $hari)
                ->where(fn ($q) => $q->whereNull('tanggal_selesai')->orWhere('tanggal_selesai', '>=', $hari))
                ->pluck('kelas_id')
            : collect();

        return DB::table('riwayat_kelas_siswa')
            ->whereIn('kelas_id', $kelasIds)
            ->where('status', 'aktif')
            ->select('siswa_id');
    }
}