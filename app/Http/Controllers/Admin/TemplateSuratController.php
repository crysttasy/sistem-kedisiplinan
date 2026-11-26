<?php

namespace App\Http\Controllers\Admin;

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

    public function create()
    {
        return view('admin.template-surat.form', $this->formData(null));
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

        $data    = $this->validasi($request);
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

        $pesanDipakai = 'Template ini sudah dipakai surat sehingga tidak bisa dihapus. Ubah statusnya menjadi nonaktif.';

        if (DB::table('surat')->where('template_surat_id', $row->id)->exists()) {
            return back()->with('error', $pesanDipakai);
        }

        $sebelum = array_intersect_key((array) $row, array_flip(self::KOLOM));

        try {
            DB::transaction(function () use ($row, $sebelum) {
                DB::table('template_surat')->where('id', $row->id)->delete();

                CatatKonfigurasi::catat('template_surat.' . $row->id, 'hapus', $sebelum, null);
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error', $pesanDipakai);
        }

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
        ];
    }

    /** @return string[] penanda {{...}} yang tidak dikenali kode penerbitan surat */
    private function penandaTidakDikenal(string $isi): array
    {
        preg_match_all('/\{\{[^{}]*\}\}/', $isi, $m);

        return array_values(array_unique(array_diff($m[0], array_keys(self::PENANDA))));
    }

    private function validasi(Request $request): array
    {
        $v = $request->validate([
            'jenis_surat_id'          => ['required', 'integer', 'exists:jenis_surat,id'],
            'nama_template'           => ['required', 'string', 'max:150'],
            'versi'                   => ['required', 'string', 'max:20'],
            'perihal'                 => ['nullable', 'string', 'max:200'],
            'isi_template'            => ['required', 'string', 'max:20000'],
            'tanggal_mulai_berlaku'   => ['required', 'date'],
            'tanggal_selesai_berlaku' => ['nullable', 'date', 'after_or_equal:tanggal_mulai_berlaku'],
            'status'                  => ['required', 'in:aktif,nonaktif'],
        ], [
            'jenis_surat_id.required'                 => 'Pilih jenis surat.',
            'nama_template.required'                  => 'Nama template wajib diisi.',
            'versi.required'                          => 'Versi wajib diisi.',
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

        $v['perihal']                 = $v['perihal'] ?? null;
        $v['tanggal_selesai_berlaku'] = $v['tanggal_selesai_berlaku'] ?? null;
        $v['jenis_surat_id']          = (int) $v['jenis_surat_id'];

        return $v;
    }
}