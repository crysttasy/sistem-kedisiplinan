<?php

namespace App\Http\Controllers\Admin;

use App\Support\DataBerantai;
use App\Http\Controllers\Controller;
use App\Support\CatatAktivitas;
use App\Support\CatatKonfigurasi;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PenandatanganSuratController extends Controller
{
    /** Kolom yang dicatat ke riwayat konfigurasi. */
    private const KOLOM = [
        'guru_id', 'nama_penandatangan', 'jabatan', 'nip', 'pangkat_golongan',
        'tanggal_mulai_berlaku', 'tanggal_selesai_berlaku', 'status',
    ];

    private const JABATAN = 'Kepala Sekolah';

    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $status = $request->query('status');

        $data = DB::table('penandatangan_surat as p')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('p.nama_penandatangan', 'like', "%{$cari}%")
                ->orWhere('p.jabatan', 'like', "%{$cari}%")))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('p.status', $status))
            ->orderBy('p.jabatan')
            ->orderByDesc('p.tanggal_mulai_berlaku')
            ->select([
                'p.*',
                DB::raw('(select count(*) from surat s where s.penandatangan_surat_id = p.id) as jumlah_surat'),
            ])
            ->paginate(15)
            ->withQueryString();

        return view('admin.penandatangan-surat.index', compact('data', 'cari', 'status'));
    }

    public function create()
    {
        return view('admin.penandatangan-surat.form', $this->formData(null));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, null);

        $bentrok = $this->bentrok($data, null);

        if ($salah = $this->tolakBentrok($data, $bentrok)) {
            return back()->withInput()->withErrors($salah);
        }

        DB::transaction(function () use ($data, $bentrok) {
            $this->akhiriBentrok($bentrok, $data);

            $id = DB::table('penandatangan_surat')->insertGetId($data + [
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            CatatKonfigurasi::catat('penandatangan_surat.' . $id, 'tambah', null, $data);
        });

        return redirect()->route('admin.penandatangan-surat.index')
            ->with('success', 'Penandatangan surat berhasil ditambahkan.');
    }

    public function edit(int $penandatangan)
    {
        $row = DB::table('penandatangan_surat')->where('id', $penandatangan)->first();
        abort_unless($row, 404);

        return view('admin.penandatangan-surat.form', $this->formData($row));
    }

    public function update(Request $request, int $penandatangan)
    {
        $row = DB::table('penandatangan_surat')->where('id', $penandatangan)->first();
        abort_unless($row, 404);

        $data = $this->validasi($request, $row);

        $bentrok = $this->bentrok($data, (int) $row->id);

        if ($salah = $this->tolakBentrok($data, $bentrok)) {
            return back()->withInput()->withErrors($salah);
        }

        $sebelum = array_intersect_key((array) $row, array_flip(self::KOLOM));

        DB::transaction(function () use ($row, $data, $sebelum, $bentrok) {
            $this->akhiriBentrok($bentrok, $data);

            DB::table('penandatangan_surat')->where('id', $row->id)->update($data + ['updated_at' => now()]);

            CatatKonfigurasi::catat('penandatangan_surat.' . $row->id, 'ubah', $sebelum, $data);
        });

        return redirect()->route('admin.penandatangan-surat.index')
            ->with('success', 'Penandatangan surat berhasil diperbarui.');
    }

    public function destroy(int $penandatangan)
    {
        $row = DB::table('penandatangan_surat')->where('id', $penandatangan)->first();
        abort_unless($row, 404);

        $sebelum = array_intersect_key((array) $row, array_flip(self::KOLOM));

        $pesan = DataBerantai::hapus('penandatangan_surat', $row->id);

        if ($pesan) {
            return back()->with('error', $pesan);
        }

        CatatKonfigurasi::catat('penandatangan_surat.' . $row->id, 'hapus', $sebelum, null);

        return redirect()->route('admin.penandatangan-surat.index')
            ->with('success', 'Penandatangan surat berhasil dihapus.');
    }

    /** Menetapkan satu guru sebagai Kepala Sekolah. Guru lain otomatis dilepas dari jabatan itu. */
    public function tetapkan(Request $request)
    {
        $v = $request->validate([
            'guru_id' => ['required', 'integer',
                Rule::exists('guru', 'id')->whereNull('deleted_at')->where('status', 'aktif')],
        ], [
            'guru_id.required' => 'Pilih guru yang menjadi Kepala Sekolah.',
            'guru_id.exists'   => 'Guru yang dipilih tidak valid atau tidak aktif.',
        ]);

        $id   = (int) $v['guru_id'];
        $lama = $this->kepalaSekolah();

        if ($lama && (int) $lama->id === $id) {
            return back()->with('success', 'Guru tersebut sudah menjadi Kepala Sekolah.');
        }

        DB::transaction(function () use ($id) {
            DB::table('guru')->where('jabatan', self::JABATAN)
                ->update(['jabatan' => null, 'updated_at' => now()]);
            DB::table('guru')->where('id', $id)
                ->update(['jabatan' => self::JABATAN, 'updated_at' => now()]);
        });

        $baru = $this->guru($id);

        CatatAktivitas::catat(
            'Tetapkan Kepala Sekolah',
            ($baru->nama_lengkap ?? '#' . $id) . ($lama ? ' menggantikan ' . $lama->nama_lengkap : '')
        );

        return back()->with('success', 'Kepala Sekolah ditetapkan: ' . ($baru->nama_lengkap ?? '-') . '.');
    }

    private function formData(?object $row): array
    {
        $guruList = DB::table('guru')
            ->whereNull('deleted_at')
            ->where('status', 'aktif')
            ->orderBy('nama_guru')
            ->get(['id', 'nip', 'nama_guru', 'gelar_depan', 'gelar_belakang'])
            ->map(function ($g) {
                $g->nama_lengkap = $this->namaLengkap($g);

                return $g;
            });

        return [
            'penandatangan' => $row,
            'orang'         => $this->orang($row),
            'kepala'        => $this->kepalaSekolah(),
            'kepalaBeda'    => $row && ($o = $this->orang($row)) && ($k = $this->kepalaSekolah())
                && $o->id && (int) $o->id !== (int) $k->id,
            'guruList'      => $guruList,
            'jabatan'       => self::JABATAN,
            'jumlahSurat'   => $row ? DB::table('surat')->where('penandatangan_surat_id', $row->id)->count() : 0,
        ];
    }

    private function guru(int $id): ?object
    {
        $g = DB::table('guru')->whereNull('deleted_at')->where('id', $id)
            ->first(['id', 'nip', 'nama_guru', 'gelar_depan', 'gelar_belakang']);

        if ($g) {
            $g->nama_lengkap = $this->namaLengkap($g);
        }

        return $g;
    }

    private function kepalaSekolah(): ?object
    {
        $id = DB::table('guru')
            ->whereNull('deleted_at')
            ->where('status', 'aktif')
            ->where('jabatan', self::JABATAN)
            ->orderBy('id')
            ->value('id');

        return $id ? $this->guru((int) $id) : null;
    }

    /**
     * Orang yang tercetak di tanda tangan:
     *  - data yang sudah tersimpan: guru yang tertaut, atau (data lama tanpa tautan) guru dengan NIP yang sama,
     *    atau nama dan NIP yang tersimpan apa adanya;
     *  - data baru: Kepala Sekolah saat ini dari Data Guru.
     * Properti "tertaut" menandakan orang ini benar-benar ada di Data Guru.
     */
    private function orang(?object $row): ?object
    {
        if ($row) {
            if ($row->guru_id && ($g = $this->guru((int) $row->guru_id))) {
                $g->tertaut = true;

                return $g;
            }

            if ($row->nip && ($id = DB::table('guru')->whereNull('deleted_at')->where('nip', $row->nip)->value('id'))
                && ($g = $this->guru((int) $id))) {
                $g->tertaut = true;

                return $g;
            }

            return (object) [
                'id'           => null,
                'nip'          => $row->nip,
                'nama_guru'    => $row->nama_penandatangan,
                'nama_lengkap' => $row->nama_penandatangan,
                'tertaut'      => false,
            ];
        }

        $kepala = $this->kepalaSekolah();

        if ($kepala) {
            $kepala->tertaut = true;
        }

        return $kepala;
    }

    private function namaLengkap(object $g): string
    {
        return trim(trim(($g->gelar_depan ?? '') . ' ' . $g->nama_guru)
            . ($g->gelar_belakang ? ', ' . $g->gelar_belakang : ''));
    }

    /** Penandatangan aktif lain dengan jabatan sama yang masa berlakunya beririsan. */
    private function bentrok(array $d, ?int $id)
    {
        if ($d['status'] !== 'aktif') {
            return collect();
        }

        return DB::table('penandatangan_surat')
            ->where('jabatan', $d['jabatan'])
            ->where('status', 'aktif')
            ->when($id, fn ($q) => $q->where('id', '!=', $id))
            ->when($d['tanggal_selesai_berlaku'] !== null,
                fn ($q) => $q->where('tanggal_mulai_berlaku', '<=', $d['tanggal_selesai_berlaku']))
            ->where(fn ($q) => $q->whereNull('tanggal_selesai_berlaku')
                ->orWhere('tanggal_selesai_berlaku', '>=', $d['tanggal_mulai_berlaku']))
            ->get();
    }

    /**
     * Yang bentrok akan diakhiri otomatis, kecuali kalau dimulai pada tanggal yang sama
     * atau lebih baru dari data ini (tidak bisa diakhiri tanpa merusak urutan).
     */
    private function tolakBentrok(array $d, $bentrok): ?array
    {
        $r = $bentrok->first(fn ($x) => $x->tanggal_mulai_berlaku >= $d['tanggal_mulai_berlaku']);

        if (! $r) {
            return null;
        }

        $selesai = $r->tanggal_selesai_berlaku
            ? Carbon::parse($r->tanggal_selesai_berlaku)->format('d/m/Y')
            : 'seterusnya';

        return ['tanggal_mulai_berlaku' => 'Sudah ada penandatangan aktif "' . $r->nama_penandatangan
            . '" (' . Carbon::parse($r->tanggal_mulai_berlaku)->format('d/m/Y') . ' - ' . $selesai
            . ') yang dimulai pada tanggal yang sama atau lebih baru. Ubah tanggal mulai atau nonaktifkan salah satu.'];
    }

    /** Akhiri masa berlaku penandatangan sebelumnya sehari sebelum data baru mulai. */
    private function akhiriBentrok($bentrok, array $d): void
    {
        $akhir = Carbon::parse($d['tanggal_mulai_berlaku'])->subDay()->toDateString();

        foreach ($bentrok as $r) {
            $sebelum = array_intersect_key((array) $r, array_flip(self::KOLOM));
            $sesudah = ['tanggal_selesai_berlaku' => $akhir] + $sebelum;

            DB::table('penandatangan_surat')->where('id', $r->id)
                ->update(['tanggal_selesai_berlaku' => $akhir, 'updated_at' => now()]);

            CatatKonfigurasi::catat('penandatangan_surat.' . $r->id, 'ubah', $sebelum, $sesudah);
        }
    }

    private function validasi(Request $request, ?object $row): array
    {
        $v = $request->validate([
            'pangkat_golongan'        => ['nullable', 'string', 'max:50'],
            'tanggal_mulai_berlaku'   => ['required', 'date'],
            'tanggal_selesai_berlaku' => ['nullable', 'date', 'after_or_equal:tanggal_mulai_berlaku'],
            'status'                  => ['required', 'in:aktif,nonaktif'],
        ], [
            'tanggal_mulai_berlaku.required'         => 'Tanggal mulai berlaku wajib diisi.',
            'tanggal_selesai_berlaku.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        // Nama dan NIP selalu diambil dari data guru, bukan dari input form.
        $guru = $this->orang($row);

        if (! $guru) {
            back()->withInput()->withErrors([
                'guru' => 'Kepala Sekolah belum ditetapkan. Tetapkan dulu di bagian "1. Siapa Kepala Sekolah?".',
            ])->throwResponse();
        }

        $pangkat = isset($v['pangkat_golongan']) ? trim($v['pangkat_golongan']) : '';
        $nip     = $guru->nip ? trim((string) $guru->nip) : '';

        return [
            'guru_id'                 => $guru->id ? (int) $guru->id : null,
            'nama_penandatangan'      => $guru->nama_lengkap,
            'jabatan'                 => self::JABATAN,
            'nip'                     => $nip !== '' ? $nip : null,
            'pangkat_golongan'        => $pangkat !== '' ? $pangkat : null,
            'tanggal_mulai_berlaku'   => $v['tanggal_mulai_berlaku'],
            'tanggal_selesai_berlaku' => $v['tanggal_selesai_berlaku'] ?? null,
            'status'                  => $v['status'],
        ];
    }
}