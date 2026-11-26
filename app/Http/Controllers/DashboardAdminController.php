<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function __invoke()
    {
        $hari = today()->toDateString();

        $stat = [
            'siswa'      => DB::table('siswa')->where('status', 'aktif')->whereNull('deleted_at')->count(),
            'guru'       => DB::table('guru')->where('status', 'aktif')->whereNull('deleted_at')->count(),
            'akun'       => DB::table('users')->where('status', 'aktif')->count(),
            'menunggu'   => DB::table('laporan_pelanggaran')->where('status', 'menunggu_pemeriksaan')->count(),
            'bulan_ini'  => DB::table('riwayat_pelanggaran')
                ->whereBetween('waktu_kejadian', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
        ];

        $perRole = DB::table('roles as r')
            ->leftJoin('user_roles as ur', 'ur.role_id', '=', 'r.id')
            ->leftJoin('users as u', function ($j) {
                $j->on('u.id', '=', 'ur.user_id')->where('u.status', 'aktif');
            })
            ->groupBy('r.id', 'r.nama_role')
            ->orderBy('r.id')
            ->selectRaw('r.nama_role, COUNT(u.id) as jumlah')
            ->get();

        // Hal-hal yang memengaruhi sistem dan perlu diperbaiki Admin.
        $perhatian = [];

        if (! DB::table('tahun_ajaran')->where('is_aktif', true)->exists()) {
            $perhatian[] = [
                'teks'  => 'Belum ada tahun ajaran yang aktif.',
                'route' => 'admin.tahun-ajaran.index',
                'label' => 'Atur tahun ajaran',
            ];
        }

        $periodeBerlaku = DB::table('periode_poin')
            ->where('status', 'aktif')
            ->where('tanggal_mulai', '<=', $hari)
            ->where('tanggal_selesai', '>=', $hari)
            ->exists();

        if (! $periodeBerlaku) {
            $perhatian[] = [
                'teks'  => 'Tidak ada periode poin yang berlaku hari ini. Pelanggaran yang disetujui tidak punya periode untuk dicatat.',
                'route' => 'admin.periode-poin.index',
                'label' => 'Atur periode poin',
            ];
        }

        $ttdPlaceholder = DB::table('penandatangan_surat')
            ->where('status', 'aktif')
            ->where('tanggal_mulai_berlaku', '<=', $hari)
            ->where(fn ($q) => $q->whereNull('tanggal_selesai_berlaku')->orWhere('tanggal_selesai_berlaku', '>=', $hari))
            ->where('nama_penandatangan', 'like', '(Isi%')
            ->exists();

        if ($ttdPlaceholder) {
            $perhatian[] = [
                'teks'  => 'Nama penandatangan surat masih berupa isian contoh dan akan tercetak di surat baru.',
                'route' => 'admin.penandatangan-surat.index',
                'label' => 'Isi nama penandatangan',
            ];
        }

        if (! DB::table('identitas_sekolah')->where('status', 'aktif')->exists()) {
            $perhatian[] = [
                'teks'  => 'Identitas sekolah belum diisi, sehingga nama sekolah di surat akan kosong.',
                'route' => 'admin.identitas-sekolah.edit',
                'label' => 'Isi identitas sekolah',
            ];
        }

        $aktivitas = DB::table('log_aktivitas as l')
            ->leftJoin('users as u', 'u.id', '=', 'l.user_id')
            ->orderByDesc('l.waktu_aktivitas')
            ->orderByDesc('l.id')
            ->limit(5)
            ->get(['l.aktivitas', 'l.deskripsi', 'l.waktu_aktivitas', 'u.name as nama_pengguna']);

        return view('dashboards.admin', compact('stat', 'perRole', 'perhatian', 'aktivitas'));
    }
}