<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KategoriPelanggaranController extends Controller
{
    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $status = $request->query('status');

        $data = DB::table('kategori_pelanggaran as k')
            ->whereNull('k.deleted_at')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('k.nama_kategori', 'like', "%{$cari}%")
                ->orWhere('k.kode_kategori', 'like', "%{$cari}%")))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('k.status', $status))
            ->orderBy('k.nama_kategori')
            ->select(['k.*', DB::raw('(select count(*) from jenis_pelanggaran j where j.kategori_pelanggaran_id = k.id and j.deleted_at is null) as jumlah_jenis')])
            ->paginate(15)
            ->withQueryString();

        return view('admin.kategori-pelanggaran.index', compact('data', 'cari', 'status'));
    }

    public function create()
    {
        return view('admin.kategori-pelanggaran.form', [
            'kategori'  => null,
            'saranKode' => $this->saranKode(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('kategori_pelanggaran')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('admin.kategori-pelanggaran.index')
            ->with('success', 'Kategori pelanggaran berhasil ditambahkan.');
    }

    public function edit(int $kategori)
    {
        $row = DB::table('kategori_pelanggaran')->where('id', $kategori)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        return view('admin.kategori-pelanggaran.form', [
            'kategori'  => $row,
            'saranKode' => $row->kode_kategori ?: $this->saranKode(),
        ]);
    }

    public function update(Request $request, int $kategori)
    {
        $row = DB::table('kategori_pelanggaran')->where('id', $kategori)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        $rename = [];
        if ($row->kode_kategori !== $data['kode_kategori']) {
            $jenis = DB::table('jenis_pelanggaran')
                ->where('kategori_pelanggaran_id', $row->id)
                ->get(['id', 'kode_pelanggaran']);

            foreach ($jenis as $j) {
                $baru = $data['kode_kategori'] . '-' . $this->akhiran($j->kode_pelanggaran);
                if (isset($rename[$baru])) {
                    return back()->withInput()->withErrors(['kode_kategori' =>
                        'Kode tidak bisa diganti: ada dua jenis pelanggaran dengan nomor urut yang sama (' . $this->akhiran($j->kode_pelanggaran) . ').']);
                }
                $rename[$baru] = $j->id;
            }

            $bentrok = $rename
                ? DB::table('jenis_pelanggaran')
                    ->whereIn('kode_pelanggaran', array_keys($rename))
                    ->whereNotIn('id', array_values($rename))
                    ->value('kode_pelanggaran')
                : null;

            if ($bentrok) {
                return back()->withInput()->withErrors(['kode_kategori' =>
                    'Kode tidak bisa diganti: kode jenis ' . $bentrok . ' sudah dipakai di kategori lain.']);
            }
        }

        DB::transaction(function () use ($row, $data, $rename) {
            DB::table('kategori_pelanggaran')->where('id', $row->id)->update($data + ['updated_at' => now()]);

            foreach ($rename as $kodeBaru => $jenisId) {
                DB::table('jenis_pelanggaran')->where('id', $jenisId)
                    ->update(['kode_pelanggaran' => $kodeBaru, 'updated_at' => now()]);
            }
        });

        return redirect()->route('admin.kategori-pelanggaran.index')
            ->with('success', 'Kategori pelanggaran berhasil diperbarui.'
                . ($rename ? ' Kode ' . count($rename) . ' jenis pelanggaran ikut disesuaikan.' : ''));
    }

    public function destroy(int $kategori)
    {
        $row = DB::table('kategori_pelanggaran')->where('id', $kategori)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $dipakai = DB::table('jenis_pelanggaran')
            ->where('kategori_pelanggaran_id', $row->id)
            ->whereNull('deleted_at')
            ->exists();

        if ($dipakai) {
            return back()->with('error',
                'Kategori ini masih punya jenis pelanggaran. Hapus atau pindahkan jenisnya dulu, atau ubah status kategori menjadi nonaktif.');
        }

        // Kode dilepas supaya bisa dipakai kategori baru.
        DB::table('kategori_pelanggaran')->where('id', $row->id)->update([
            'kode_kategori' => null,
            'deleted_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('admin.kategori-pelanggaran.index')
            ->with('success', 'Kategori pelanggaran berhasil dihapus.');
    }

    /** Rekomendasi: huruf A-Z pertama yang belum dipakai. */
    private function saranKode(): string
    {
        $dipakai = DB::table('kategori_pelanggaran')->whereNotNull('kode_kategori')
            ->pluck('kode_kategori')->map(fn ($k) => strtoupper($k))->all();

        foreach (range('A', 'Z') as $h) {
            if (! in_array($h, $dipakai, true)) {
                return $h;
            }
        }

        return 'K' . (count($dipakai) + 1);
    }

    /** Bagian setelah tanda strip terakhir: "PLG-001" -> "001". */
    private function akhiran(string $kode): string
    {
        $p = strrpos($kode, '-');

        return $p === false ? $kode : substr($kode, $p + 1);
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $request->merge(['kode_kategori' => strtoupper(trim((string) $request->input('kode_kategori')))]);

        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100',
                Rule::unique('kategori_pelanggaran', 'nama_kategori')->ignore($id)],
            'kode_kategori' => ['required', 'string', 'max:10', 'regex:/^[A-Z0-9]+$/',
                Rule::unique('kategori_pelanggaran', 'kode_kategori')->ignore($id)],
            'deskripsi'     => ['nullable', 'string', 'max:500'],
            'status'        => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah terdaftar.',
            'kode_kategori.required' => 'Kode kategori wajib diisi.',
            'kode_kategori.regex'    => 'Kode hanya boleh huruf dan angka, tanpa spasi.',
            'kode_kategori.unique'   => 'Kode kategori sudah dipakai.',
        ]);

        $data['deskripsi'] = $data['deskripsi'] ?? null;

        return $data;
    }
}