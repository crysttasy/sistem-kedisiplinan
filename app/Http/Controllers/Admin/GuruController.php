<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $status = $request->query('status');

        $guru = DB::table('guru as g')
            ->leftJoin('users as u', 'u.id', '=', 'g.user_id')
            ->whereNull('g.deleted_at')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('g.nama_guru', 'like', "%{$cari}%")
                ->orWhere('g.nip', 'like', "%{$cari}%")
                ->orWhere('g.email', 'like', "%{$cari}%")))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('g.status', $status))
            ->orderBy('g.nama_guru')
            ->select(['g.*', 'u.username'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.guru.index', compact('guru', 'cari', 'status'));
    }

    public function create()
    {
        return view('admin.guru.form', ['guru' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('guru')->insert($data + $this->waktu(true));

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit(int $guru)
    {
        $row = DB::table('guru')->where('id', $guru)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        return view('admin.guru.form', ['guru' => $row]);
    }

    public function update(Request $request, int $guru)
    {
        $row = DB::table('guru')->where('id', $guru)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        // user_id sengaja tidak disentuh: tautan akun diatur dari Akun dan Role.
        DB::table('guru')->where('id', $row->id)->update($data + $this->waktu(false));

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(int $guru)
    {
        $row = DB::table('guru')->where('id', $guru)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $waliAktif = DB::table('penugasan_wali_kelas')
            ->where('guru_id', $row->id)
            ->where('status', 'aktif')
            ->exists();

        $piketAktif = DB::table('detail_piket_guru as d')
            ->join('jadwal_piket_guru as j', 'j.id', '=', 'd.jadwal_piket_guru_id')
            ->where('d.guru_id', $row->id)
            ->where('j.status', 'aktif')
            ->exists();

        if ($waliAktif || $piketAktif) {
            return back()->with('error',
                'Guru ini masih menjadi wali kelas aktif atau terdaftar di jadwal piket aktif. Selesaikan penugasannya dulu, atau ubah status guru menjadi nonaktif.');
        }

        // Soft delete. Tautan akun dilepas, akun login tidak ikut dihapus.
        DB::table('guru')->where('id', $row->id)->update([
            'deleted_at' => now(),
            'user_id'    => null,
        ] + (Schema::hasColumn('guru', 'updated_at') ? ['updated_at' => now()] : []));

        return redirect()->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    private function waktu(bool $baru): array
    {
        $hasil = [];

        if (Schema::hasColumn('guru', 'updated_at')) {
            $hasil['updated_at'] = now();
        }
        if ($baru && Schema::hasColumn('guru', 'created_at')) {
            $hasil['created_at'] = now();
        }

        return $hasil;
    }

    private function validasi(Request $request, ?int $guruId = null): array
    {
        return $request->validate([
            'nama_guru'      => ['required', 'string', 'max:150'],
            'gelar_depan'    => ['required', 'string', 'max:50'],
            'gelar_belakang' => ['nullable', 'string', 'max:100'],
            'nip'            => ['nullable', 'string', 'max:30', Rule::unique('guru', 'nip')->ignore($guruId)],
            'jenis_kelamin'  => ['nullable', 'in:Laki-laki,Perempuan'],
            'nomor_telepon'  => ['nullable', 'string', 'max:20'],
            'email'          => ['required', 'email', 'max:100', Rule::unique('guru', 'email')->ignore($guruId)],
            'alamat'         => ['nullable', 'string', 'max:500'],
            'status'         => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_guru.required'   => 'Nama guru wajib diisi.',
            'gelar_depan.required' => 'Gelar sarjana wajib diisi.',
            'nip.unique'           => 'NIP sudah terdaftar.',
            'email.required'       => 'Email wajib diisi.',
            'email.email'          => 'Format email tidak valid.',
            'email.unique'         => 'Email sudah terdaftar.',
            'jenis_kelamin.in'     => 'Pilih jenis kelamin yang tersedia.',
        ]);
    }
}