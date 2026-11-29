<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatatKonfigurasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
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

        // Website opsional: dikosongkan = tidak disimpan. Skema (https://) ditambahkan otomatis.
        $website = $this->rapikanTautan($request->input('website'), $request->input('website_skema'));
        $request->merge(['website' => $website]);

        $v = $request->validate([
            'nama_sekolah'  => ['required', 'string', 'max:150'],
            'npsn'          => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/',
                Rule::unique('identitas_sekolah', 'npsn')->ignore($row->id ?? null)],
            'alamat'        => ['required', 'string', 'max:500'],
            'nomor_telepon' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'email'         => ['required', 'email', 'max:100'],
            'website'       => ['nullable', 'url', 'max:150', function ($atribut, $nilai, $gagal) use ($row) {
                // Hanya dicek bila alamatnya berubah, supaya data lain tetap bisa disimpan walau situs sedang down.
                if ($nilai && $nilai !== ($row->website ?? null)) {
                    [$ok, , $pesan] = $this->periksaTautan($nilai);
                    if (! $ok) {
                        $gagal($pesan);
                    }
                }
            }],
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

    /** Dipanggil form lewat JavaScript untuk menandai alamat website hijau (bisa diakses) atau merah. */
    public function cekWebsite(Request $request)
    {
        $url = $this->rapikanTautan($request->query('url'), $request->query('skema'));

        if (! $url) {
            return response()->json(['ok' => false, 'kosong' => true, 'pesan' => '']);
        }

        [$ok, $final, $pesan] = $this->periksaTautan($url);

        return response()->json(['ok' => $ok, 'url' => $final, 'pesan' => $pesan]);
    }

    /** Kosong -> null. Tanpa skema -> ditambah https:// (atau skema pilihan form). Spasi dibuang. */
    private function rapikanTautan(?string $nilai, ?string $skema = null): ?string
    {
        $nilai = trim((string) $nilai);

        if ($nilai === '') {
            return null;
        }

        if (! preg_match('#^https?://#i', $nilai)) {
            $skema = $skema === 'http://' ? 'http://' : 'https://';
            $nilai = $skema . ltrim($nilai, '/');
        }

        return $nilai;
    }

    /**
     * Cek apakah alamat benar-benar ada di internet publik.
     * Alamat yang mengarah ke jaringan lokal/pribadi ditolak (mencegah penyalahgunaan server).
     *
     * @return array{0: bool, 1: ?string, 2: string} [ok, url akhir, pesan]
     */
    private function periksaTautan(string $url): array
    {
        $bagian = parse_url($url);
        $host   = $bagian['host'] ?? '';

        if ($host === '' || ! str_contains($host, '.') || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return [false, null, 'Format alamat belum benar. Contoh: smpn67bandung.sch.id'];
        }

        $ip = gethostbynamel($host);
        if (! $ip) {
            return [false, null, 'Alamat ini tidak ditemukan di internet. Periksa penulisannya.'];
        }

        foreach ($ip as $alamat) {
            if (! filter_var($alamat, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return [false, null, 'Alamat ini mengarah ke jaringan pribadi, bukan website publik.'];
            }
        }

        $kandidat = [$url];
        if (str_starts_with($url, 'https://')) {
            $kandidat[] = 'http://' . substr($url, 8);   // beberapa situs sekolah belum memakai HTTPS
        }

        foreach ($kandidat as $coba) {
            try {
                $opsi = ['allow_redirects' => ['max' => 3, 'protocols' => ['http', 'https']]];
                $res  = Http::timeout(6)->withOptions($opsi)
                    ->withHeaders(['User-Agent' => 'SI-Kedisiplinan-CekTautan/1.0'])->head($coba);

                if ($res->status() === 405 || $res->status() === 501) {
                    $res = Http::timeout(6)->withOptions($opsi)
                        ->withHeaders(['User-Agent' => 'SI-Kedisiplinan-CekTautan/1.0'])->get($coba);
                }

                // 401/403/429 berarti situsnya ada (hanya menolak pengecekan otomatis).
                if ($res->status() < 400 || in_array($res->status(), [401, 403, 429], true)) {
                    return [true, $coba, 'Alamat dapat diakses.'];
                }
            } catch (\Throwable $e) {
                // coba kandidat berikutnya
            }
        }

        return [false, null, 'Alamat ini tidak bisa dibuka dari internet. Pastikan website sudah aktif.'];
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
        return \App\Support\LogoSekolah::url($path);
    }
}