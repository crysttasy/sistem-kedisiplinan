<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\FormatNama;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JadwalPiketGuruController extends Controller
{
    private const HARI = [
        1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
        5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu',
    ];

    public function index(Request $request)
    {
        $aktifId = (int) DB::table('tahun_ajaran')->where('is_aktif', true)->value('id');
        $tahunId = (int) $request->query('tahun', $aktifId);   // 0 = semua
        $status  = $request->query('status');

        $data = DB::table('jadwal_piket_guru as j')
            ->join('tahun_ajaran as t', 't.id', '=', 'j.tahun_ajaran_id')
            ->when($tahunId, fn ($q) => $q->where('j.tahun_ajaran_id', $tahunId))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('j.status', $status))
            ->orderByDesc('j.tanggal_piket')
            ->select(['j.*', 't.nama_tahun_ajaran'])
            ->paginate(15)
            ->withQueryString();

        // Nama guru per jadwal untuk halaman ini
        $guruPerJadwal = DB::table('detail_piket_guru as d')
            ->join('guru as g', 'g.id', '=', 'd.guru_id')
            ->whereIn('d.jadwal_piket_guru_id', $data->pluck('id')->all())
            ->orderBy('g.nama_guru')
            ->get(['d.jadwal_piket_guru_id', 'g.nama_guru', 'g.gelar_depan', 'g.gelar_belakang'])
            ->groupBy('jadwal_piket_guru_id')
            ->map(fn ($rows) => $rows->map(fn ($g) => FormatNama::guru($g))->all());

        return view('admin.piket-guru.index', [
            'data'          => $data,
            'guruPerJadwal' => $guruPerJadwal,
            'tahunList'     => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran']),
            'tahunId'       => $tahunId,
            'status'        => $status,
        ]);
    }

    public function create()
    {
        return view('admin.piket-guru.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($salah = $this->cekRentang($data)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::transaction(function () use ($data) {
                $id = DB::table('jadwal_piket_guru')->insertGetId($this->payload($data) + [
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                $this->simpanGuru($id, $data['guru_ids']);
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['tanggal_piket' => 'Tanggal ini sudah punya jadwal piket pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.piket-guru.index')
            ->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function edit(int $jadwal)
    {
        $row = DB::table('jadwal_piket_guru')->where('id', $jadwal)->first();
        abort_unless($row, 404);

        return view('admin.piket-guru.form', $this->formData($row));
    }

    public function update(Request $request, int $jadwal)
    {
        $row = DB::table('jadwal_piket_guru')->where('id', $jadwal)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row->id);

        if ($salah = $this->cekRentang($data)) {
            return back()->withInput()->withErrors($salah);
        }

        try {
            DB::transaction(function () use ($row, $data) {
                DB::table('jadwal_piket_guru')->where('id', $row->id)
                    ->update($this->payload($data) + ['updated_at' => now()]);

                DB::table('detail_piket_guru')->where('jadwal_piket_guru_id', $row->id)->delete();
                $this->simpanGuru($row->id, $data['guru_ids']);
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->withInput()->withErrors(['tanggal_piket' => 'Tanggal ini sudah punya jadwal piket pada tahun ajaran tersebut.']);
        }

        return redirect()->route('admin.piket-guru.index')
            ->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function destroy(int $jadwal)
    {
        $row = DB::table('jadwal_piket_guru')->where('id', $jadwal)->first();
        abort_unless($row, 404);

        try {
            DB::table('jadwal_piket_guru')->where('id', $row->id)->delete();   // detail ikut terhapus (cascade)
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Jadwal ini sudah dipakai data lain sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.');
        }

        return redirect()->route('admin.piket-guru.index')
            ->with('success', 'Jadwal piket berhasil dihapus.');
    }

    private function formData(?object $row): array
    {
        $terpilih = $row
            ? DB::table('detail_piket_guru')->where('jadwal_piket_guru_id', $row->id)->pluck('guru_id')->map(fn ($v) => (int) $v)->all()
            : [];

        $guruQ = DB::table('guru')->whereNull('deleted_at')
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($terpilih, fn ($w) => $w->orWhereIn('id', $terpilih)));

        return [
            'jadwal'    => $row,
            'terpilih'  => $terpilih,
            'guruList'  => $guruQ->orderBy('nama_guru')->get(),
            'tahunList' => DB::table('tahun_ajaran')->orderByDesc('tanggal_mulai')->get(['id', 'nama_tahun_ajaran', 'is_aktif']),
        ];
    }

    private function payload(array $data): array
    {
        return [
            'tahun_ajaran_id' => $data['tahun_ajaran_id'],
            'tanggal_piket'   => $data['tanggal_piket'],
            'nama_hari'       => self::HARI[Carbon::parse($data['tanggal_piket'])->dayOfWeekIso],
            'keterangan'      => $data['keterangan'] ?? null,
            'status'          => $data['status'],
        ];
    }

    private function simpanGuru(int $jadwalId, array $guruIds): void
    {
        $rows = collect($guruIds)->unique()->map(fn ($gid) => [
            'jadwal_piket_guru_id' => $jadwalId,
            'guru_id'              => (int) $gid,
            'created_at'           => now(),
            'updated_at'           => now(),
        ])->all();

        DB::table('detail_piket_guru')->insert($rows);
    }

    /** Tanggal piket harus berada di dalam rentang tahun ajaran. */
    private function cekRentang(array $data): ?array
    {
        $ta = DB::table('tahun_ajaran')->where('id', $data['tahun_ajaran_id'])->first();

        if ($ta && ($data['tanggal_piket'] < $ta->tanggal_mulai || $data['tanggal_piket'] > $ta->tanggal_selesai)) {
            return ['tanggal_piket' => 'Tanggal piket harus berada di dalam rentang tahun ajaran '
                . $ta->nama_tahun_ajaran . '.'];
        }

        return null;
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'tahun_ajaran_id' => ['required', 'integer', 'exists:tahun_ajaran,id'],
            'tanggal_piket'   => ['required', 'date',
                Rule::unique('jadwal_piket_guru', 'tanggal_piket')
                    ->where('tahun_ajaran_id', (int) $request->input('tahun_ajaran_id'))
                    ->ignore($id)],
            'keterangan'      => ['nullable', 'string', 'max:500'],
            'status'          => ['required', 'in:aktif,nonaktif'],
            'guru_ids'        => ['required', 'array', 'min:1'],
            'guru_ids.*'      => ['integer', Rule::exists('guru', 'id')->whereNull('deleted_at')],
        ], [
            'tahun_ajaran_id.required' => 'Pilih tahun ajaran.',
            'tanggal_piket.required'   => 'Tanggal piket wajib diisi.',
            'tanggal_piket.unique'     => 'Tanggal ini sudah punya jadwal piket pada tahun ajaran tersebut.',
            'guru_ids.required'        => 'Pilih minimal satu guru.',
            'guru_ids.min'             => 'Pilih minimal satu guru.',
        ]);

        $data['guru_ids'] = array_map('intval', $data['guru_ids']);

        return $data;
    }
}