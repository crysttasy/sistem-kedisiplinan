<?php

namespace App\Http\Controllers;

use App\Models\LaporanPelanggaran;
use App\Models\RiwayatStatusLaporan;
use App\Support\CatatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Laporan dari OSIS dan Guru Mapel langsung tercatat sebagai pelanggaran.
 * Kesiswaan tidak lagi menyetujui atau menolak. Halaman ini untuk memantau,
 * melihat bukti, dan (bila perlu) mengoreksi laporan yang keliru.
 */
class PemeriksaanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $cari   = trim((string) $request->query('cari'));

        $laporan = LaporanPelanggaran::with(['siswa', 'jenis', 'pelapor'])
            ->withCount('bukti')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari, fn ($q) => $q->whereHas(
                'siswa',
                fn ($s) => $s->where('nama_siswa', 'like', "%{$cari}%")->orWhere('nis', 'like', "%{$cari}%")
            ))
            ->latest('waktu_dilaporkan')
            ->paginate(12)
            ->withQueryString();

        $kelasMap = DB::table('riwayat_kelas_siswa as rk')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->whereIn('rk.id', $laporan->pluck('riwayat_kelas_siswa_id'))
            ->pluck('k.nama_kelas', 'rk.id');

        return view('kesiswaan.laporan.index', compact('laporan', 'kelasMap', 'status', 'cari'));
    }

    public function show(LaporanPelanggaran $laporan)
    {
        // Simpan halaman asal supaya tombol Kembali tidak selalu ke Laporan Masuk
        $sebelumnya = url()->previous();
        if ($sebelumnya !== url()->current() && str_starts_with($sebelumnya, url('/'))) {
            session(['laporan_kembali' => $sebelumnya]);
        }
        $kembali = session('laporan_kembali', route('kesiswaan.laporan.index'));

        $laporan->load(['siswa', 'jenis', 'pelapor', 'bukti', 'riwayatStatus.user']);

        $kelas = DB::table('riwayat_kelas_siswa as rk')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rk.id', $laporan->riwayat_kelas_siswa_id)
            ->value('k.nama_kelas');

        $pencatatan = DB::table('riwayat_pelanggaran as rp')
            ->join('periode_poin as p', 'p.id', '=', 'rp.periode_poin_id')
            ->where('rp.laporan_pelanggaran_id', $laporan->id)
            ->first(['rp.id', 'rp.poin_diberikan', 'p.nama_periode', 'rp.periode_poin_id']);

        $akumulasi = $pencatatan
            ? (int) DB::table('riwayat_pelanggaran')
                ->where('siswa_id', $laporan->siswa_id)
                ->where('periode_poin_id', $pencatatan->periode_poin_id)
                ->sum('poin_diberikan')
            : null;

        $bisaDikoreksi = $this->bisaDikoreksi($laporan, $pencatatan);

        // Bila tidak bisa dikoreksi padahal masih tercatat, tampilkan alasannya (bukan menghilang diam-diam).
        $alasanTerkunci = null;
        if ($laporan->status === LaporanPelanggaran::DISETUJUI && ! $bisaDikoreksi && $pencatatan) {
            $dipakaiTindakLanjut = DB::table('detail_tindak_lanjut')->where('riwayat_pelanggaran_id', $pencatatan->id)->exists();
            $dipakaiSurat        = DB::table('detail_surat_pelanggaran')->where('riwayat_pelanggaran_id', $pencatatan->id)->exists();

            $alasanTerkunci = match (true) {
                $dipakaiTindakLanjut && $dipakaiSurat => 'tindak lanjut dan surat',
                $dipakaiTindakLanjut                  => 'tindak lanjut',
                default                               => 'surat',
            };
        }

        return view('kesiswaan.laporan.show', compact(
            'laporan', 'kelas', 'pencatatan', 'akumulasi', 'kembali', 'bisaDikoreksi', 'alasanTerkunci'
        ));
    }

    /**
     * Mengoreksi laporan yang keliru: pencatatan poin dihapus dan laporan ditandai "Dikoreksi".
     * Tidak bisa dilakukan bila pelanggaran sudah dipakai untuk tindak lanjut atau surat.
     */
    public function koreksi(Request $request, LaporanPelanggaran $laporan)
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan.required' => 'Alasan koreksi wajib diisi.',
            'alasan.min'      => 'Alasan koreksi minimal 5 karakter.',
        ]);

        $error = DB::transaction(function () use ($laporan, $data, $request) {
            $terkini = LaporanPelanggaran::lockForUpdate()->find($laporan->id);

            if (! $terkini || $terkini->status !== LaporanPelanggaran::DISETUJUI) {
                return 'Laporan ini sudah tidak berstatus tercatat.';
            }

            $riwayat = DB::table('riwayat_pelanggaran')
                ->where('laporan_pelanggaran_id', $terkini->id)
                ->first();

            if ($riwayat) {
                $dipakai = DB::table('detail_tindak_lanjut')->where('riwayat_pelanggaran_id', $riwayat->id)->exists()
                    || DB::table('detail_surat_pelanggaran')->where('riwayat_pelanggaran_id', $riwayat->id)->exists();

                if ($dipakai) {
                    return 'Pelanggaran ini sudah dipakai untuk tindak lanjut atau surat sehingga tidak bisa dikoreksi.';
                }

                DB::table('riwayat_pelanggaran')->where('id', $riwayat->id)->delete();
            }

            $terkini->update([
                'status'            => LaporanPelanggaran::DIBATALKAN,
                'dibatalkan_at'     => now(),
                'alasan_pembatalan' => $data['alasan'],
            ]);

            RiwayatStatusLaporan::create([
                'laporan_pelanggaran_id' => $terkini->id,
                'user_id'                => $request->user()->id,
                'status_sebelumnya'      => LaporanPelanggaran::DISETUJUI,
                'status_baru'            => LaporanPelanggaran::DIBATALKAN,
                'keterangan'             => 'Dikoreksi Kesiswaan: ' . $data['alasan'],
                'waktu_perubahan'        => now(),
            ]);

            return null;
        });

        if ($error) {
            return back()->withErrors(['aksi' => $error]);
        }

        CatatAktivitas::catat('Laporan dikoreksi', 'Laporan #' . $laporan->id . '. Alasan: ' . Str::limit($data['alasan'], 150));

        return redirect()->route('kesiswaan.laporan.show', $laporan)
            ->with('success', 'Laporan dikoreksi. Poin yang tercatat sudah dihapus.');
    }

    private function bisaDikoreksi(LaporanPelanggaran $laporan, ?object $pencatatan): bool
    {
        if ($laporan->status !== LaporanPelanggaran::DISETUJUI) {
            return false;
        }

        if (! $pencatatan) {
            return true;
        }

        return ! DB::table('detail_tindak_lanjut')->where('riwayat_pelanggaran_id', $pencatatan->id)->exists()
            && ! DB::table('detail_surat_pelanggaran')->where('riwayat_pelanggaran_id', $pencatatan->id)->exists();
    }
}