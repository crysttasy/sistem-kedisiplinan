<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AnggotaOsisController extends Controller
{
    public function index(Request $request)
    {
        $periodeAktif = (int) DB::table('periode_osis')->where('status', 'aktif')->orderByDesc('tanggal_mulai')->value('id');
        $periodeId = (int) $request->query('periode', $periodeAktif);   // 0 = semua
        $status    = $request->query('status');
        $cari      = trim((string) $request->query('cari'));

        $data = DB::table('anggota_osis as a')
            ->join('siswa as s', 's.id', '=', 'a.siswa_id')
            ->join('periode_osis as p', 'p.id', '=', 'a.periode_osis_id')
            ->leftJoin('jabatan_osis as j', 'j.id', '=', 'a.jabatan_osis_id')
            ->leftJoin('seksi_bidang_osis as b', 'b.id', '=', 'a.seksi_bidang_osis_id')
            ->when($periodeId, fn ($q) => $q->where('a.periode_osis_id', $periodeId))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('a.status', $status))
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('s.nama_siswa', 'like', "%{$cari}%")
                ->orWhere('s.nis', 'like', "%{$cari}%")))
            ->orderBy('p.tanggal_mulai', 'desc')
            ->orderByRaw('j.urutan IS NULL, j.urutan')
            ->orderBy('s.nama_siswa')
            ->select([
                'a.*', 's.nama_siswa', 's.nis', 'p.nama_periode',
                'j.nama_jabatan', 'b.nama_bidang',
            ])
            ->paginate(15)
            ->withQueryString();

        return view('admin.anggota-osis.index', [
            'data'        => $data,
            'periodeList' => DB::table('periode_osis')->orderByDesc('tanggal_mulai')->get(['id', 'nama_periode']),
            'periodeId'   => $periodeId,
            'status'      => $status,
            'cari'        => $cari,
        ]);
    }

    public function create()
    {
        return view('admin.anggota-osis.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        try {
            DB::table('anggota_osis')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['siswa_id' => 'Siswa ini sudah terdaftar di periode OSIS tersebut.']);
        }

        return redirect()->route('admin.anggota-osis.index')
            ->with('success', 'Anggota OSIS berhasil ditambahkan.');
    }

    public function edit(int $anggota)
    {
        $row = DB::table('anggota_osis')->where('id', $anggota)->first();
        abort_unless($row, 404);

        return view('admin.anggota-osis.form', $this->formData($row));
    }

    public function update(Request $request, int $anggota)
    {
        $row = DB::table('anggota_osis')->where('id', $anggota)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        try {
            DB::table('anggota_osis')->where('id', $row->id)->update($data + ['updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['siswa_id' => 'Siswa ini sudah terdaftar di periode OSIS tersebut.']);
        }

        return redirect()->route('admin.anggota-osis.index')
            ->with('success', 'Anggota OSIS berhasil diperbarui.');
    }

    public function destroy(int $anggota)
    {
        $row = DB::table('anggota_osis')->where('id', $anggota)->first();
        abort_unless($row, 404);

        try {
            DB::table('anggota_osis')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Data ini sudah dipakai data lain sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        return redirect()->route('admin.anggota-osis.index')
            ->with('success', 'Anggota OSIS berhasil dihapus.');
    }

    /** Jabatan yang otomatis masuk seksi/bidang Inti. */
    private static function jabatanInti(?string $nama): bool
    {
        $n = mb_strtolower(trim((string) $nama));

        return in_array($n, ['ketua osis', 'wakil ketua osis'], true)
            || str_starts_with($n, 'sekretaris')
            || str_starts_with($n, 'bendahara');
    }

    /** Ambil id seksi "Inti". Dibuat otomatis kalau belum ada. */
    private function idInti(): int
    {
        $id = DB::table('seksi_bidang_osis')->whereRaw('LOWER(nama_bidang) = ?', ['inti'])->value('id');

        if (! $id) {
            $id = DB::table('seksi_bidang_osis')->insertGetId([
                'nama_bidang' => 'Inti',
                'deskripsi'   => null,
                'urutan'      => (int) DB::table('seksi_bidang_osis')->max('urutan') + 1,
                'status'      => 'aktif',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        return (int) $id;
    }

    private function formData(?object $row): array
    {
        $siswaQ = DB::table('siswa')->whereNull('deleted_at')
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($row, fn ($w) => $w->orWhere('id', $row->siswa_id)));

        $jabatanQ = DB::table('jabatan_osis')
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($row && $row->jabatan_osis_id, fn ($w) => $w->orWhere('id', $row->jabatan_osis_id)));

        // Daftar bidang tanpa Inti: Inti hanya diisi otomatis lewat jabatan.
        $seksiQ = DB::table('seksi_bidang_osis')
            ->whereRaw('LOWER(nama_bidang) <> ?', ['inti'])
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($row && $row->seksi_bidang_osis_id, fn ($w) => $w->orWhere('id', $row->seksi_bidang_osis_id)));

        $jabatanList = $jabatanQ->orderBy('urutan')->orderBy('nama_jabatan')
            ->get(['id', 'nama_jabatan'])
            ->map(function ($j) {
                $j->inti = self::jabatanInti($j->nama_jabatan);
                return $j;
            });

        return [
            'anggota'     => $row,
            'siswaList'   => $siswaQ->orderBy('nama_siswa')->get(['id', 'nis', 'nama_siswa']),
            'periodeList' => DB::table('periode_osis')->orderByDesc('tanggal_mulai')->get(['id', 'nama_periode', 'status']),
            'jabatanList' => $jabatanList,
            'seksiList'   => $seksiQ->orderBy('urutan')->orderBy('nama_bidang')->get(['id', 'nama_bidang']),
        ];
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $jabatanId = (int) $request->input('jabatan_osis_id');
        $jabatan   = $jabatanId ? DB::table('jabatan_osis')->where('id', $jabatanId)->first() : null;
        $inti      = $jabatan && self::jabatanInti($jabatan->nama_jabatan);

        $data = $request->validate([
            'periode_osis_id'      => ['required', 'integer', 'exists:periode_osis,id'],
            'siswa_id'             => ['required', 'integer',
                Rule::exists('siswa', 'id')->whereNull('deleted_at'),
                Rule::unique('anggota_osis', 'siswa_id')
                    ->where('periode_osis_id', (int) $request->input('periode_osis_id'))
                    ->ignore($id)],
            'jabatan_osis_id'      => ['nullable', 'integer', 'exists:jabatan_osis,id'],
            'seksi_bidang_osis_id' => $inti
                ? ['nullable']
                : ['required', 'integer', 'exists:seksi_bidang_osis,id'],
            'tanggal_mulai'        => ['required', 'date'],
            'tanggal_selesai'      => ['nullable', 'date', 'after:tanggal_mulai'],
            'status'               => ['required', 'in:aktif,nonaktif'],
        ], [
            'periode_osis_id.required'      => 'Pilih periode OSIS.',
            'siswa_id.required'             => 'Pilih siswa.',
            'siswa_id.unique'               => 'Siswa ini sudah terdaftar di periode OSIS tersebut.',
            'seksi_bidang_osis_id.required' => 'Seksi/Bidang wajib diisi.',
            'tanggal_mulai.required'        => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after'         => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        if ($inti) {
            $data['seksi_bidang_osis_id'] = $this->idInti();
        } else {
            $nama = DB::table('seksi_bidang_osis')->where('id', $data['seksi_bidang_osis_id'])->value('nama_bidang');
            if (mb_strtolower(trim((string) $nama)) === 'inti') {
                throw ValidationException::withMessages([
                    'seksi_bidang_osis_id' => 'Seksi Inti hanya untuk Ketua OSIS, Wakil Ketua OSIS, Sekretaris, dan Bendahara.',
                ]);
            }
        }

        $data['jabatan_osis_id'] = $data['jabatan_osis_id'] ?? null;
        $data['tanggal_selesai'] = $data['tanggal_selesai'] ?? null;

        return $data;
    }
}