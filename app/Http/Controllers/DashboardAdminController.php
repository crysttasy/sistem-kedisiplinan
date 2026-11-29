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
            'menunggu'   => DB::table('laporan_pelanggaran')->where('status', 'disetujui')->count(),
            'poin_bulan' => (int) DB::table('riwayat_pelanggaran')
                ->whereBetween('waktu_kejadian', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('poin_diberikan'),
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
            ->where('l.aktivitas', 'not like', 'Membuka%')   // kunjungan halaman terlalu ramai untuk ringkasan
            ->orderByDesc('l.waktu_aktivitas')
            ->orderByDesc('l.id')
            ->limit(5)
            ->get(['l.aktivitas', 'l.deskripsi', 'l.waktu_aktivitas', 'u.name as nama_pengguna']);

        // ---------- grafik dan ringkasan untuk dashboard ----------
        $periodeAktif = DB::table('periode_poin')
            ->where('status', 'aktif')->where('tanggal_mulai', '<=', $hari)->where('tanggal_selesai', '>=', $hari)
            ->first();

        // Pelanggaran 6 bulan terakhir
        $perBulan = collect(range(5, 0))->map(function ($mundur) {
            $awal = now()->subMonthsNoOverflow($mundur)->startOfMonth();
            $akhir = $awal->copy()->endOfMonth();

            return [
                'label'  => $awal->translatedFormat('M'),
                'jumlah' => DB::table('riwayat_pelanggaran')->whereBetween('waktu_kejadian', [$awal, $akhir])->count(),
                'poin'   => (int) DB::table('riwayat_pelanggaran')->whereBetween('waktu_kejadian', [$awal, $akhir])->sum('poin_diberikan'),
            ];
        });

        $bulanLalu = (int) $perBulan->get(4)['jumlah'];
        $selisih   = $stat['bulan_ini'] - $bulanLalu;

        // Sebaran per kategori (periode berlaku, atau semua bila belum ada periode)
        $kategori = DB::table('riwayat_pelanggaran as rp')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->join('kategori_pelanggaran as k', 'k.id', '=', 'j.kategori_pelanggaran_id')
            ->when($periodeAktif, fn ($q) => $q->where('rp.periode_poin_id', $periodeAktif->id))
            ->groupBy('k.id', 'k.nama_kategori')
            ->orderByDesc('jumlah')
            ->selectRaw('k.nama_kategori, COUNT(rp.id) as jumlah')
            ->get();

        // Jenis pelanggaran paling sering
        $topJenis = DB::table('riwayat_pelanggaran as rp')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->when($periodeAktif, fn ($q) => $q->where('rp.periode_poin_id', $periodeAktif->id))
            ->groupBy('j.id', 'j.nama_pelanggaran')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->selectRaw('j.nama_pelanggaran, COUNT(rp.id) as jumlah')
            ->get();

        // Siswa dengan poin tertinggi
        $topSiswa = DB::table('riwayat_pelanggaran as rp')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->leftJoin('riwayat_kelas_siswa as rk', function ($j) {
                $j->on('rk.siswa_id', '=', 's.id')->where('rk.status', 'aktif');
            })
            ->leftJoin('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->when($periodeAktif, fn ($q) => $q->where('rp.periode_poin_id', $periodeAktif->id))
            ->groupBy('s.id', 's.nama_siswa', 'k.nama_kelas')
            ->orderByDesc('total')
            ->limit(5)
            ->selectRaw('s.nama_siswa, k.nama_kelas, SUM(rp.poin_diberikan) as total, COUNT(rp.id) as kali')
            ->get();

        $tahunAktif = DB::table('tahun_ajaran')->where('is_aktif', true)->value('nama_tahun_ajaran');
        $sekolah    = DB::table('identitas_sekolah')->orderBy('id')->value('nama_sekolah');

        $jam   = (int) now()->format('G');
        $salam = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));

        return view('dashboards.admin', compact(
            'stat', 'perRole', 'perhatian', 'aktivitas', 'perBulan', 'selisih', 'kategori', 'topJenis', 'topSiswa',
            'periodeAktif', 'tahunAktif', 'sekolah', 'salam'
        ));
    }
}