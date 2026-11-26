<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AngkatanController extends Controller
{
    public function index()
    {
        $data = DB::table('angkatan as a')
            ->leftJoin('kelas as k', fn ($j) => $j->on('k.angkatan_id', '=', 'a.id')->whereNull('k.deleted_at'))
            ->groupBy('a.id', 'a.nomor_angkatan', 'a.tahun_masuk', 'a.status', 'a.created_at', 'a.updated_at')
            ->orderByDesc('a.nomor_angkatan')
            ->select(['a.*', DB::raw('COUNT(k.id) as jumlah_kelas')])
            ->paginate(15);

        return view('admin.angkatan.index', compact('data'));
    }

    public function create()
    {
        return view('admin.angkatan.form', [
            'angkatan'     => null,
            'saranNomor'   => (int) DB::table('angkatan')->max('nomor_angkatan') + 1,
            'saranTahun'   => DB::table('angkatan')->max('tahun_masuk')
                ? (int) DB::table('angkatan')->max('tahun_masuk') + 1
                : (int) date('Y'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('angkatan')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('admin.angkatan.index')
            ->with('success', 'Angkatan berhasil ditambahkan.');
    }

    public function edit(int $angkatan)
    {
        $row = DB::table('angkatan')->where('id', $angkatan)->first();
        abort_unless($row, 404);

        return view('admin.angkatan.form', [
            'angkatan'   => $row,
            'saranNomor' => $row->nomor_angkatan,
            'saranTahun' => $row->tahun_masuk,
        ]);
    }

    public function update(Request $request, int $angkatan)
    {
        $row = DB::table('angkatan')->where('id', $angkatan)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        DB::table('angkatan')->where('id', $row->id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.angkatan.index')
            ->with('success', 'Angkatan berhasil diperbarui.');
    }

    public function destroy(int $angkatan)
    {
        $row = DB::table('angkatan')->where('id', $angkatan)->first();
        abort_unless($row, 404);

        if (DB::table('kelas')->where('angkatan_id', $row->id)->exists()) {
            return back()->with('error',
                'Angkatan ini masih dipakai oleh kelas. Ubah statusnya menjadi nonaktif.');
        }

        try {
            DB::table('angkatan')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Angkatan ini sudah dipakai data lain sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        return redirect()->route('admin.angkatan.index')
            ->with('success', 'Angkatan berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nomor_angkatan' => ['required', 'integer', 'min:1', 'max:200',
                Rule::unique('angkatan', 'nomor_angkatan')->ignore($id)],
            'tahun_masuk'    => ['required', 'integer', 'min:1990', 'max:2100',
                Rule::unique('angkatan', 'tahun_masuk')->ignore($id)],
            'status'         => ['required', 'in:aktif,nonaktif'],
        ], [
            'nomor_angkatan.required' => 'Nomor angkatan wajib diisi.',
            'nomor_angkatan.integer'  => 'Nomor angkatan harus berupa angka bulat.',
            'nomor_angkatan.unique'   => 'Nomor angkatan ini sudah terdaftar.',
            'tahun_masuk.required'    => 'Tahun masuk wajib diisi.',
            'tahun_masuk.integer'     => 'Tahun masuk harus berupa angka.',
            'tahun_masuk.unique'      => 'Tahun masuk ini sudah terdaftar.',
        ]);
    }
}