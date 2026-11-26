<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $status = $request->query('status');

        $siswa = DB::table('siswa as s')
            ->leftJoin('users as u', 'u.id', '=', 's.user_id')
            ->whereNull('s.deleted_at')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('s.nama_siswa', 'like', "%{$cari}%")
                ->orWhere('s.nis', 'like', "%{$cari}%")
                ->orWhere('s.nisn', 'like', "%{$cari}%")))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('s.status', $status))
            ->orderBy('s.nama_siswa')
            ->select(['s.*', 'u.username'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.siswa.index', compact('siswa', 'cari', 'status'));
    }

    public function create()
    {
        return view('admin.siswa.form', ['siswa' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('siswa')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(int $siswa)
    {
        $row = DB::table('siswa')->where('id', $siswa)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        return view('admin.siswa.form', ['siswa' => $row]);
    }

    public function update(Request $request, int $siswa)
    {
        $row = DB::table('siswa')->where('id', $siswa)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        // user_id sengaja tidak disentuh: tautan akun diatur dari Akun dan Role.
        DB::table('siswa')->where('id', $row->id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(int $siswa)
    {
        $row = DB::table('siswa')->where('id', $siswa)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $osisAktif = DB::table('anggota_osis')
            ->where('siswa_id', $row->id)
            ->where('status', 'aktif')
            ->exists();

        if ($osisAktif) {
            return back()->with('error',
                'Siswa ini masih tercatat sebagai anggota OSIS aktif. Nonaktifkan keanggotaannya dulu, atau ubah status siswa menjadi nonaktif.');
        }

        // Soft delete. Tautan akun dilepas, akun login tidak ikut dihapus.
        DB::table('siswa')->where('id', $row->id)->update([
            'deleted_at' => now(),
            'user_id'    => null,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $siswaId = null): array
    {
        return $request->validate([
            'nis'           => ['required', 'string', 'max:30', Rule::unique('siswa', 'nis')->ignore($siswaId)],
            'nisn'          => ['nullable', 'string', 'max:20', Rule::unique('siswa', 'nisn')->ignore($siswaId)],
            'nama_siswa'    => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tempat_lahir'  => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'alamat'        => ['required', 'string', 'max:500'],
            'status'        => ['required', 'in:aktif,nonaktif'],
        ], [
            'nis.required'           => 'NIS wajib diisi.',
            'nis.unique'             => 'NIS sudah terdaftar.',
            'nisn.unique'            => 'NISN sudah terdaftar.',
            'nama_siswa.required'    => 'Nama siswa wajib diisi.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin.',
            'jenis_kelamin.in'       => 'Pilih jenis kelamin yang tersedia.',
            'tempat_lahir.required'  => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date'     => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before'   => 'Tanggal lahir harus sebelum hari ini.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'alamat.required'        => 'Alamat wajib diisi.',
        ]);
    }
}