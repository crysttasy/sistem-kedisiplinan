<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatatKonfigurasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class IdentitasSekolahController extends Controller
{
    private const FOLDER_LOGO = 'logo-sekolah';

    public function edit()
    {
        $row = DB::table('identitas_sekolah')->orderBy('id')->first();

        return view('admin.identitas-sekolah.form', [
            'sekolah' => $row,
            'logoUrl' => $this->urlLogo($row->logo ?? null),
        ]);
    }

    public function update(Request $request)
    {
        $row     = DB::table('identitas_sekolah')->orderBy('id')->first();
        $adaLogo = $row && $row->logo && $this->urlLogo($row->logo);

        $v = $request->validate([
            'nama_sekolah'  => ['required', 'string', 'max:150'],
            'npsn'          => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/',
                Rule::unique('identitas_sekolah', 'npsn')->ignore($row->id ?? null)],
            'alamat'        => ['required', 'string', 'max:500'],
            'nomor_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'email'         => ['required', 'email', 'max:100'],
            'website'       => ['nullable', 'url', 'max:150'],
            'logo'          => [$adaLogo ? 'nullable' : 'required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'nama_sekolah.required'  => 'Nama sekolah wajib diisi.',
            'npsn.required'          => 'NPSN wajib diisi.',
            'npsn.regex'             => 'NPSN hanya boleh berisi angka.',
            'npsn.unique'            => 'NPSN sudah dipakai.',
            'alamat.required'        => 'Alamat wajib diisi.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'nomor_telepon.regex'    => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + - ( ).',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'website.url'            => 'Alamat website harus lengkap, misalnya https://smpn67bandung.sch.id.',
            'logo.required'          => 'Logo wajib diunggah.',
            'logo.image'             => 'File logo harus berupa gambar.',
            'logo.mimes'             => 'Logo harus berformat PNG, JPG, atau WEBP.',
            'logo.max'               => 'Ukuran logo maksimal 2 MB.',
        ]);

        $logoLama = $row->logo ?? null;
        $logo     = $logoLama;

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo')->store(self::FOLDER_LOGO, 'public');
        }

        $data = [
            'nama_sekolah'  => $v['nama_sekolah'],
            'npsn'          => $v['npsn'],
            'alamat'        => $v['alamat'],
            'nomor_telepon' => $v['nomor_telepon'],
            'email'         => $v['email'],
            'website'       => $v['website'] ?? null,
            'logo'          => $logo,
        ];

        $sebelum = $row ? array_intersect_key((array) $row, $data) : null;

        DB::transaction(function () use ($row, $data, $sebelum) {
            if ($row) {
                DB::table('identitas_sekolah')->where('id', $row->id)->update($data + ['updated_at' => now()]);
            } else {
                DB::table('identitas_sekolah')->insert($data + [
                    'status'     => 'aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            CatatKonfigurasi::catat('identitas_sekolah', $row ? 'ubah' : 'tambah', $sebelum, $data);
        });

        // File lama dihapus setelah data tersimpan.
        if ($logo !== $logoLama) {
            $this->hapusFile($logoLama);
        }

        return redirect()->route('admin.identitas-sekolah.edit')
            ->with('success', 'Identitas sekolah berhasil disimpan.');
    }

    /** Hanya file hasil unggahan form ini yang boleh dihapus. */
    private function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, self::FOLDER_LOGO . '/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function urlLogo(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return file_exists(public_path($path)) ? asset($path) : null;
    }
}