<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class BobotPoinController extends Controller
{
    public function index(Request $request)
    {
        $cari    = trim((string) $request->query('cari'));
        $jenisId = (int) $request->query('jenis');

        $data = DB::table('bobot_poin as b')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'b.jenis_pelanggaran_id')
            ->leftJoin('users as u', 'u.id', '=', 'b.dibuat_oleh')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('j.nama_pelanggaran', 'like', "%{$cari}%")
                ->orWhere('j.kode_pelanggaran', 'like', "%{$cari}%")))
            ->when($jenisId, fn ($q) => $q->where('b.jenis_pelanggaran_id', $jenisId))
            ->orderBy('j.kode_pelanggaran')
            ->orderByDesc('b.tanggal_mulai_berlaku')
            ->select(['b.*', 'j.kode_pelanggaran', 'j.nama_pelanggaran', 'u.name as pembuat'])
            ->paginate(15)
            ->withQueryString();

        return view('admin.bobot-poin.index', [
            'data'      => $data,
            'jenisList' => DB::table('jenis_pelanggaran')->whereNull('deleted_at')
                ->orderBy('kode_pelanggaran')->get(['id', 'kode_pelanggaran', 'nama_pelanggaran']),
            'cari'      => $cari,
            'jenisId'   => $jenisId,
            'hariIni'   => today()->toDateString(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.bobot-poin.form', [
            'jenisList' => DB::table('jenis_pelanggaran')->whereNull('deleted_at')->where('status', 'aktif')
                ->orderBy('kode_pelanggaran')->get(['id', 'kode_pelanggaran', 'nama_pelanggaran']),
            'jenisAwal' => (int) $request->query('jenis'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_pelanggaran_id'    => ['required', 'integer',
                Rule::exists('jenis_pelanggaran', 'id')->whereNull('deleted_at')],
            'nilai_poin'              => ['required', 'integer', 'min:1', 'max:100000'],
            'tanggal_mulai_berlaku'   => ['required', 'date'],
            'tanggal_selesai_berlaku' => ['nullable', 'date', 'after:tanggal_mulai_berlaku'],
            'keterangan'              => ['nullable', 'string', 'max:500'],
        ], [
            'jenis_pelanggaran_id.required'  => 'Pilih jenis pelanggaran.',
            'nilai_poin.required'            => 'Nilai poin wajib diisi.',
            'nilai_poin.integer'             => 'Nilai poin harus berupa angka bulat.',
            'nilai_poin.min'                 => 'Nilai poin minimal 1.',
            'tanggal_mulai_berlaku.required' => 'Tanggal mulai berlaku wajib diisi.',
            'tanggal_selesai_berlaku.after'  => 'Tanggal selesai harus setelah tanggal mulai.',
        ]);

        $jenisId = (int) $data['jenis_pelanggaran_id'];
        $mulai   = $data['tanggal_mulai_berlaku'];

        $terakhir = DB::table('bobot_poin')->where('jenis_pelanggaran_id', $jenisId)
            ->max('tanggal_mulai_berlaku');

        if ($terakhir && $mulai <= $terakhir) {
            return back()->withInput()->withErrors([
                'tanggal_mulai_berlaku' => 'Tanggal mulai harus setelah bobot terakhir jenis ini ('
                    . Carbon::parse($terakhir)->format('d/m/Y') . ').',
            ]);
        }

        $tutup = Carbon::parse($mulai)->subDay()->toDateString();

        DB::transaction(function () use ($data, $jenisId, $mulai, $tutup) {
            // Tutup bobot lama yang masih terbuka atau menjangkau tanggal mulai baru
            DB::table('bobot_poin')
                ->where('jenis_pelanggaran_id', $jenisId)
                ->where(fn ($q) => $q->whereNull('tanggal_selesai_berlaku')
                    ->orWhere('tanggal_selesai_berlaku', '>=', $mulai))
                ->update(['tanggal_selesai_berlaku' => $tutup, 'updated_at' => now()]);

            DB::table('bobot_poin')->insert([
                'jenis_pelanggaran_id'    => $jenisId,
                'nilai_poin'              => (int) $data['nilai_poin'],
                'tanggal_mulai_berlaku'   => $mulai,
                'tanggal_selesai_berlaku' => $data['tanggal_selesai_berlaku'] ?? null,
                'keterangan'              => $data['keterangan'] ?? null,
                'dibuat_oleh'             => Auth::id(),
                'created_at'              => now(),
                'updated_at'              => now(),
            ]);
        });

        return redirect()->route('admin.bobot-poin.index', ['jenis' => $jenisId])
            ->with('success', 'Bobot poin berhasil ditambahkan.');
    }

    public function destroy(int $bobot)
    {
        $row = DB::table('bobot_poin')->where('id', $bobot)->first();
        abort_unless($row, 404);

        if (Schema::hasTable('riwayat_pelanggaran')
            && Schema::hasColumn('riwayat_pelanggaran', 'bobot_poin_id')
            && DB::table('riwayat_pelanggaran')->where('bobot_poin_id', $row->id)->exists()) {
            return back()->with('error',
                'Bobot ini sudah dipakai di riwayat pelanggaran sehingga tidak bisa dihapus. Tambahkan bobot baru untuk mengganti nilainya.');
        }

        try {
            DB::table('bobot_poin')->where('id', $row->id)->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            return back()->with('error',
                'Bobot ini sudah dipakai data lain sehingga tidak bisa dihapus. Tambahkan bobot baru untuk mengganti nilainya.');
        }

        return redirect()->route('admin.bobot-poin.index')
            ->with('success', 'Bobot poin berhasil dihapus.');
    }
}