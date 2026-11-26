<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    private const TINGKAT = ['VII', 'VIII', 'IX'];

    public function index(Request $request)
    {
        $cari    = trim((string) $request->query('cari'));
        $status  = $request->query('status');
        $tingkat = $request->query('tingkat');

        $kelas = DB::table('kelas as k')
            ->leftJoin('angkatan as a', 'a.id', '=', 'k.angkatan_id')
            ->whereNull('k.deleted_at')
            ->when($cari, fn ($q) => $q->where('k.nama_kelas', 'like', "%{$cari}%"))
            ->when(in_array($tingkat, self::TINGKAT, true), fn ($q) => $q->where('k.tingkat', $tingkat))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('k.status', $status))
            ->orderBy('k.tingkat')
            ->orderBy('k.nama_kelas')
            ->select(['k.*', 'a.nomor_angkatan', 'a.tahun_masuk'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.kelas.index', [
            'kelas'       => $kelas,
            'cari'        => $cari,
            'status'      => $status,
            'tingkat'     => $tingkat,
            'tingkatList' => self::TINGKAT,
        ]);
    }

    public function create()
    {
        return view('admin.kelas.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('kelas')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function edit(int $kelas)
    {
        $row = DB::table('kelas')->where('id', $kelas)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        return view('admin.kelas.form', $this->formData($row));
    }

    public function update(Request $request, int $kelas)
    {
        $row = DB::table('kelas')->where('id', $kelas)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        DB::table('kelas')->where('id', $row->id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(int $kelas)
    {
        $row = DB::table('kelas')->where('id', $kelas)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $waliAktif = DB::table('penugasan_wali_kelas')
            ->where('kelas_id', $row->id)
            ->where('status', 'aktif')
            ->exists();

        if ($waliAktif) {
            return back()->with('error',
                'Kelas ini masih punya penugasan wali kelas aktif. Selesaikan penugasannya dulu, atau ubah status kelas menjadi nonaktif.');
        }

        if (Schema::hasTable('riwayat_kelas_siswa')
            && DB::table('riwayat_kelas_siswa')->where('kelas_id', $row->id)->exists()) {
            return back()->with('error',
                'Kelas ini sudah punya riwayat siswa sehingga tidak bisa dihapus. Ubah status kelas menjadi nonaktif.');
        }

        DB::table('kelas')->where('id', $row->id)->update([
            'deleted_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }

    private function formData(?object $row): array
    {
        $angkatanList = DB::table('angkatan')
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($row && $row->angkatan_id, fn ($w) => $w->orWhere('id', $row->angkatan_id)))
            ->orderByDesc('nomor_angkatan')
            ->get(['id', 'nomor_angkatan', 'tahun_masuk']);

        return [
            'kelas'        => $row,
            'tingkatList'  => self::TINGKAT,
            'angkatanList' => $angkatanList,
        ];
    }

    private function validasi(Request $request, ?int $kelasId = null): array
    {
        $data = $request->validate([
            'nama_kelas'  => ['required', 'string', 'max:50', Rule::unique('kelas', 'nama_kelas')->ignore($kelasId)],
            'tingkat'     => ['required', Rule::in(self::TINGKAT)],
            'angkatan_id' => ['required', 'integer', 'exists:angkatan,id'],
            'keterangan'  => ['nullable', 'string', 'max:500'],
            'status'      => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_kelas.required'  => 'Nama kelas wajib diisi.',
            'nama_kelas.unique'    => 'Nama kelas sudah terdaftar.',
            'tingkat.required'     => 'Pilih tingkat.',
            'tingkat.in'           => 'Pilih tingkat yang tersedia (VII, VIII, atau IX).',
            'angkatan_id.required' => 'Pilih angkatan.',
            'angkatan_id.exists'   => 'Angkatan tidak valid.',
        ]);

        $data['keterangan'] = $data['keterangan'] ?? null;

        return $data;
    }
}