<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JenisSuratController extends Controller
{
    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $status = $request->query('status');

        $data = DB::table('jenis_surat as j')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('j.nama_jenis_surat', 'like', "%{$cari}%")
                ->orWhere('j.kode_surat', 'like', "%{$cari}%")))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('j.status', $status))
            ->orderBy('j.nama_jenis_surat')
            ->select([
                'j.*',
                DB::raw('(select count(*) from template_surat t where t.jenis_surat_id = j.id) as jumlah_template'),
            ])
            ->paginate(15)
            ->withQueryString();

        return view('admin.jenis-surat.index', compact('data', 'cari', 'status'));
    }

    public function create()
    {
        return view('admin.jenis-surat.form', ['jenis' => null, 'jumlahTemplate' => 0]);
    }

    public function store(Request $request)
    {
        $request->merge(['kode_surat' => strtoupper(trim((string) $request->input('kode_surat')))]);

        $v = $request->validate([
            'kode_surat'       => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_]+$/',
                Rule::unique('jenis_surat', 'kode_surat')],
            'nama_jenis_surat' => ['required', 'string', 'max:150'],
            'deskripsi'        => ['nullable', 'string', 'max:500'],
            'status'           => ['required', 'in:aktif,nonaktif'],
        ], $this->pesan());

        DB::table('jenis_surat')->insert([
            'kode_surat'       => $v['kode_surat'],
            'nama_jenis_surat' => trim($v['nama_jenis_surat']),
            'deskripsi'        => $v['deskripsi'] ?? null,
            'status'           => $v['status'],
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect()->route('admin.jenis-surat.index')
            ->with('success', 'Jenis surat berhasil ditambahkan.');
    }

    public function edit(int $jenis)
    {
        $row = DB::table('jenis_surat')->where('id', $jenis)->first();
        abort_unless($row, 404);

        return view('admin.jenis-surat.form', [
            'jenis'          => $row,
            'jumlahTemplate' => DB::table('template_surat')->where('jenis_surat_id', $row->id)->count(),
        ]);
    }

    public function update(Request $request, int $jenis)
    {
        $row = DB::table('jenis_surat')->where('id', $jenis)->first();
        abort_unless($row, 404);

        // Kode tidak bisa diubah setelah dibuat; isian dari form diabaikan.
        $v = $request->validate([
            'nama_jenis_surat' => ['required', 'string', 'max:150'],
            'deskripsi'        => ['nullable', 'string', 'max:500'],
            'status'           => ['required', 'in:aktif,nonaktif'],
        ], $this->pesan());

        DB::table('jenis_surat')->where('id', $row->id)->update([
            'nama_jenis_surat' => trim($v['nama_jenis_surat']),
            'deskripsi'        => $v['deskripsi'] ?? null,
            'status'           => $v['status'],
            'updated_at'       => now(),
        ]);

        return redirect()->route('admin.jenis-surat.index')
            ->with('success', 'Jenis surat berhasil diperbarui.');
    }

    public function destroy(int $jenis)
    {
        $row = DB::table('jenis_surat')->where('id', $jenis)->first();
        abort_unless($row, 404);

        $pesan = 'Jenis surat ini masih punya template sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.';

        if (DB::table('template_surat')->where('jenis_surat_id', $row->id)->exists()) {
            return back()->with('error', $pesan);
        }

        try {
            DB::table('jenis_surat')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error', $pesan);
        }

        return redirect()->route('admin.jenis-surat.index')
            ->with('success', 'Jenis surat berhasil dihapus.');
    }

    private function pesan(): array
    {
        return [
            'kode_surat.required'       => 'Kode surat wajib diisi.',
            'kode_surat.regex'          => 'Kode hanya boleh huruf, angka, dan garis bawah, tanpa spasi.',
            'kode_surat.unique'         => 'Kode surat sudah dipakai.',
            'nama_jenis_surat.required' => 'Nama jenis surat wajib diisi.',
        ];
    }
}