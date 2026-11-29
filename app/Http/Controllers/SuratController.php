<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuratController extends Controller
{
    public const LABEL = [
        'draft'       => 'Draft',
        'diterbitkan' => 'Diterbitkan',
    ];

    public function index(Request $request)
    {
        $status = $request->query('status', 'semua');
        $cari   = trim((string) $request->query('cari'));

        $data = DB::table('surat as su')
            ->join('siswa as s', 's.id', '=', 'su.siswa_id')
            ->join('template_surat as t', 't.id', '=', 'su.template_surat_id')
            ->join('jenis_surat as js', 'js.id', '=', 't.jenis_surat_id')
            ->when($status !== 'semua', fn ($q) => $q->where('su.status', $status))
            ->when($cari, fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('s.nama_siswa', 'like', "%{$cari}%")
                  ->orWhere('su.nomor_surat', 'like', "%{$cari}%");
            }))
            ->orderByRaw("CASE WHEN su.status = 'draft' THEN 0 ELSE 1 END")
            ->orderByDesc('su.updated_at')
            ->orderByDesc('su.id')
            ->select([
                'su.id',
                'su.nomor_surat',
                'su.perihal',
                'su.tanggal_surat',
                'su.status',
                's.nama_siswa',
                'js.nama_jenis_surat',
            ])
            ->paginate(15)
            ->withQueryString();

        return view('kesiswaan.surat.index', [
            'data'   => $data,
            'status' => $status,
            'cari'   => $cari,
            'label'  => self::LABEL,
        ]);
    }

    /**
     * Menampilkan formulir pembuatan surat.
     * Hanya siswa dengan konsekuensi tingkat berat yang ditampilkan.
     */
    public function create(Request $request)
    {
        $siswaList = DB::table('riwayat_kelas_siswa as rk')
            ->join('siswa as s', 's.id', '=', 'rk.siswa_id')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rk.status', 'aktif')
            ->where('s.status', 'aktif')
            ->whereNull('s.deleted_at')
            ->whereIn('s.id', $this->siswaKonsekuensiBerat())
            ->orderBy('k.nama_kelas')
            ->orderBy('s.nama_siswa')
            ->get([
                's.id as siswa_id',
                's.nama_siswa',
                's.nis',
                'k.nama_kelas',
            ]);

        $siswaId = (int) $request->query('siswa_id');

        if (! $siswaList->contains('siswa_id', $siswaId)) {
            $siswaId = 0;
        }

        $pelanggaran = $siswaId
            ? $this->pelanggaranSiswa($siswaId)
            : collect();

        return view('kesiswaan.surat.create', [
            'siswaList'     => $siswaList,
            'siswaId'       => $siswaId,
            'pelanggaran'   => $pelanggaran,
            'templateList'  => $this->templateBerlaku()->get([
                't.id',
                't.nama_template',
                't.versi',
                'js.nama_jenis_surat',
            ]),
            'penandatangan' => $this->penandatanganBerlaku()->get(),
        ]);
    }

    /**
     * Menyimpan draft surat pemanggilan.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id'                  => ['required', 'integer', 'exists:siswa,id'],
            'template_surat_id'         => ['required', 'integer'],
            'penandatangan_surat_id'    => ['required', 'integer'],
            'tanggal_surat'             => ['required', 'date'],
            'tanggal_panggilan'         => ['nullable', 'date', 'after_or_equal:tanggal_surat'],
            'jam_panggilan'             => ['nullable', 'regex:/^\d{1,2}[.:]\d{2}$/'],
            'tempat_panggilan'          => ['nullable', 'string', 'max:120'],
            'riwayat_pelanggaran_ids'   => ['required', 'array', 'min:1'],
            'riwayat_pelanggaran_ids.*' => ['integer'],
        ], [
            'siswa_id.required' =>
                'Pilih siswa.',

            'template_surat_id.required' =>
                'Pilih template surat.',

            'penandatangan_surat_id.required' =>
                'Pilih penandatangan.',

            'tanggal_surat.required' =>
                'Tanggal surat wajib diisi.',

            'tanggal_panggilan.after_or_equal' =>
                'Tanggal pemanggilan tidak boleh lebih awal dari tanggal surat.',

            'jam_panggilan.regex' =>
                'Jam pemanggilan tidak valid. Contoh: 09.00',

            'riwayat_pelanggaran_ids.required' =>
                'Pilih minimal satu pelanggaran untuk dilampirkan.',

            'riwayat_pelanggaran_ids.min' =>
                'Pilih minimal satu pelanggaran untuk dilampirkan.',
        ]);

        // Surat hanya dapat dibuat untuk siswa
        // yang memiliki konsekuensi tingkat berat.
        if (! DB::table('riwayat_pelanggaran')
            ->where('siswa_id', $data['siswa_id'])
            ->whereIn('siswa_id', $this->siswaKonsekuensiBerat())
            ->exists()) {
            return back()->withInput()->withErrors([
                'siswa_id' =>
                    'Surat hanya bisa dibuat untuk siswa dengan konsekuensi berat.',
            ]);
        }

        $ids = array_values(array_unique($data['riwayat_pelanggaran_ids']));

        // Pelanggaran harus milik siswa yang dipilih.
        $pelanggaran = $this->pelanggaranSiswa((int) $data['siswa_id'])
            ->whereIn('id', $ids)
            ->values();

        if ($pelanggaran->count() !== count($ids)) {
            return back()->withInput()->withErrors([
                'riwayat_pelanggaran_ids' =>
                    'Ada pelanggaran yang tidak sesuai dengan siswa yang dipilih.',
            ]);
        }

        $template = $this->templateBerlaku()
            ->where('t.id', $data['template_surat_id'])
            ->first(['t.*', 'js.nama_jenis_surat']);

        $ttd = $this->penandatanganBerlaku()
            ->where('id', $data['penandatangan_surat_id'])
            ->first();

        if (! $template || ! $ttd) {
            return back()->withInput()->withErrors([
                'template_surat_id' =>
                    'Template atau penandatangan tidak berlaku. Muat ulang halaman.',
            ]);
        }

        // Template yang memuat keterangan pemanggilan mewajibkan kolomnya terisi.
        $wajib = [
            '{{hari_panggilan}}'    => ['tanggal_panggilan', 'Tanggal pemanggilan'],
            '{{tanggal_panggilan}}' => ['tanggal_panggilan', 'Tanggal pemanggilan'],
            '{{jam_panggilan}}'     => ['jam_panggilan', 'Jam pemanggilan'],
            '{{tempat_panggilan}}'  => ['tempat_panggilan', 'Tempat pemanggilan'],
        ];
        $kurang = [];
        foreach ($wajib as $penanda => [$kolom, $nama]) {
            if (str_contains($template->isi_template, $penanda) && empty($data[$kolom])) {
                $kurang[$kolom] = $nama . ' wajib diisi karena template surat ini memuatnya.';
            }
        }
        if ($kurang) {
            return back()->withInput()->withErrors($kurang);
        }

        $siswa = DB::table('siswa')
            ->where('id', $data['siswa_id'])
            ->first();

        $kelas = DB::table('riwayat_kelas_siswa as rk')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rk.siswa_id', $siswa->id)
            ->where('rk.status', 'aktif')
            ->value('k.nama_kelas');

        $identitas = DB::table('identitas_sekolah')
            ->where('status', 'aktif')
            ->first();

        // Wali kelas siswa disalin ke surat (kolom baru dari migrasi 2026_11_29_000001).
        $wali = \Illuminate\Support\Facades\Schema::hasColumn('surat', 'nama_wali_kelas')
            ? \App\Support\WaliKelasSurat::untukSiswa($siswa->id)
            : null;

        $tanggal = Carbon::parse($data['tanggal_surat']);

        $daftar = $pelanggaran->values()->map(fn ($r, $i) =>
            ($i + 1) . '. ' . $r->nama_pelanggaran . ' (' .
            Carbon::parse($r->waktu_kejadian)->translatedFormat('d F Y') . ')'
        )->implode("\n");

        $panggil = ! empty($data['tanggal_panggilan']) ? Carbon::parse($data['tanggal_panggilan']) : null;
        $jam     = ! empty($data['jam_panggilan'])
            ? str_pad(str_replace(':', '.', $data['jam_panggilan']), 5, '0', STR_PAD_LEFT)
            : '-';

        $isi = strtr($template->isi_template, [
            '{{hari_panggilan}}'     => $panggil ? $panggil->translatedFormat('l') : '-',
            '{{tanggal_panggilan}}'  => $panggil ? $panggil->translatedFormat('d F Y') : '-',
            '{{jam_panggilan}}'      => $jam,
            '{{tempat_panggilan}}'   => $data['tempat_panggilan'] ?? '-',
            '{{nama_siswa}}'         => $siswa->nama_siswa,
            '{{nis}}'                => $siswa->nis ?? '-',
            '{{kelas}}'              => $kelas ?? '-',
            '{{nama_sekolah}}'       => $identitas->nama_sekolah ?? '',
            '{{tanggal_surat}}'      => $tanggal->translatedFormat('d F Y'),
            '{{daftar_pelanggaran}}' => $daftar,
        ]);

        try {
            $suratId = DB::transaction(function () use (
                $data,
                $template,
                $ttd,
                $siswa,
                $isi,
                $tanggal,
                $ids,
                $request
            ) {
                $id = DB::table('surat')->insertGetId([
                    'template_surat_id'      => $template->id,
                    'siswa_id'               => $siswa->id,
                    'dibuat_oleh'            => $request->user()->id,
                    'penandatangan_surat_id' => $ttd->id,
                    'nama_penandatangan'     => $ttd->nama_penandatangan,
                    'jabatan_penandatangan'  => $ttd->jabatan,
                    'nip_penandatangan'      => $ttd->nip,
                ] + ($wali ? [
                    'nama_wali_kelas'        => $wali['nama'],
                    'nip_wali_kelas'         => $wali['nip'],
                    'jabatan_wali_kelas'     => $wali['jabatan'],
                ] : []) + [
                    'nomor_surat'            => $this->nomorBerikutnya($tanggal),
                    'perihal'                => $template->perihal ?: $template->nama_jenis_surat,
                    'tanggal_surat'          => $tanggal->toDateString(),
                    'isi_surat'              => $isi,
                    'status'                 => 'draft',
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]);

                foreach ($ids as $rid) {
                    DB::table('detail_surat_pelanggaran')->insert([
                        'surat_id'               => $id,
                        'riwayat_pelanggaran_id' => $rid,
                        'created_at'             => now(),
                        'updated_at'             => now(),
                    ]);
                }

                return $id;
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'template_surat_id' =>
                    'Surat gagal disimpan. Silakan coba lagi.',
            ]);
        }

        return redirect()
            ->route('kesiswaan.surat.show', $suratId)
            ->with(
                'success',
                'Draft surat dibuat. Periksa isinya, lalu terbitkan.'
            );
    }

    /**
     * Menampilkan detail surat.
     */
    public function show(int $surat)
    {
        $row = DB::table('surat as su')
            ->join('siswa as s', 's.id', '=', 'su.siswa_id')
            ->where('su.id', $surat)
            ->first(['su.*', 's.nama_siswa']);

        abort_unless($row, 404);

        return view('kesiswaan.surat.show', [
            'surat'     => $row,
            'identitas' => DB::table('identitas_sekolah')
                ->where('status', 'aktif')
                ->first(),
            'label'     => self::LABEL,
        ]);
    }

    /**
     * Menerbitkan surat.
     */
    public function terbitkan(int $surat)
    {
        $error = DB::transaction(function () use ($surat) {
            $row = DB::table('surat')
                ->where('id', $surat)
                ->lockForUpdate()
                ->first();

            if (! $row) {
                abort(404);
            }

            if ($row->status !== 'draft') {
                return 'Surat ini sudah diterbitkan.';
            }

            DB::table('surat')->where('id', $row->id)->update([
                'status'            => 'diterbitkan',
                'waktu_diterbitkan' => now(),
                'updated_at'        => now(),
            ]);

            return null;
        });

        if ($error) {
            return back()->withErrors([
                'aksi' => $error,
            ]);
        }

        $nomor = DB::table('surat')->where('id', $surat)->value('nomor_surat');

        \App\Support\CatatAktivitas::catat('Surat diterbitkan', 'Nomor surat: ' . ($nomor ?: '#' . $surat));

        return redirect()
            ->route('kesiswaan.surat.show', $surat)
            ->with('success', 'Surat berhasil diterbitkan.');
    }

    // ---------- helper ----------

    /**
     * Mengambil ID siswa yang memiliki konsekuensi tingkat berat.
     */
    private function siswaKonsekuensiBerat()
    {
        return DB::table('detail_tindak_lanjut as d')
            ->join(
                'riwayat_pelanggaran as r',
                'r.id',
                '=',
                'd.riwayat_pelanggaran_id'
            )
            ->join(
                'konsekuensi as ks',
                'ks.id',
                '=',
                'd.konsekuensi_id'
            )
            ->whereRaw("LOWER(ks.tingkat) LIKE '%berat%'")
            ->select('r.siswa_id');
    }

    /**
     * Mengambil riwayat pelanggaran milik siswa.
     */
    private function pelanggaranSiswa(int $siswaId)
    {
        return DB::table('riwayat_pelanggaran as rp')
            ->join(
                'jenis_pelanggaran as j',
                'j.id',
                '=',
                'rp.jenis_pelanggaran_id'
            )
            ->where('rp.siswa_id', $siswaId)
            ->orderBy('rp.waktu_kejadian')
            ->get([
                'rp.id',
                'rp.waktu_kejadian',
                'j.nama_pelanggaran',
            ]);
    }

    /**
     * Mengambil template surat yang masih berlaku.
     */
    private function templateBerlaku()
    {
        $hari = now()->toDateString();

        return DB::table('template_surat as t')
            ->join(
                'jenis_surat as js',
                'js.id',
                '=',
                't.jenis_surat_id'
            )
            ->where('t.status', 'aktif')
            ->where('js.status', 'aktif')
            ->where('t.tanggal_mulai_berlaku', '<=', $hari)
            ->where(fn ($q) =>
                $q->whereNull('t.tanggal_selesai_berlaku')
                  ->orWhere('t.tanggal_selesai_berlaku', '>=', $hari)
            );
    }

    /**
     * Mengambil data penandatangan yang masih berlaku.
     */
    private function penandatanganBerlaku()
    {
        $hari = now()->toDateString();

        return DB::table('penandatangan_surat')
            ->where('status', 'aktif')
            ->where('tanggal_mulai_berlaku', '<=', $hari)
            ->where(fn ($q) =>
                $q->whereNull('tanggal_selesai_berlaku')
                  ->orWhere('tanggal_selesai_berlaku', '>=', $hari)
            );
    }

    /**
     * Membuat nomor surat berikutnya.
     * Format contoh: 001/KESISWAAN/XI/2026
     */
    private function nomorBerikutnya(Carbon $tanggal): string
    {
        $urut = DB::table('surat')
            ->whereYear('tanggal_surat', $tanggal->year)
            ->lockForUpdate()
            ->count() + 1;

        $romawi = [
            '',
            'I',
            'II',
            'III',
            'IV',
            'V',
            'VI',
            'VII',
            'VIII',
            'IX',
            'X',
            'XI',
            'XII',
        ];

        return sprintf(
            '%03d/KESISWAAN/%s/%d',
            $urut,
            $romawi[$tanggal->month],
            $tanggal->year
        );
    }
}