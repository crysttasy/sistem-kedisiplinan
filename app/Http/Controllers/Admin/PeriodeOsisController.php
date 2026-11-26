<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeriodeOsisController extends Controller
{
    public function index(Request $request)
    {
        $aktifId = (int) DB::table('tahun_ajaran')->where('is_aktif', true)->value('id');
        $tahunId = (int) $request->query('tahun', $aktifId);   // 0 = semua

        $data = DB::table('periode_osis as p')
            ->join('tahun_ajaran as t', 't.id', '=', 'p.tahun_ajaran_id')
            ->when($tahunId, fn ($q) => $q->where('p.tahun_ajaran_id', $tahunId))
            ->orderByDesc('p.tanggal_mulai')
            ->select(['p.*', 't.nama_tahun_ajaran'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.periode-osis.index', [
            'data'      => $data,
            'tahunList' => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran']),
            'tahunId'   => $tahunId,
        ]);
    }

    public function create()
    {
        return view('admin.periode-osis.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        try {
            DB::table('periode_osis')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['nama_periode' => 'Nama periode ini sudah ada pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.periode-osis.index')
            ->with('success', 'Periode OSIS berhasil ditambahkan.');
    }

    public function edit(int $periode)
    {
        $row = DB::table('periode_osis')->where('id', $periode)->first();
        abort_unless($row, 404);

        return view('admin.periode-osis.form', $this->formData($row));
    }

    public function update(Request $request, int $periode)
    {
        $row = DB::table('periode_osis')->where('id', $periode)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        try {
            DB::table('periode_osis')->where('id', $row->id)->update($data + ['updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['nama_periode' => 'Nama periode ini sudah ada pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.periode-osis.index')
            ->with('success', 'Periode OSIS berhasil diperbarui.');
    }

    public function destroy(int $periode)
    {
        $row = DB::table('periode_osis')->where('id', $periode)->first();
        abort_unless($row, 404);

        if (DB::table('anggota_osis')->where('periode_osis_id', $row->id)->exists()) {
            return back()->with('error',
                'Periode ini masih punya anggota OSIS. Hapus atau pindahkan anggotanya dulu, atau ubah status periode menjadi nonaktif.');
        }

        try {
            DB::table('periode_osis')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Periode ini sudah dipakai data lain sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        return redirect()->route('admin.periode-osis.index')
            ->with('success', 'Periode OSIS berhasil dihapus.');
    }

    private function formData(?object $row): array
    {
        return [
            'periode'   => $row,
            'tahunList' => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran', 'is_aktif']),
        ];
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'nama_periode'    => ['required', 'string', 'max:50',
                Rule::unique('periode_osis', 'nama_periode')
                    ->where('tahun_ajaran_id', (int) $request->input('tahun_ajaran_id'))
                    ->ignore($id)],
            'tanggal_mulai'   => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after:tanggal_mulai'],
            'status'          => ['required', 'in:aktif,nonaktif'],
            'keterangan'      => ['nullable', 'string', 'max:500'],
        ], [
            'tahun_ajaran_id.required' => 'Pilih tahun ajaran.',
            'nama_periode.required'    => 'Nama periode wajib diisi.',
            'nama_periode.unique'      => 'Nama periode ini sudah ada pada tahun ajaran tersebut.',
            'tanggal_mulai.required'   => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after'    => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $data['tanggal_selesai'] = $data['tanggal_selesai'] ?? null;
        $data['keterangan']      = $data['keterangan'] ?? null;

        return $data;
    }
}