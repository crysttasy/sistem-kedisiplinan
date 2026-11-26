<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class KonsekuensiController extends Controller
{
    private const TINGKAT = ['Ringan', 'Sedang', 'Berat'];

    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $status = $request->query('status');

        $data = DB::table('konsekuensi')
            ->whereNull('deleted_at')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('nama_konsekuensi', 'like', "%{$cari}%")
                ->orWhere('kode_konsekuensi', 'like', "%{$cari}%")))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('kode_konsekuensi')
            ->paginate(15)
            ->withQueryString();

        return view('admin.konsekuensi.index', compact('data', 'cari', 'status'));
    }

    public function create()
    {
        return view('admin.konsekuensi.form', [
            'konsekuensi' => null,
            'tingkatList' => self::TINGKAT,
            'kodeBaru'    => $this->kodeBerikut(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // Kode dihitung ulang di server. Kalau dua admin menyimpan bersamaan, dicoba lagi.
        for ($i = 0; $i < 3; $i++) {
            try {
                DB::table('konsekuensi')->insert($data + [
                    'kode_konsekuensi' => $this->kodeBerikut(),
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                break;
            } catch (QueryException $e) {
                if ($e->getCode() !== '23000' || $i === 2) {
                    throw $e;
                }
            }
        }

        return redirect()->route('admin.konsekuensi.index')
            ->with('success', 'Konsekuensi berhasil ditambahkan.');
    }

    public function edit(int $konsekuensi)
    {
        $row = DB::table('konsekuensi')->where('id', $konsekuensi)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        return view('admin.konsekuensi.form', [
            'konsekuensi' => $row,
            'tingkatList' => self::TINGKAT,
            'kodeBaru'    => $row->kode_konsekuensi,
        ]);
    }

    public function update(Request $request, int $konsekuensi)
    {
        $row = DB::table('konsekuensi')->where('id', $konsekuensi)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $data = $this->validasi($request);

        // Kode tidak ikut diubah.
        DB::table('konsekuensi')->where('id', $row->id)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.konsekuensi.index')
            ->with('success', 'Konsekuensi berhasil diperbarui.');
    }

    public function destroy(int $konsekuensi)
    {
        $row = DB::table('konsekuensi')->where('id', $konsekuensi)->whereNull('deleted_at')->first();
        abort_unless($row, 404);

        $dipakai = DB::table('aturan_konsekuensi_detail')->where('konsekuensi_id', $row->id)->exists();

        if (! $dipakai
            && Schema::hasTable('detail_tindak_lanjut')
            && Schema::hasColumn('detail_tindak_lanjut', 'konsekuensi_id')
            && DB::table('detail_tindak_lanjut')->where('konsekuensi_id', $row->id)->exists()) {
            $dipakai = true;
        }

        if ($dipakai) {
            return back()->with('error',
                'Konsekuensi ini sudah dipakai di aturan konsekuensi atau tindak lanjut sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        DB::table('konsekuensi')->where('id', $row->id)->update([
            'deleted_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.konsekuensi.index')
            ->with('success', 'Konsekuensi berhasil dihapus.');
    }

    /**
     * Awalan yang paling banyak dipakai dipertahankan, nomor terbesar + 1.
     * Data yang sudah dihapus ikut dihitung karena kode bersifat unik.
     * Tabel kosong menghasilkan K-01.
     */
    private function kodeBerikut(): string
    {
        $jumlah = $maks = $lebar = [];

        foreach (DB::table('konsekuensi')->pluck('kode_konsekuensi') as $kode) {
            if (preg_match('/^(.*?)(\d+)$/', $kode, $m)) {
                $p          = $m[1];
                $jumlah[$p] = ($jumlah[$p] ?? 0) + 1;
                $maks[$p]   = max($maks[$p] ?? 0, (int) $m[2]);
                $lebar[$p]  = max($lebar[$p] ?? 2, strlen($m[2]));
            }
        }

        if (! $jumlah) {
            return 'K-01';
        }

        arsort($jumlah);
        $p = array_key_first($jumlah);

        return $p . str_pad((string) ($maks[$p] + 1), $lebar[$p], '0', STR_PAD_LEFT);
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama_konsekuensi' => ['required', 'string', 'max:150'],
            'deskripsi'        => ['nullable', 'string', 'max:500'],
            'tingkat'          => ['nullable', 'in:' . implode(',', self::TINGKAT)],
            'status'           => ['required', 'in:aktif,nonaktif'],
        ], [
            'nama_konsekuensi.required' => 'Nama konsekuensi wajib diisi.',
            'tingkat.in'                => 'Pilih tingkat yang tersedia.',
        ]);

        $data['deskripsi'] = $data['deskripsi'] ?? null;
        $data['tingkat']   = $data['tingkat'] ?? null;

        return $data;
    }
}