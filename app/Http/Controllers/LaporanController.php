<?php

namespace App\Http\Controllers;

use App\Models\BuktiPelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\LaporanPelanggaran;
use App\Models\RiwayatStatusLaporan;
use App\Models\User;
use App\Support\CatatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaporanController extends Controller
{
    private function peran(): string
    {
        /** @var User|null $user */
        $user = Auth::user();

        return $user?->hasRole('Guru Mata Pelajaran')
            ? 'Guru Mata Pelajaran'
            : 'OSIS';
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $cari   = trim((string) $request->query('cari'));

        $laporan = LaporanPelanggaran::with(['siswa', 'jenis'])
            ->where('user_id', $request->user()->id)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari, fn ($q) => $q->whereHas(
                'siswa',
                fn ($s) => $s->where('nama_siswa', 'like', "%{$cari}%")
            ))
            ->latest('waktu_dilaporkan')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', [
            'laporan' => $laporan,
            'status'  => $status,
            'cari'    => $cari,
            'peran'   => $this->peran(),
        ]);
    }

    public function create()
    {
        return view('laporan.create', [
            'peran'     => $this->peran(),
            'kelasList' => DB::table('kelas')->orderBy('nama_kelas')->pluck('nama_kelas'),
        ]);
    }

    /**
     * Saran siswa saat mengetik (nama atau NIS). Mengembalikan JSON.
     */
    public function cariSiswa(Request $request)
    {
        $q = trim((string) $request->query('q'));

        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $hasil = DB::table('riwayat_kelas_siswa as rk')
            ->join('siswa as s', 's.id', '=', 'rk.siswa_id')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rk.status', 'aktif')
            ->where('s.status', 'aktif')
            ->whereNull('s.deleted_at')
            ->where(function ($w) use ($q) {
                $w->where('s.nama_siswa', 'like', "%{$q}%")
                  ->orWhere('s.nis', 'like', "%{$q}%");
            })
            ->orderBy('s.nama_siswa')
            ->orderBy('k.nama_kelas')
            ->limit(10)
            ->get([
                'rk.id as id',
                's.nama_siswa',
                's.nis',
                'k.nama_kelas',
            ])
            ->map(fn ($r) => [
                'id'    => $r->id,
                'label' => "{$r->nama_siswa} ({$r->nama_kelas}) - NIS {$r->nis}",
            ])
            ->values();

        return response()->json($hasil);
    }

    /**
     * Saran jenis pelanggaran saat mengetik (kode atau nama). Mengembalikan JSON.
     */
    public function cariJenis(Request $request)
    {
        $q = trim((string) $request->query('q'));

        if ($q === '') {
            return response()->json([]);
        }

        $hasil = JenisPelanggaran::where('status', 'aktif')
            ->where(function ($x) use ($q) {
                $x->where('nama_pelanggaran', 'like', "%{$q}%")
                  ->orWhere('kode_pelanggaran', 'like', "%{$q}%");
            })
            ->orderBy('kode_pelanggaran')
            ->limit(10)
            ->get(['id', 'kode_pelanggaran', 'nama_pelanggaran'])
            ->map(fn ($j) => [
                'id'    => $j->id,
                'label' => "{$j->kode_pelanggaran} - {$j->nama_pelanggaran}",
            ])
            ->values();

        return response()->json($hasil);
    }

    public function store(Request $request)
    {
        $peran = $this->peran();

        $data = $request->validate([
            'riwayat_kelas_siswa_id' => ['required', 'integer'],
            'jenis_pelanggaran_id'   => ['required', 'integer', 'exists:jenis_pelanggaran,id'],
            'kelas_lokasi'           => $peran === 'Guru Mata Pelajaran'
                ? ['required', 'string', 'max:50']
                : ['nullable'],
            'bukti'   => ['required', 'array', 'min:1', 'max:5'],
            'bukti.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ], [
            'riwayat_kelas_siswa_id.required' => 'Ketik nama siswa, lalu pilih dari daftar saran.',
            'jenis_pelanggaran_id.required'   => 'Ketik jenis pelanggaran, lalu pilih dari daftar saran.',
            'kelas_lokasi.required'           => 'Ketik kelas tempat kejadian.',
            'bukti.required'                  => 'Foto bukti wajib diambil.',
            'bukti.min'                       => 'Foto bukti wajib diambil.',
            'bukti.max'                       => 'Maksimal 5 foto.',
            'bukti.*.image'                   => 'Bukti harus berupa foto.',
            'bukti.*.mimes'                   => 'Foto harus berformat JPG atau PNG.',
            'bukti.*.max'                     => 'Ukuran tiap foto maksimal 5 MB.',
        ]);

        // Lokasi ditentukan server berdasarkan peran, bukan dari browser.
        $lokasi = $peran === 'OSIS'
            ? 'Gerbang Masuk'
            : 'Kelas ' . trim($data['kelas_lokasi']);

        // Waktu kejadian selalu waktu server saat laporan dikirim.
        $waktuKejadian = now();

        $riwayat = DB::table('riwayat_kelas_siswa')
            ->where('id', $data['riwayat_kelas_siswa_id'])
            ->where('status', 'aktif')
            ->first();

        if (! $riwayat) {
            return back()->withInput()->withErrors([
                'riwayat_kelas_siswa_id' => 'Data siswa tidak valid. Pilih ulang dari daftar saran.',
            ]);
        }

        $duplikat = LaporanPelanggaran::where('siswa_id', $riwayat->siswa_id)
            ->where('jenis_pelanggaran_id', $data['jenis_pelanggaran_id'])
            ->where('waktu_kejadian', '>=', now()->subMinutes(10))
            ->whereIn('status', [
                LaporanPelanggaran::MENUNGGU,
                LaporanPelanggaran::DISETUJUI,
            ])
            ->exists();

        if ($duplikat) {
            return back()->withInput()->withErrors([
                'riwayat_kelas_siswa_id' =>
                    'Laporan untuk siswa dan jenis pelanggaran yang sama baru saja dikirim.',
            ]);
        }

        $user  = $request->user();
        $files = $request->file('bukti', []);

        try {
            $laporan = DB::transaction(function () use ($data, $riwayat, $user, $files, $waktuKejadian, $lokasi, $peran) {
                $laporan = LaporanPelanggaran::create([
                    'user_id'                => $user->id,
                    'peran_pelapor'          => $peran,
                    'siswa_id'               => $riwayat->siswa_id,
                    'riwayat_kelas_siswa_id' => $riwayat->id,
                    'jenis_pelanggaran_id'   => $data['jenis_pelanggaran_id'],
                    'waktu_kejadian'         => $waktuKejadian,
                    'lokasi'                 => $lokasi,
                    'kronologi'              => '-',
                    'status'                 => LaporanPelanggaran::MENUNGGU,
                    'waktu_dilaporkan'       => now(),
                ]);

                RiwayatStatusLaporan::create([
                    'laporan_pelanggaran_id' => $laporan->id,
                    'user_id'                => $user->id,
                    'status_sebelumnya'      => null,
                    'status_baru'            => LaporanPelanggaran::MENUNGGU,
                    'keterangan'             => 'Laporan dikirim.',
                    'waktu_perubahan'        => now(),
                ]);

                foreach ($files as $file) {
                    $nama = $file->getClientOriginalName();
                    $mime = $file->getMimeType();
                    $size = $file->getSize();

                    $path = $file->store("bukti-laporan/{$laporan->id}", 'local');

                    BuktiPelanggaran::create([
                        'laporan_pelanggaran_id' => $laporan->id,
                        'nama_file'              => $nama,
                        'path_file'              => $path,
                        'jenis_file'             => $mime,
                        'ukuran_file'            => $size,
                    ]);
                }

                return $laporan;
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'bukti' => 'Laporan gagal disimpan. Silakan coba lagi.',
            ]);
        }

        CatatAktivitas::catat('Laporan dibuat', 'Laporan #' . $laporan->id . ' dikirim dan menunggu pemeriksaan.');

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('success', 'Laporan berhasil dikirim dan menunggu pemeriksaan Kesiswaan.');
    }

    public function show(Request $request, LaporanPelanggaran $laporan)
    {
        abort_unless($laporan->user_id === $request->user()->id, 403);

        $laporan->load(['siswa', 'jenis', 'bukti', 'riwayatStatus.user']);

        $kelas = DB::table('riwayat_kelas_siswa as rk')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rk.id', $laporan->riwayat_kelas_siswa_id)
            ->value('k.nama_kelas');

        return view('laporan.show', [
            'laporan' => $laporan,
            'kelas'   => $kelas,
            'peran'   => $this->peran(),
        ]);
    }

    public function batalkan(Request $request, LaporanPelanggaran $laporan)
    {
        abort_unless($laporan->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'alasan_pembatalan' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan_pembatalan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan_pembatalan.min'      => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        $berhasil = DB::transaction(function () use ($laporan, $data, $request) {
            $terkini = LaporanPelanggaran::lockForUpdate()->find($laporan->id);

            if (! $terkini || $terkini->status !== LaporanPelanggaran::MENUNGGU) {
                return false;
            }

            $terkini->update([
                'status'            => LaporanPelanggaran::DIBATALKAN,
                'dibatalkan_at'     => now(),
                'alasan_pembatalan' => $data['alasan_pembatalan'],
            ]);

            RiwayatStatusLaporan::create([
                'laporan_pelanggaran_id' => $terkini->id,
                'user_id'                => $request->user()->id,
                'status_sebelumnya'      => LaporanPelanggaran::MENUNGGU,
                'status_baru'            => LaporanPelanggaran::DIBATALKAN,
                'keterangan'             => $data['alasan_pembatalan'],
                'waktu_perubahan'        => now(),
            ]);

            return true;
        });

        if (! $berhasil) {
            return back()->withErrors([
                'alasan_pembatalan' => 'Laporan sudah diperiksa sehingga tidak dapat dibatalkan.',
            ]);
        }

        CatatAktivitas::catat('Laporan dibatalkan', 'Laporan #' . $laporan->id . '. Alasan: ' . Str::limit($data['alasan_pembatalan'], 150));

        return redirect()
            ->route('laporan.show', $laporan)
            ->with('success', 'Laporan berhasil dibatalkan.');
    }

    public function bukti(Request $request, BuktiPelanggaran $bukti)
    {
        $user = $request->user();

        abort_unless(
            $bukti->laporan->user_id === $user->id
            || $user->hasRole('Guru Piket/Kesiswaan'),
            403
        );

        abort_unless(Storage::disk('local')->exists($bukti->path_file), 404);

        return response()->download(
            Storage::disk('local')->path($bukti->path_file),
            $bukti->nama_file
        );
    }
}