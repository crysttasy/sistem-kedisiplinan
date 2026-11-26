<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AturanKonsekuensiController extends Controller
{
    public function index(Request $request)
    {
        $periodeId = (int) $request->query('periode');
        $status    = $request->query('status');

        $data = DB::table('aturan_konsekuensi as a')
            ->join('periode_poin as p', 'p.id', '=', 'a.periode_poin_id')
            ->join('tahun_ajaran as t', 't.id', '=', 'p.tahun_ajaran_id')
            ->when($periodeId, fn ($q) => $q->where('a.periode_poin_id', $periodeId))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('a.status', $status))
            ->orderByDesc('p.tanggal_mulai')
            ->orderBy('a.poin_minimum')
            ->select(['a.*', 'p.nama_periode', 't.nama_tahun_ajaran'])
            ->paginate(15)
            ->withQueryString();

        $detail = DB::table('aturan_konsekuensi_detail as d')
            ->join('konsekuensi as k', 'k.id', '=', 'd.konsekuensi_id')
            ->whereIn('d.aturan_konsekuensi_id', $data->pluck('id')->all())
            ->orderByDesc('d.is_utama')
            ->orderBy('k.nama_konsekuensi')
            ->get(['d.aturan_konsekuensi_id', 'd.is_utama', 'k.nama_konsekuensi'])
            ->groupBy('aturan_konsekuensi_id');

        return view('admin.aturan-konsekuensi.index', [
            'data'        => $data,
            'detail'      => $detail,
            'periodeList' => $this->periodeList(),
            'periodeId'   => $periodeId,
            'status'      => $status,
        ]);
    }

    public function create()
    {
        return view('admin.aturan-konsekuensi.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        [$aturan, $ids, $utama] = $this->validasi($request);

        if ($salah = $this->cekTumpang($aturan, null)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::transaction(function () use ($aturan, $ids, $utama) {
                $id = DB::table('aturan_konsekuensi')->insertGetId($aturan + [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $this->simpanDetail($id, $ids, $utama);
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['nama_aturan' => 'Nama aturan ini sudah ada pada periode tersebut.']);
        }

        return redirect()->route('admin.aturan-konsekuensi.index', ['periode' => $aturan['periode_poin_id']])
            ->with('success', 'Aturan konsekuensi berhasil ditambahkan.');
    }

    public function edit(int $aturan)
    {
        $row = DB::table('aturan_konsekuensi')->where('id', $aturan)->first();
        abort_unless($row, 404);

        return view('admin.aturan-konsekuensi.form', $this->formData($row));
    }

    public function update(Request $request, int $aturan)
    {
        $row = DB::table('aturan_konsekuensi')->where('id', $aturan)->first();
        abort_unless($row, 404);

        [$data, $ids, $utama] = $this->validasi($request, $row->id);

        if ($salah = $this->cekTumpang($data, $row->id)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::transaction(function () use ($row, $data, $ids, $utama) {
                DB::table('aturan_konsekuensi')->where('id', $row->id)->update($data + ['updated_at' => now()]);
                DB::table('aturan_konsekuensi_detail')->where('aturan_konsekuensi_id', $row->id)->delete();
                $this->simpanDetail($row->id, $ids, $utama);
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['nama_aturan' => 'Nama aturan ini sudah ada pada periode tersebut.']);
        }

        return redirect()->route('admin.aturan-konsekuensi.index', ['periode' => $data['periode_poin_id']])
            ->with('success', 'Aturan konsekuensi berhasil diperbarui.');
    }

    public function destroy(int $aturan)
    {
        $row = DB::table('aturan_konsekuensi')->where('id', $aturan)->first();
        abort_unless($row, 404);

        try {
            // Detail ikut terhapus lewat cascade di database.
            DB::table('aturan_konsekuensi')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Aturan ini sudah dipakai data lain sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        return redirect()->route('admin.aturan-konsekuensi.index')
            ->with('success', 'Aturan konsekuensi berhasil dihapus.');
    }

    private function periodeList()
    {
        return DB::table('periode_poin as p')
            ->join('tahun_ajaran as t', 't.id', '=', 'p.tahun_ajaran_id')
            ->orderByDesc('p.tanggal_mulai')
            ->get(['p.id', 'p.nama_periode', 'p.status', 't.nama_tahun_ajaran']);
    }

    private function formData(?object $row): array
    {
        $terpilih = [];
        $utamaId  = null;

        if ($row) {
            $detail   = DB::table('aturan_konsekuensi_detail')->where('aturan_konsekuensi_id', $row->id)->get();
            $terpilih = $detail->pluck('konsekuensi_id')->map(fn ($v) => (int) $v)->all();
            $utamaId  = $detail->firstWhere('is_utama', 1)->konsekuensi_id ?? null;
        }

        $konsekuensiList = DB::table('konsekuensi')
            ->whereNull('deleted_at')
            ->where(fn ($q) => $q->where('status', 'aktif')->orWhereIn('id', $terpilih))
            ->orderBy('kode_konsekuensi')
            ->get(['id', 'kode_konsekuensi', 'nama_konsekuensi', 'status']);

        return [
            'aturan'          => $row,
            'periodeList'     => $this->periodeList(),
            'konsekuensiList' => $konsekuensiList,
            'terpilih'        => $terpilih,
            'utamaId'         => $utamaId ? (int) $utamaId : null,
        ];
    }

    private function simpanDetail(int $aturanId, array $ids, ?int $utama): void
    {
        $rows = [];
        foreach ($ids as $kid) {
            $rows[] = [
                'aturan_konsekuensi_id' => $aturanId,
                'konsekuensi_id'        => $kid,
                'is_utama'              => $utama === $kid,
                'keterangan'            => null,
                'created_at'            => now(),
                'updated_at'            => now(),
            ];
        }
        DB::table('aturan_konsekuensi_detail')->insert($rows);
    }

    /** Rentang poin aturan aktif tidak boleh tumpang tindih dalam satu periode. */
    private function cekTumpang(array $d, ?int $id): ?array
    {
        if ($d['status'] !== 'aktif') {
            return null;
        }

        $min = (int) $d['poin_minimum'];
        $max = $d['poin_maksimum'] !== null ? (int) $d['poin_maksimum'] : null;

        $bentrok = DB::table('aturan_konsekuensi')
            ->where('periode_poin_id', $d['periode_poin_id'])
            ->where('status', 'aktif')
            ->when($id, fn ($q) => $q->where('id', '!=', $id))
            ->when($max !== null, fn ($q) => $q->where('poin_minimum', '<=', $max))
            ->where(fn ($q) => $q->whereNull('poin_maksimum')->orWhere('poin_maksimum', '>=', $min))
            ->first();

        if (! $bentrok) {
            return null;
        }

        $rentang = $bentrok->poin_minimum . ($bentrok->poin_maksimum !== null
            ? ' - ' . $bentrok->poin_maksimum
            : ' ke atas');

        return ['poin_minimum' => 'Rentang poin bertumpuk dengan aturan aktif "'
            . $bentrok->nama_aturan . '" (' . $rentang . ') pada periode yang sama.'];
    }

    /** @return array{0: array, 1: int[], 2: ?int} */
    private function validasi(Request $request, ?int $id = null): array
    {
        $v = $request->validate([
            'periode_poin_id' => ['required', 'integer', 'exists:periode_poin,id'],
            'nama_aturan'     => ['required', 'string', 'max:100',
                Rule::unique('aturan_konsekuensi', 'nama_aturan')
                    ->where('periode_poin_id', (int) $request->input('periode_poin_id'))
                    ->ignore($id)],
            'poin_minimum'    => ['required', 'integer', 'min:0', 'max:1000000'],
            'poin_maksimum'   => ['nullable', 'integer', 'gte:poin_minimum', 'max:1000000'],
            'deskripsi'       => ['nullable', 'string', 'max:1000'],
            'status'          => ['required', 'in:aktif,nonaktif'],
            'konsekuensi_id'   => ['required', 'array', 'min:1'],
            'konsekuensi_id.*' => ['integer', 'distinct',
                Rule::exists('konsekuensi', 'id')->whereNull('deleted_at')],
            'utama'           => ['nullable', 'integer'],
        ], [
            'periode_poin_id.required'   => 'Pilih periode poin.',
            'nama_aturan.required'       => 'Nama aturan wajib diisi.',
            'nama_aturan.unique'         => 'Nama aturan ini sudah ada pada periode tersebut.',
            'poin_minimum.required'      => 'Poin minimum wajib diisi.',
            'poin_minimum.integer'       => 'Poin minimum harus berupa angka bulat.',
            'poin_maksimum.integer'      => 'Poin maksimum harus berupa angka bulat.',
            'poin_maksimum.gte'          => 'Poin maksimum tidak boleh lebih kecil dari poin minimum.',
            'konsekuensi_id.required'    => 'Pilih minimal satu konsekuensi.',
            'konsekuensi_id.min'         => 'Pilih minimal satu konsekuensi.',
            'konsekuensi_id.*.exists'    => 'Ada konsekuensi yang tidak valid atau sudah dihapus.',
        ]);

        $ids   = array_map('intval', $v['konsekuensi_id']);
        $utama = isset($v['utama']) ? (int) $v['utama'] : null;

        if ($utama !== null && ! in_array($utama, $ids, true)) {
            back()->withInput()->withErrors(['utama' => 'Konsekuensi utama harus termasuk yang dipilih.'])
                ->throwResponse();
        }

        $aturan = [
            'periode_poin_id' => (int) $v['periode_poin_id'],
            'nama_aturan'     => $v['nama_aturan'],
            'poin_minimum'    => (int) $v['poin_minimum'],
            'poin_maksimum'   => isset($v['poin_maksimum']) ? (int) $v['poin_maksimum'] : null,
            'deskripsi'       => $v['deskripsi'] ?? null,
            'status'          => $v['status'],
        ];

        return [$aturan, $ids, $utama];
    }
}