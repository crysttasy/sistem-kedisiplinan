<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeriodePoinController extends Controller
{
    private const RENTANG = [1, 6, 12];

    public function index(Request $request)
    {
        $aktifId = (int) DB::table('tahun_ajaran')->where('is_aktif', true)->value('id');
        $tahunId = (int) $request->query('tahun', $aktifId);   // 0 = semua
        $status  = $request->query('status');

        $data = DB::table('periode_poin as p')
            ->join('tahun_ajaran as t', 't.id', '=', 'p.tahun_ajaran_id')
            ->when($tahunId, fn ($q) => $q->where('p.tahun_ajaran_id', $tahunId))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('p.status', $status))
            ->orderByDesc('p.tanggal_mulai')
            ->select(['p.*', 't.nama_tahun_ajaran'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.periode-poin.index', [
            'data'      => $data,
            'tahunList' => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran']),
            'tahunId'   => $tahunId,
            'status'    => $status,
        ]);
    }

    public function create()
    {
        return view('admin.periode-poin.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($salah = $this->cekRentang($data)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::table('periode_poin')->insert($data + ['created_at' => now(), 'updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['nama_periode' => 'Nama periode ini sudah ada pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.periode-poin.index')
            ->with('success', 'Periode poin berhasil ditambahkan.');
    }

    public function edit(int $periode)
    {
        $row = DB::table('periode_poin')->where('id', $periode)->first();
        abort_unless($row, 404);

        return view('admin.periode-poin.form', $this->formData($row));
    }

    public function update(Request $request, int $periode)
    {
        $row = DB::table('periode_poin')->where('id', $periode)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        if ($salah = $this->cekRentang($data)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::table('periode_poin')->where('id', $row->id)->update($data + ['updated_at' => now()]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['nama_periode' => 'Nama periode ini sudah ada pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.periode-poin.index')
            ->with('success', 'Periode poin berhasil diperbarui.');
    }

    public function destroy(int $periode)
    {
        $row = DB::table('periode_poin')->where('id', $periode)->first();
        abort_unless($row, 404);

        if (DB::table('aturan_konsekuensi')->where('periode_poin_id', $row->id)->exists()) {
            return back()->with('error',
                'Periode ini masih punya aturan konsekuensi. Hapus aturannya dulu, atau ubah status periode menjadi nonaktif.');
        }

        try {
            DB::table('periode_poin')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Periode ini sudah dipakai data lain sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        return redirect()->route('admin.periode-poin.index')
            ->with('success', 'Periode poin berhasil dihapus.');
    }

    private function formData(?object $row): array
    {
        $rentangLama = null;

        if ($row) {
            foreach (self::RENTANG as $r) {
                if (Carbon::parse($row->tanggal_mulai)->addMonthsNoOverflow($r)->toDateString() === $row->tanggal_selesai) {
                    $rentangLama = $r;
                    break;
                }
            }
        }

        return [
            'periode'     => $row,
            'rentangList' => self::RENTANG,
            'rentangLama' => $rentangLama,
            'tahunList'   => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran', 'is_aktif']),
        ];
    }

    /** Rentang periode harus berada di dalam tahun ajaran. */
    private function cekRentang(array $data): ?array
    {
        $ta = DB::table('tahun_ajaran')->where('id', $data['tahun_ajaran_id'])->first();

        if ($ta && ($data['tanggal_mulai'] < $ta->tanggal_mulai || $data['tanggal_selesai'] > $ta->tanggal_selesai)) {
            return ['tanggal_mulai' => 'Rentang periode harus berada di dalam tahun ajaran '
                . $ta->nama_tahun_ajaran . ' ('
                . $ta->tanggal_mulai . ' s.d. ' . $ta->tanggal_selesai . ').'];
        }

        return null;
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $v = $request->validate([
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'nama_periode'    => ['required', 'string', 'max:100',
                Rule::unique('periode_poin', 'nama_periode')
                    ->where('tahun_ajaran_id', (int) $request->input('tahun_ajaran_id'))
                    ->ignore($id)],
            'rentang'         => ['required', 'integer', Rule::in(self::RENTANG)],
            'tanggal_mulai'   => ['required', 'date'],
            'status'          => ['required', 'in:aktif,nonaktif'],
            'keterangan'      => ['nullable', 'string', 'max:500'],
        ], [
            'tahun_ajaran_id.required' => 'Pilih tahun ajaran.',
            'nama_periode.required'    => 'Nama periode wajib diisi.',
            'nama_periode.unique'      => 'Nama periode ini sudah ada pada tahun ajaran tersebut.',
            'rentang.required'         => 'Pilih rentang periode.',
            'rentang.in'               => 'Pilih rentang 1, 6, atau 12 bulan.',
            'tanggal_mulai.required'   => 'Tanggal mulai wajib diisi.',
        ]);

        // Tanggal selesai selalu dihitung server dari tanggal mulai + rentang.
        $selesai = Carbon::parse($v['tanggal_mulai'])
            ->addMonthsNoOverflow((int) $v['rentang'])
            ->toDateString();

        return [
            'tahun_ajaran_id' => (int) $v['tahun_ajaran_id'],
            'nama_periode'    => $v['nama_periode'],
            'tanggal_mulai'   => $v['tanggal_mulai'],
            'tanggal_selesai' => $selesai,
            'status'          => $v['status'],
            'keterangan'      => $v['keterangan'] ?? null,
        ];
    }
}