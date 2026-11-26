<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\FormatNama;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PenugasanWaliController extends Controller
{
    public function index(Request $request)
    {
        $aktifId = (int) DB::table('tahun_ajaran')->where('is_aktif', true)->value('id');
        $tahunId = (int) $request->query('tahun', $aktifId);   // 0 = semua
        $status  = $request->query('status');

        $data = DB::table('penugasan_wali_kelas as w')
            ->join('kelas as k', 'k.id', '=', 'w.kelas_id')
            ->join('tahun_ajaran as t', 't.id', '=', 'w.tahun_ajaran_id')
            ->when($tahunId, fn ($q) => $q->where('w.tahun_ajaran_id', $tahunId))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('w.status', $status))
            ->orderBy('k.tingkat')
            ->orderBy('k.nama_kelas')
            ->select(['w.*', 'k.nama_kelas', 't.nama_tahun_ajaran'])
            ->paginate(15)
            ->withQueryString();

        $guruMap = DB::table('guru')
            ->whereIn('id', $data->pluck('guru_id')->all())
            ->get()
            ->keyBy('id');

        $namaGuru = [];
        foreach ($data as $w) {
            $g = $guruMap->get($w->guru_id);
            $namaGuru[$w->id] = $g ? FormatNama::guru($g) : '-';
        }

        return view('admin.penugasan-wali.index', [
            'data'      => $data,
            'namaGuru'  => $namaGuru,
            'tahunList' => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran']),
            'tahunId'   => $tahunId,
            'status'    => $status,
        ]);
    }

    public function create()
    {
        return view('admin.penugasan-wali.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($salah = $this->cekRentang($data) ?? $this->cekGuruGanda($data, null)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::table('penugasan_wali_kelas')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['kelas_id' => 'Kelas ini sudah punya wali pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.penugasan-wali.index', ['tahun' => $data['tahun_ajaran_id']])
            ->with('success', 'Penugasan wali kelas berhasil ditambahkan.');
    }

    public function edit(int $penugasan)
    {
        $row = DB::table('penugasan_wali_kelas')->where('id', $penugasan)->first();
        abort_unless($row, 404);

        return view('admin.penugasan-wali.form', $this->formData($row));
    }

    public function update(Request $request, int $penugasan)
    {
        $row = DB::table('penugasan_wali_kelas')->where('id', $penugasan)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        if ($salah = $this->cekRentang($data) ?? $this->cekGuruGanda($data, $row->id)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::table('penugasan_wali_kelas')->where('id', $row->id)->update($data + ['updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['kelas_id' => 'Kelas ini sudah punya wali pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.penugasan-wali.index', ['tahun' => $data['tahun_ajaran_id']])
            ->with('success', 'Penugasan wali kelas berhasil diperbarui.');
    }

    public function destroy(int $penugasan)
    {
        $row = DB::table('penugasan_wali_kelas')->where('id', $penugasan)->first();
        abort_unless($row, 404);

        try {
            DB::table('penugasan_wali_kelas')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Penugasan ini sudah dipakai data lain sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        return redirect()->route('admin.penugasan-wali.index')
            ->with('success', 'Penugasan wali kelas berhasil dihapus.');
    }

    private function formData(?object $row): array
    {
        $guruList = DB::table('guru')
            ->whereNull('deleted_at')
            ->get()
            ->filter(fn ($g) => ($g->status ?? 'aktif') === 'aktif' || ($row && (int) $g->id === (int) $row->guru_id))
            ->map(fn ($g) => ['id' => (int) $g->id, 'label' => FormatNama::guru($g)])
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $kelasList = DB::table('kelas')
            ->whereNull('deleted_at')
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($row, fn ($w) => $w->orWhere('id', $row->kelas_id)))
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get(['id', 'nama_kelas']);

        return [
            'penugasan' => $row,
            'guruList'  => $guruList,
            'kelasList' => $kelasList,
            'tahunList' => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran', 'is_aktif']),
        ];
    }

    /** Rentang penugasan harus berada di dalam tahun ajaran. */
    private function cekRentang(array $d): ?array
    {
        $ta = DB::table('tahun_ajaran')->where('id', $d['tahun_ajaran_id'])->first();

        if (! $ta) {
            return null;
        }

        $mulaiLuar   = $d['tanggal_mulai'] < $ta->tanggal_mulai || $d['tanggal_mulai'] > $ta->tanggal_selesai;
        $selesaiLuar = $d['tanggal_selesai'] !== null && $d['tanggal_selesai'] > $ta->tanggal_selesai;

        if ($mulaiLuar || $selesaiLuar) {
            return ['tanggal_mulai' => 'Rentang penugasan harus berada di dalam tahun ajaran '
                . $ta->nama_tahun_ajaran . ' ('
                . $ta->tanggal_mulai . ' s.d. ' . $ta->tanggal_selesai . ').'];
        }

        return null;
    }

    /** Satu guru tidak boleh jadi wali dua kelas aktif pada tahun ajaran yang sama. */
    private function cekGuruGanda(array $d, ?int $id): ?array
    {
        if ($d['status'] !== 'aktif') {
            return null;
        }

        $lain = DB::table('penugasan_wali_kelas as w')
            ->join('kelas as k', 'k.id', '=', 'w.kelas_id')
            ->where('w.guru_id', $d['guru_id'])
            ->where('w.tahun_ajaran_id', $d['tahun_ajaran_id'])
            ->where('w.status', 'aktif')
            ->when($id, fn ($q) => $q->where('w.id', '!=', $id))
            ->first(['k.nama_kelas']);

        if ($lain) {
            return ['guru_id' => 'Guru ini sudah menjadi wali kelas aktif di ' . $lain->nama_kelas
                . ' pada tahun ajaran yang sama.'];
        }

        return null;
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'guru_id'         => ['required', 'integer', Rule::exists('guru', 'id')->whereNull('deleted_at')],
            'kelas_id'        => ['required', 'integer',
                Rule::exists('kelas', 'id')->whereNull('deleted_at'),
                Rule::unique('penugasan_wali_kelas', 'kelas_id')
                    ->where('tahun_ajaran_id', (int) $request->input('tahun_ajaran_id'))
                    ->ignore($id)],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after:tanggal_mulai'],
            'status'          => ['required', 'in:aktif,nonaktif'],
        ], [
            'tahun_ajaran_id.required' => 'Pilih tahun ajaran.',
            'guru_id.required'         => 'Pilih guru.',
            'guru_id.exists'           => 'Guru tidak valid atau sudah dihapus.',
            'kelas_id.required'        => 'Pilih kelas.',
            'kelas_id.exists'          => 'Kelas tidak valid atau sudah dihapus.',
            'kelas_id.unique'          => 'Kelas ini sudah punya wali pada tahun ajaran tersebut.',
            'tanggal_mulai.required'   => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after'    => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        return [
            'tahun_ajaran_id' => (int) $data['tahun_ajaran_id'],
            'guru_id'         => (int) $data['guru_id'],
            'kelas_id'        => (int) $data['kelas_id'],
            'tanggal_mulai'   => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'] ?? null,
            'status'          => $data['status'],
        ];
    }
}