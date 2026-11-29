<?php

namespace App\Http\Controllers;

use App\Models\BuktiPelanggaran;
use App\Models\JenisPelanggaran;
use App\Models\LaporanPelanggaran;
use App\Models\RiwayatStatusLaporan;
use App\Models\User;
use App\Services\PencatatanPelanggaran;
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

        // Poin langsung tercatat saat laporan dikirim, jadi bobot dan periode wajib ada.
        $tanggalKejadian = $waktuKejadian->toDateString();
        $bobot   = PencatatanPelanggaran::bobotBerlaku((int) $data['jenis_pelanggaran_id'], $tanggalKejadian);
        $periode = PencatatanPelanggaran::periodeBerlaku($tanggalKejadian);

        if (! $bobot || ! $periode) {
            return back()->withInput()->withErrors([
                'jenis_pelanggaran_id' => ! $bobot
                    ? 'Bobot poin untuk jenis pelanggaran ini belum diatur. Hubungi Admin.'
                    : 'Periode poin aktif belum diatur. Hubungi Admin.',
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
            $laporan = DB::transaction(function () use ($data, $riwayat, $user, $files, $waktuKejadian, $lokasi, $peran, $bobot, $periode) {
                $laporan = LaporanPelanggaran::create([
                    'user_id'                => $user->id,
                    'peran_pelapor'          => $peran,
                    'siswa_id'               => $riwayat->siswa_id,
                    'riwayat_kelas_siswa_id' => $riwayat->id,
                    'jenis_pelanggaran_id'   => $data['jenis_pelanggaran_id'],
                    'waktu_kejadian'         => $waktuKejadian,
                    'lokasi'                 => $lokasi,
                    'kronologi'              => '-',
                    'status'                 => LaporanPelanggaran::DISETUJUI,
                    'waktu_dilaporkan'       => now(),
                ]);

                RiwayatStatusLaporan::create([
                    'laporan_pelanggaran_id' => $laporan->id,
                    'user_id'                => $user->id,
                    'status_sebelumnya'      => null,
                    'status_baru'            => LaporanPelanggaran::DISETUJUI,
                    'keterangan'             => 'Laporan dikirim dan poin langsung tercatat.',
                    'waktu_perubahan'        => now(),
                ]);

                DB::table('riwayat_pelanggaran')->insert([
                    'laporan_pelanggaran_id' => $laporan->id,
                    'siswa_id'               => $riwayat->siswa_id,
                    'jenis_pelanggaran_id'   => $data['jenis_pelanggaran_id'],
                    'bobot_poin_id'          => $bobot->id,
                    'periode_poin_id'        => $periode->id,
                    'poin_diberikan'         => $bobot->nilai_poin,
                    'waktu_kejadian'         => $waktuKejadian,
                    'waktu_disetujui'        => now(),
                    'keterangan'             => null,
                    'created_at'             => now(),
                    'updated_at'             => now(),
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

        CatatAktivitas::catat('Laporan dibuat', 'Laporan #' . $laporan->id . ' dikirim dan poin tercatat.');

        // Kembali ke form agar pelapor bisa langsung membuat laporan berikutnya.
        return redirect()
            ->route('laporan.create')
            ->with('success', 'Laporan berhasil dikirim dan poin siswa sudah tercatat.');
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

        // Ditampilkan langsung di browser (inline) agar bisa dipakai sebagai <img>.
        // Sebelumnya memakai download() sehingga gambar tidak tampil di halaman.
        $mime = $bukti->jenis_file ?: Storage::disk('local')->mimeType($bukti->path_file);
        if (! in_array($mime, ['image/jpeg', 'image/png'], true)) {
            $mime = 'application/octet-stream';
        }

        return response()->file(
            Storage::disk('local')->path($bukti->path_file),
            [
                'Content-Type'           => $mime,
                'Content-Disposition'    => 'inline; filename="' . addslashes($bukti->nama_file) . '"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control'          => 'private, max-age=3600',
            ]
        );
    }
}