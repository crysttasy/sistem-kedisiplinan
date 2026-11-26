<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class JenisPelanggaranController extends Controller
{
    private const TINGKAT = ['Ringan', 'Sedang', 'Berat'];

    public function index(Request $request)
    {
        $cari       = trim((string) $request->query('cari'));
        $kategoriId = (int) $request->query('kategori');
        $status     = $request->query('status');

        $data = DB::table('jenis_pelanggaran as j')
            ->join('kategori_pelanggaran as k', 'k.id', '=', 'j.kategori_pelanggaran_id')
            ->whereNull('j.deleted_at')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('j.nama_pelanggaran', 'like', "%{$cari}%")
                ->orWhere('j.kode_pelanggaran', 'like', "%{$cari}%")))
            ->when($kategoriId, fn ($q) => $q->where('j.kategori_pelanggaran_id', $kategoriId))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('j.status', $status))
            ->orderBy('k.nama_kategori')
            ->orderBy('j.kode_pelanggaran')
            ->select(['j.*', 'k.nama_kategori'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.jenis-pelanggaran.index', [
            'data'         => $data,
            'kategoriList' => DB::table('kategori_pelanggaran')->whereNull('deleted_at')->orderBy('nama_kategori')->get(['id', 'nama_kategori']),
            'cari'         => $cari,
            'kategoriId'   => $kategoriId,
            'status'       => $status,
        ]);
    }

    public function create()
    {
        return view('admin.jenis-pelanggaran.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('jenis_pelanggaran')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('admin.jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    public function edit(int $jenis)
    {
        $row = DB::table('jenis_pelanggaran')->where('id', $jenis)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        return view('admin.jenis-pelanggaran.form', $this->formData($row));
    }

    public function update(Request $request, int $jenis)
    {
        $row = DB::table('jenis_pelanggaran')->where('id', $jenis)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        DB::table('jenis_pelanggaran')->where('id', $row->id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil diperbarui.');
    }

    public function destroy(int $jenis)
    {
        $row = DB::table('jenis_pelanggaran')->where('id', $jenis)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $dipakai = DB::table('bobot_poin')->where('jenis_pelanggaran_id', $row->id)->exists();

        foreach (['laporan_pelanggaran', 'riwayat_pelanggaran'] as $tabel) {
            if (! $dipakai
                && Schema::hasTable($tabel)
                && Schema::hasColumn($tabel, 'jenis_pelanggaran_id')
                && DB::table($tabel)->where('jenis_pelanggaran_id', $row->id)->exists()) {
                $dipakai = true;
            }
        }

        if ($dipakai) {
            return back()->with('error',
                'Jenis pelanggaran ini sudah punya bobot poin atau dipakai laporan sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        DB::table('jenis_pelanggaran')->where('id', $row->id)->update([
            'deleted_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.jenis-pelanggaran.index')
            ->with('success', 'Jenis pelanggaran berhasil dihapus.');
    }

    private function formData(?object $row): array
    {
        $kategoriList = DB::table('kategori_pelanggaran')->whereNull('deleted_at')
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($row, fn ($w) => $w->orWhere('id', $row->kategori_pelanggaran_id)))
            ->orderBy('nama_kategori')
            ->get(['id', 'nama_kategori', 'kode_kategori']);

        // Rekomendasi kode berikutnya per kategori, dipakai JavaScript di form.
        $saranKode = [];
        foreach ($kategoriList as $k) {
            if ($k->kode_kategori) {
                $saranKode[$k->id] = $this->kodeBerikut($k->kode_kategori);
            }
        }

        return [
            'jenis'        => $row,
            'kategoriList' => $kategoriList,
            'tingkatList'  => self::TINGKAT,
            'saranKode'    => $saranKode,
        ];
    }

    /** Contoh: kategori "A" dengan A-01 dan A-02 sudah ada -> "A-03". Data yang sudah dihapus ikut dihitung karena kode bersifat unik. */
    private function kodeBerikut(string $kodeKategori): string
    {
        $awalan = $kodeKategori . '-';

        $kodeAda = DB::table('jenis_pelanggaran')
            ->where('kode_pelanggaran', 'like', $awalan . '%')
            ->pluck('kode_pelanggaran');

        $maks  = 0;
        $lebar = 2;

        foreach ($kodeAda as $kode) {
            if (preg_match('/^' . preg_quote($awalan, '/') . '(\d+)$/i', $kode, $m)) {
                $maks  = max($maks, (int) $m[1]);
                $lebar = max($lebar, strlen($m[1]));
            }
        }

        return $awalan . str_pad((string) ($maks + 1), $lebar, '0', STR_PAD_LEFT);
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $request->merge(['kode_pelanggaran' => strtoupper(trim((string) $request->input('kode_pelanggaran')))]);

        $data = $request->validate([
            'kategori_pelanggaran_id' => ['required', 'integer',
                Rule::exists('kategori_pelanggaran', 'id')->whereNull('deleted_at')],
            'kode_pelanggaran'        => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9._-]+$/',
                Rule::unique('jenis_pelanggaran', 'kode_pelanggaran')->ignore($id)],
            'nama_pelanggaran'        => ['required', 'string', 'max:150'],
            'deskripsi'               => ['nullable', 'string', 'max:500'],
            'tingkat_pelanggaran'     => ['required', 'in:' . implode(',', self::TINGKAT)],
            'status'                  => ['required', 'in:aktif,nonaktif'],
        ], [
            'kategori_pelanggaran_id.required' => 'Pilih kategori.',
            'kode_pelanggaran.required'        => 'Kode wajib diisi.',
            'kode_pelanggaran.regex'           => 'Kode hanya boleh huruf, angka, titik, garis bawah, dan strip.',
            'kode_pelanggaran.unique'          => 'Kode sudah dipakai.',
            'nama_pelanggaran.required'        => 'Nama pelanggaran wajib diisi.',
            'tingkat_pelanggaran.required'     => 'Pilih tingkat pelanggaran.',
            'tingkat_pelanggaran.in'           => 'Pilih tingkat yang tersedia.',
        ]);

        $data['deskripsi'] = $data['deskripsi'] ?? null;

        return $data;
    }
}