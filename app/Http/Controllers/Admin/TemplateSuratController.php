<?php

namespace App\Http\Controllers\Admin;

use App\Support\DataBerantai;
use App\Http\Controllers\Controller;
use App\Support\CatatKonfigurasi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TemplateSuratController extends Controller
{
    /** Penanda yang diganti oleh kode penerbitan surat (SuratController). */
    private const PENANDA = [
        '{{nama_siswa}}'         => 'Nama siswa',
        '{{nis}}'                => 'NIS',
        '{{kelas}}'              => 'Kelas',
        '{{nama_sekolah}}'       => 'Nama sekolah',
        '{{tanggal_surat}}'      => 'Tanggal surat',
        '{{daftar_pelanggaran}}' => 'Daftar pelanggaran',
        '{{hari_panggilan}}'     => 'Hari pemanggilan',
        '{{tanggal_panggilan}}'  => 'Tanggal pemanggilan',
        '{{jam_panggilan}}'      => 'Jam pemanggilan',
        '{{tempat_panggilan}}'   => 'Tempat pemanggilan',
    ];

    /** Kolom template yang dicatat ke riwayat konfigurasi. */
    private const KOLOM = [
        'jenis_surat_id', 'nama_template', 'versi', 'perihal', 'isi_template',
        'tanggal_mulai_berlaku', 'tanggal_selesai_berlaku', 'status',
    ];

    public function index(Request $request)
    {
        $cari    = trim((string) $request->query('cari'));
        $jenisId = (int) $request->query('jenis');
        $status  = $request->query('status');

        $data = DB::table('template_surat as t')
            ->join('jenis_surat as j', 'j.id', '=', 't.jenis_surat_id')
            ->when($cari, fn ($q) => $q->where('t.nama_template', 'like', "%{$cari}%"))
            ->when($jenisId, fn ($q) => $q->where('t.jenis_surat_id', $jenisId))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('t.status', $status))
            ->orderBy('j.nama_jenis_surat')
            ->orderByDesc('t.tanggal_mulai_berlaku')
            ->select([
                't.id', 't.nama_template', 't.versi', 't.tanggal_mulai_berlaku',
                't.tanggal_selesai_berlaku', 't.status', 'j.nama_jenis_surat',
                DB::raw('(select count(*) from surat s where s.template_surat_id = t.id) as jumlah_surat'),
            ])
            ->paginate(15)
            ->withQueryString();

        return view('admin.template-surat.index', [
            'data'      => $data,
            'jenisList' => DB::table('jenis_surat')->orderBy('nama_jenis_surat')->get(['id', 'nama_jenis_surat']),
            'cari'      => $cari,
            'jenisId'   => $jenisId,
            'status'    => $status,
        ]);
    }

    public function pratinjau(int $template)
    {
        $row = DB::table('template_surat')->where('id', $template)->first();
        abort_unless($row, 404);

        return view('admin.template-surat.pratinjau', ['template' => $row] + $this->dataPratinjau());
    }

    private function dataPratinjau(): array
    {
        return [
            'identitas'         => DB::table('identitas_sekolah')->orderBy('id')->first(),
            'penandatanganList' => DB::table('penandatangan_surat')->where('status', 'aktif')->orderBy('id')->get(),
        ];
    }

    public function create(Request $request)
    {
        $data = $this->formData(null);

        // "Versi baru": salin template yang ada, versinya otomatis naik.
        $dari = $request->query('dari')
            ? DB::table('template_surat')->where('id', (int) $request->query('dari'))->first()
            : null;

        if ($dari) {
            $data['prefill'] = (object) [
                'jenis_surat_id'          => $dari->jenis_surat_id,
                'nama_template'           => $dari->nama_template,
                'perihal'                 => $dari->perihal,
                'isi_template'            => $dari->isi_template,
                'versi'                   => $this->versiBerikut((int) $dari->jenis_surat_id),
                'tanggal_mulai_berlaku'   => today()->toDateString(),
                'tanggal_selesai_berlaku' => null,
                'status'                  => 'aktif',
            ];
        }

        return view('admin.template-surat.form', $data);
    }

    /** Versi berikutnya untuk satu jenis surat: nomor utama tertinggi + 1 (contoh 1.0 menjadi 2.0). */
    private function versiBerikut(int $jenisId): string
    {
        $daftar = DB::table('template_surat')->where('jenis_surat_id', $jenisId)->pluck('versi');

        if ($daftar->isEmpty()) {
            return '1.0';
        }

        $maks = 0;
        foreach ($daftar as $v) {
            if (preg_match('/^\s*(\d+)/', (string) $v, $m)) {
                $maks = max($maks, (int) $m[1]);
            }
        }

        return ($maks > 0 ? $maks + 1 : $daftar->count() + 1) . '.0';
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $id = DB::table('template_surat')->insertGetId($data + [
                'dibuat_oleh' => Auth::id(),
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            CatatKonfigurasi::catat('template_surat.' . $id, 'tambah', null, $data);
        });

        return redirect()->route('admin.template-surat.index', ['jenis' => $data['jenis_surat_id']])
            ->with('success', 'Template surat berhasil ditambahkan.');
    }

    public function edit(int $template)
    {
        $row = DB::table('template_surat')->where('id', $template)->first();
        abort_unless($row, 404);

        return view('admin.template-surat.form', $this->formData($row));
    }

    public function update(Request $request, int $template)
    {
        $row = DB::table('template_surat')->where('id', $template)->first();
        abort_unless($row, 404);

        $data    = $this->validasi($request, (int) $row->id);
        $sebelum = array_intersect_key((array) $row, array_flip(self::KOLOM));

        DB::transaction(function () use ($row, $data, $sebelum) {
            DB::table('template_surat')->where('id', $row->id)->update($data + ['updated_at' => now()]);

            CatatKonfigurasi::catat('template_surat.' . $row->id, 'ubah', $sebelum, $data);
        });

        return redirect()->route('admin.template-surat.index', ['jenis' => $data['jenis_surat_id']])
            ->with('success', 'Template surat berhasil diperbarui.');
    }

    public function destroy(int $template)
    {
        $row = DB::table('template_surat')->where('id', $template)->first();
        abort_unless($row, 404);

        $sebelum = array_intersect_key((array) $row, array_flip(self::KOLOM));

        $pesan = DataBerantai::hapus('template_surat', $row->id);

        if ($pesan) {
            return back()->with('error', $pesan);
        }

        CatatKonfigurasi::catat('template_surat.' . $row->id, 'hapus', $sebelum, null);

        return redirect()->route('admin.template-surat.index')
            ->with('success', 'Template surat berhasil dihapus.');
    }

    private function formData(?object $row): array
    {
        $jenisList = DB::table('jenis_surat')
            ->where(fn ($q) => $q->where('status', 'aktif')
                ->when($row, fn ($w) => $w->orWhere('id', $row->jenis_surat_id)))
            ->orderBy('nama_jenis_surat')
            ->get(['id', 'nama_jenis_surat', 'status']);

        return [
            'template'    => $row,
            'jenisList'   => $jenisList,
            'penanda'     => self::PENANDA,
            'jumlahSurat' => $row ? DB::table('surat')->where('template_surat_id', $row->id)->count() : 0,
            'versiBerikut' => $jenisList->mapWithKeys(fn ($j) => [$j->id => $this->versiBerikut((int) $j->id)]),
            'versiAda'     => $jenisList->mapWithKeys(fn ($j) => [$j->id => DB::table('template_surat')
                ->where('jenis_surat_id', $j->id)->orderBy('versi')->pluck('versi')->implode(', ')]),
            'namaJenis'    => $jenisList->mapWithKeys(fn ($j) => [$j->id => $j->nama_jenis_surat]),
        ] + $this->dataPratinjau();
    }

    /** @return string[] penanda {{...}} yang tidak dikenali kode penerbitan surat */
    private function penandaTidakDikenal(string $isi): array
    {
        preg_match_all('/\{\{[^{}]*\}\}/', $isi, $m);

        return array_values(array_unique(array_diff($m[0], array_keys(self::PENANDA))));
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $v = $request->validate([
            'jenis_surat_id'          => ['required', 'integer', 'exists:jenis_surat,id'],
            'nama_template'           => ['required', 'string', 'max:150'],
            'versi'                   => ['required', 'string', 'max:20'],
            'perihal'                 => ['required', 'string', 'max:200'],
            'isi_template'            => ['required', 'string', 'max:20000'],
            'tanggal_mulai_berlaku'   => ['required', 'date'],
            'tanggal_selesai_berlaku' => ['nullable', 'date', 'after_or_equal:tanggal_mulai_berlaku'],
            'status'                  => ['required', 'in:aktif,nonaktif'],
        ], [
            'jenis_surat_id.required'                 => 'Pilih jenis surat.',
            'nama_template.required'                  => 'Nama template wajib diisi.',
            'versi.required'                          => 'Versi wajib diisi.',
            'perihal.required'                        => 'Perihal surat wajib diisi karena tercetak di surat.',
            'isi_template.required'                   => 'Isi template wajib diisi.',
            'tanggal_mulai_berlaku.required'          => 'Tanggal mulai berlaku wajib diisi.',
            'tanggal_selesai_berlaku.after_or_equal'  => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $salah = $this->penandaTidakDikenal($v['isi_template']);

        if ($salah) {
            back()->withInput()->withErrors(['isi_template' =>
                'Penanda tidak dikenal: ' . implode(', ', $salah)
                . '. Periksa ejaannya, atau klik penanda dari daftar di bawah kolom isi.'])
                ->throwResponse();
        }

        $sama = DB::table('template_surat')
            ->where('jenis_surat_id', (int) $v['jenis_surat_id'])
            ->where('versi', $v['versi'])
            ->when($id, fn ($q) => $q->where('id', '!=', $id))
            ->exists();

        if ($sama) {
            back()->withInput()->withErrors(['versi' =>
                'Versi ' . $v['versi'] . ' sudah dipakai template lain untuk jenis surat ini. Gunakan versi '
                . $this->versiBerikut((int) $v['jenis_surat_id']) . ' atau yang lebih baru.'])
                ->throwResponse();
        }

        $v['perihal']                 = $v['perihal'] ?? null;
        $v['tanggal_selesai_berlaku'] = $v['tanggal_selesai_berlaku'] ?? null;
        $v['jenis_surat_id']          = (int) $v['jenis_surat_id'];

        return $v;
    }
}