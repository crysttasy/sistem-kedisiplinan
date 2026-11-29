<?php

namespace App\Http\Controllers\Admin;

use App\Support\DataBerantai;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RefOsisController extends Controller
{
    private const CFG = [
        'jabatan' => [
            'tabel' => 'jabatan_osis',
            'kolom' => 'nama_jabatan',
            'fk'    => 'jabatan_osis_id',
            'label' => 'Jabatan OSIS',
            'item'  => 'jabatan',
        ],
        'seksi' => [
            'tabel' => 'seksi_bidang_osis',
            'kolom' => 'nama_bidang',
            'fk'    => 'seksi_bidang_osis_id',
            'label' => 'Seksi/Bidang OSIS',
            'item'  => 'seksi/bidang',
        ],
    ];

    public function index(Request $request, string $jenis)
    {
        $cfg    = $this->cfg($jenis);
        $cari   = trim((string) $request->query('cari'));
        $status = $request->query('status');

        $data = DB::table($cfg['tabel'])
            ->when($cari, fn ($q) => $q->where($cfg['kolom'], 'like', "%{$cari}%"))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('urutan')
            ->orderBy($cfg['kolom'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.osis-ref.index', compact('data', 'cfg', 'jenis', 'cari', 'status'));
    }

    public function create(string $jenis)
    {
        $cfg   = $this->cfg($jenis);
        $saran = (int) DB::table($cfg['tabel'])->max('urutan') + 1;

        return view('admin.osis-ref.form', [
            'cfg'   => $cfg,
            'jenis' => $jenis,
            'row'   => null,
            'saran' => max(1, $saran),
        ]);
    }

    public function store(Request $request, string $jenis)
    {
        $cfg  = $this->cfg($jenis);
        $data = $this->validasi($request, $cfg);

        DB::table($cfg['tabel'])->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('admin.osis-ref.index', ['jenis' => $jenis])
            ->with('success', $cfg['label'] . ' berhasil ditambahkan.');
    }

    public function edit(string $jenis, int $id)
    {
        $cfg = $this->cfg($jenis);
        $row = DB::table($cfg['tabel'])->where('id', $id)->first();
        abort_unless($row, 404);

        $saran = max(1, (int) $row->urutan);

        return view('admin.osis-ref.form', compact('cfg', 'jenis', 'row', 'saran'));
    }

    public function update(Request $request, string $jenis, int $id)
    {
        $cfg = $this->cfg($jenis);
        $row = DB::table($cfg['tabel'])->where('id', $id)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $cfg, $row->id);

        DB::table($cfg['tabel'])->where('id', $row->id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.osis-ref.index', ['jenis' => $jenis])
            ->with('success', $cfg['label'] . ' berhasil diperbarui.');
    }

    public function destroy(string $jenis, int $id)
    {
        $cfg = $this->cfg($jenis);
        $row = DB::table($cfg['tabel'])->where('id', $id)->first();
        abort_unless($row, 404);

        $pesan = DataBerantai::hapus($cfg['tabel'], $row->id);

        if ($pesan) {
            return back()->with('error', $pesan);
        }

        return redirect()->route('admin.osis-ref.index', ['jenis' => $jenis])
            ->with('success', $cfg['label'] . ' berhasil dihapus.');
    }

    private function cfg(string $jenis): array
    {
        abort_unless(isset(self::CFG[$jenis]), 404);

        return self::CFG[$jenis];
    }

    private function validasi(Request $request, array $cfg, ?int $id = null): array
    {
        $kolom = $cfg['kolom'];

        $data = $request->validate([
            $kolom      => ['required', 'string', 'max:100', Rule::unique($cfg['tabel'], $kolom)->ignore($id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'urutan'    => ['required', 'integer', 'min:1', 'max:9999',
                Rule::unique($cfg['tabel'], 'urutan')->ignore($id)],
            'status'    => ['required', 'in:aktif,nonaktif'],
        ], [
            "{$kolom}.required" => 'Nama wajib diisi.',
            "{$kolom}.unique"   => 'Nama ini sudah terdaftar.',
            'urutan.required'   => 'Urutan wajib diisi.',
            'urutan.integer'    => 'Urutan harus berupa angka.',
            'urutan.min'        => 'Urutan minimal 1.',
            'urutan.unique'     => 'Urutan ini sudah dipakai data lain. Pakai nomor lain.',
        ]);

        $data['deskripsi'] = $data['deskripsi'] ?? null;
        $data['urutan']    = (int) $data['urutan'];

        return $data;
    }
}