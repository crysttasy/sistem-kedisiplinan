<?php

namespace App\Http\Controllers;

use App\Models\LaporanPelanggaran;
use App\Models\RiwayatStatusLaporan;
use App\Support\CatatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PemeriksaanController extends Controller
{
    private function bobotBerlaku(int $jenisId, string $tanggal)
    {
        return DB::table('bobot_poin')
            ->where('jenis_pelanggaran_id', $jenisId)
            ->whereDate('tanggal_mulai_berlaku', '<=', $tanggal)
            ->where(function ($q) use ($tanggal) {
                $q->whereNull('tanggal_selesai_berlaku')
                  ->orWhereDate('tanggal_selesai_berlaku', '>=', $tanggal);
            })
            ->orderByDesc('tanggal_mulai_berlaku')
            ->first();
    }

    private function periodeBerlaku(string $tanggal)
    {
        return DB::table('periode_poin')
            ->where('status', 'aktif')
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->first();
    }

    public function index(Request $request)
    {
        $laporan = LaporanPelanggaran::with(['siswa', 'jenis', 'pelapor'])
            ->where('status', LaporanPelanggaran::MENUNGGU)
            ->orderBy('waktu_dilaporkan', 'asc')
            ->paginate(10);

        $kelasMap = DB::table('riwayat_kelas_siswa as rk')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->whereIn('rk.id', $laporan->pluck('riwayat_kelas_siswa_id'))
            ->pluck('k.nama_kelas', 'rk.id');

        return view('kesiswaan.laporan.index', compact('laporan', 'kelasMap'));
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

        $tanggal = $laporan->waktu_kejadian->toDateString();
        $bobot   = $this->bobotBerlaku($laporan->jenis_pelanggaran_id, $tanggal);
        $periode = $this->periodeBerlaku($tanggal);

        $akumulasi = $periode
            ? (int) DB::table('riwayat_pelanggaran')
                ->where('siswa_id', $laporan->siswa_id)
                ->where('periode_poin_id', $periode->id)
                ->sum('poin_diberikan')
            : null;

        $pemeriksaan = DB::table('pemeriksaan_pelanggaran as pp')
            ->join('users as u', 'u.id', '=', 'pp.pemeriksa_id')
            ->where('pp.laporan_pelanggaran_id', $laporan->id)
            ->first(['pp.*', 'u.name as nama_pemeriksa']);

        return view('kesiswaan.laporan.show', compact(
            'laporan', 'kelas', 'bobot', 'periode', 'akumulasi', 'pemeriksaan', 'kembali'
        ));
    }

    public function setujui(Request $request, LaporanPelanggaran $laporan)
    {
        $data = $request->validate([
            'catatan_pemeriksaan' => ['nullable', 'string', 'max:500'],
        ]);

        $error = DB::transaction(function () use ($laporan, $data, $request) {
            $terkini = LaporanPelanggaran::lockForUpdate()->find($laporan->id);

            if ($terkini->status !== LaporanPelanggaran::MENUNGGU) {
                return 'Laporan sudah tidak berstatus menunggu pemeriksaan (mungkin dibatalkan atau sudah diputuskan).';
            }

            $tanggal = $terkini->waktu_kejadian->toDateString();
            $bobot   = $this->bobotBerlaku($terkini->jenis_pelanggaran_id, $tanggal);
            $periode = $this->periodeBerlaku($tanggal);

            if (! $bobot) {
                return 'Bobot poin untuk jenis pelanggaran ini belum dikonfigurasi pada tanggal kejadian. Hubungi Admin.';
            }
            if (! $periode) {
                return 'Periode poin aktif untuk tanggal kejadian belum dikonfigurasi. Hubungi Admin.';
            }

            $now = now();

            DB::table('pemeriksaan_pelanggaran')->insert([
                'laporan_pelanggaran_id' => $terkini->id,
                'pemeriksa_id'           => $request->user()->id,
                'keputusan'              => 'disetujui',
                'catatan_pemeriksaan'    => $data['catatan_pemeriksaan'] ?? null,
                'alasan_penolakan'       => null,
                'waktu_pemeriksaan'      => $now,
                'created_at'             => $now,
                'updated_at'             => $now,
            ]);

            $terkini->update(['status' => LaporanPelanggaran::DISETUJUI]);

            RiwayatStatusLaporan::create([
                'laporan_pelanggaran_id' => $terkini->id,
                'user_id'                => $request->user()->id,
                'status_sebelumnya'      => LaporanPelanggaran::MENUNGGU,
                'status_baru'            => LaporanPelanggaran::DISETUJUI,
                'keterangan'             => $data['catatan_pemeriksaan'] ?? 'Laporan disetujui.',
                'waktu_perubahan'        => $now,
            ]);

            DB::table('riwayat_pelanggaran')->insert([
                'laporan_pelanggaran_id' => $terkini->id,
                'siswa_id'               => $terkini->siswa_id,
                'jenis_pelanggaran_id'   => $terkini->jenis_pelanggaran_id,
                'bobot_poin_id'          => $bobot->id,
                'periode_poin_id'        => $periode->id,
                'poin_diberikan'         => $bobot->nilai_poin,
                'waktu_kejadian'         => $terkini->waktu_kejadian,
                'waktu_disetujui'        => $now,
                'keterangan'             => $data['catatan_pemeriksaan'] ?? null,
                'created_at'             => $now,
                'updated_at'             => $now,
            ]);

            return null;
        });

        if ($error) {
            return back()->withErrors(['aksi' => $error]);
        }

        CatatAktivitas::catat('Laporan disetujui', 'Laporan #' . $laporan->id . ' disetujui dan dicatat sebagai pelanggaran resmi.');

        return redirect()->route('kesiswaan.laporan.show', $laporan)
            ->with('success', 'Laporan disetujui dan dicatat sebagai pelanggaran resmi.');
    }

    public function tolak(Request $request, LaporanPelanggaran $laporan)
    {
        $data = $request->validate([
            'alasan_penolakan'    => ['required', 'string', 'min:5', 'max:500'],
            'catatan_pemeriksaan' => ['nullable', 'string', 'max:500'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $error = DB::transaction(function () use ($laporan, $data, $request) {
            $terkini = LaporanPelanggaran::lockForUpdate()->find($laporan->id);

            if ($terkini->status !== LaporanPelanggaran::MENUNGGU) {
                return 'Laporan sudah tidak berstatus menunggu pemeriksaan (mungkin dibatalkan atau sudah diputuskan).';
            }

            $now = now();

            DB::table('pemeriksaan_pelanggaran')->insert([
                'laporan_pelanggaran_id' => $terkini->id,
                'pemeriksa_id'           => $request->user()->id,
                'keputusan'              => 'ditolak',
                'catatan_pemeriksaan'    => $data['catatan_pemeriksaan'] ?? null,
                'alasan_penolakan'       => $data['alasan_penolakan'],
                'waktu_pemeriksaan'      => $now,
                'created_at'             => $now,
                'updated_at'             => $now,
            ]);

            $terkini->update(['status' => LaporanPelanggaran::DITOLAK]);

            RiwayatStatusLaporan::create([
                'laporan_pelanggaran_id' => $terkini->id,
                'user_id'                => $request->user()->id,
                'status_sebelumnya'      => LaporanPelanggaran::MENUNGGU,
                'status_baru'            => LaporanPelanggaran::DITOLAK,
                'keterangan'             => $data['alasan_penolakan'],
                'waktu_perubahan'        => $now,
            ]);

            return null;
        });

        if ($error) {
            return back()->withErrors(['aksi' => $error]);
        }

        CatatAktivitas::catat('Laporan ditolak', 'Laporan #' . $laporan->id . '. Alasan: ' . Str::limit($data['alasan_penolakan'], 150));

        return redirect()->route('kesiswaan.laporan.show', $laporan)
            ->with('success', 'Laporan ditolak. Tidak ada poin yang ditambahkan.');
    }
}