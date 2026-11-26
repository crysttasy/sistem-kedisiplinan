<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $tahun = DB::table('tahun_ajaran')
            ->when($cari, fn ($q) => $q->where('nama_tahun_ajaran', 'like', "%{$cari}%"))
            ->orderByDesc('tanggal_mulai')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tahun-ajaran.index', compact('tahun', 'cari'));
    }

    public function create()
    {
        return view('admin.tahun-ajaran.form', ['tahun' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            if ($data['is_aktif']) {
                DB::table('tahun_ajaran')->update(['is_aktif' => false, 'updated_at' => now()]);
            }
            DB::table('tahun_ajaran')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        });

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function edit(int $tahunAjaran)
    {
        $row = DB::table('tahun_ajaran')->where('id', $tahunAjaran)->first();
        abort_unless($row, 404);

        return view('admin.tahun-ajaran.form', ['tahun' => $row]);
    }

    public function update(Request $request, int $tahunAjaran)
    {
        $row = DB::table('tahun_ajaran')->where('id', $tahunAjaran)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        DB::transaction(function () use ($row, $data) {
            if ($data['is_aktif']) {
                DB::table('tahun_ajaran')->where('id', '!=', $row->id)
                    ->update(['is_aktif' => false, 'updated_at' => now()]);
            }
            DB::table('tahun_ajaran')->where('id', $row->id)->update($data + ['updated_at' => now()]);
        });

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(int $tahunAjaran)
    {
        $row = DB::table('tahun_ajaran')->where('id', $tahunAjaran)->first();
        abort_unless($row, 404);

        if ($row->is_aktif) {
            return back()->with('error', 'Tahun ajaran yang sedang aktif tidak bisa dihapus. Aktifkan tahun ajaran lain dulu.');
        }

        $dipakai = DB::table('penugasan_wali_kelas')->where('tahun_ajaran_id', $row->id)->exists()
            || DB::table('riwayat_kelas_siswa')->where('tahun_ajaran_id', $row->id)->exists()
            || DB::table('periode_osis')->where('tahun_ajaran_id', $row->id)->exists()
            || DB::table('jadwal_piket_guru')->where('tahun_ajaran_id', $row->id)->exists();

        if ($dipakai) {
            return back()->with('error',
                'Tahun ajaran ini sudah dipakai oleh data lain (wali kelas, riwayat kelas, periode OSIS, atau jadwal piket) sehingga tidak bisa dihapus.');
        }

        DB::table('tahun_ajaran')->where('id', $row->id)->delete();

        return redirect()->route('admin.tahun-ajaran.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'nama_tahun_ajaran' => ['required', 'string', 'max:20',
                Rule::unique('tahun_ajaran', 'nama_tahun_ajaran')->ignore($id)],
            'tanggal_mulai'     => ['required', 'date'],
            'tanggal_selesai'   => ['required', 'date', 'after:tanggal_mulai'],
            'is_aktif'          => ['nullable', 'boolean'],
            'keterangan'        => ['nullable', 'string', 'max:500'],
        ], [
            'nama_tahun_ajaran.required' => 'Nama tahun ajaran wajib diisi.',
            'nama_tahun_ajaran.unique'   => 'Tahun ajaran ini sudah terdaftar.',
            'tanggal_mulai.required'     => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required'   => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after'      => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');

        return $data;
    }
}