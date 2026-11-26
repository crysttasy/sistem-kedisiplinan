<?php

namespace App\Http\Controllers;

use App\Services\RekomendasiKonsekuensi;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PoinSiswaController extends Controller
{
    public function index(Request $request)
    {
        $cari        = trim((string) $request->query('cari'));
        $periodeList = DB::table('periode_poin')->orderByDesc('tanggal_mulai')->get();
        $hariIni     = now()->toDateString();

        $periodeId = $request->query('periode')
            ?: ($periodeList->first(fn ($p) => $p->tanggal_mulai <= $hariIni && $p->tanggal_selesai >= $hariIni)?->id
                ?? $periodeList->first()?->id);

        $data = DB::table('riwayat_pelanggaran as rp')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->join('periode_poin as p', 'p.id', '=', 'rp.periode_poin_id')
            ->where('rp.periode_poin_id', $periodeId)
            ->when($cari, fn ($q) => $q->where('s.nama_siswa', 'like', "%{$cari}%"))
            ->groupBy('rp.siswa_id', 'rp.periode_poin_id', 's.nama_siswa', 's.nis', 'p.nama_periode')
            ->select('rp.siswa_id', 'rp.periode_poin_id', 's.nama_siswa', 's.nis', 'p.nama_periode')
            ->selectRaw('SUM(rp.poin_diberikan) as total_poin, COUNT(*) as jumlah')
            ->selectSub(function ($q) {
                $q->from('riwayat_kelas_siswa as rk')
                    ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
                    ->whereColumn('rk.siswa_id', 'rp.siswa_id')
                    ->orderByDesc('rk.tanggal_mulai')
                    ->limit(1)
                    ->select('k.nama_kelas');
            }, 'nama_kelas')
            ->orderByDesc('total_poin')
            ->orderBy('s.nama_siswa')
            ->paginate(15)
            ->withQueryString();

        $data->getCollection()->transform(function ($row) {
            $row->aturan = RekomendasiKonsekuensi::aturan($row->periode_poin_id, (int) $row->total_poin);
            $row->ditetapkan = DB::table('detail_tindak_lanjut as d')
                ->join('riwayat_pelanggaran as r', 'r.id', '=', 'd.riwayat_pelanggaran_id')
                ->where('r.siswa_id', $row->siswa_id)
                ->where('r.periode_poin_id', $row->periode_poin_id)
                ->count();

            return $row;
        });

        return view('kesiswaan.poin.index', compact('data', 'cari', 'periodeList', 'periodeId'));
    }

    public function show(int $siswaId, int $periodeId)
    {
        $siswa   = DB::table('siswa')->where('id', $siswaId)->first();
        $periode = DB::table('periode_poin')->where('id', $periodeId)->first();
        abort_unless($siswa && $periode, 404);

        $kelas = DB::table('riwayat_kelas_siswa as rk')
            ->join('kelas as k', 'k.id', '=', 'rk.kelas_id')
            ->where('rk.siswa_id', $siswaId)
            ->orderByDesc('rk.tanggal_mulai')
            ->value('k.nama_kelas');

        $k = $this->konteks($siswaId, $periodeId);

        $tindakLanjut = DB::table('detail_tindak_lanjut as d')
            ->join('riwayat_pelanggaran as rp', 'rp.id', '=', 'd.riwayat_pelanggaran_id')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->join('konsekuensi as ks', 'ks.id', '=', 'd.konsekuensi_id')
            ->join('users as u', 'u.id', '=', 'd.petugas_id')
            ->where('rp.siswa_id', $siswaId)
            ->where('rp.periode_poin_id', $periodeId)
            ->orderByDesc('d.tanggal_tindak_lanjut')
            ->get([
                'd.id', 'd.status', 'd.tanggal_tindak_lanjut', 'd.catatan',
                'ks.nama_konsekuensi', 'ks.tingkat', 'u.name as petugas', 'j.nama_pelanggaran',
            ]);

        $adaBerat = $tindakLanjut->contains(
            fn ($t) => str_contains(strtolower($t->tingkat ?? ''), 'berat')
        );

        return view('kesiswaan.poin.show', [
            'siswa'        => $siswa,
            'periode'      => $periode,
            'kelas'        => $kelas,
            'pelanggaran'  => $k['pelanggaran'],
            'total'        => $k['total'],
            'aturan'       => $k['aturan'],
            'rekomendasi'  => $k['rekomendasi'],
            'dasar'        => $k['dasar'],
            'tindakLanjut' => $tindakLanjut,
            'adaBerat'     => $adaBerat,
        ]);
    }

    public function tetapkan(Request $request, int $siswaId, int $periodeId)
    {
        $data = $request->validate([
            'konsekuensi_id'   => ['required', 'array', 'min:1'],
            'konsekuensi_id.*' => ['integer', 'distinct'],
            'catatan'          => ['nullable', 'string', 'max:500'],
        ], [
            'konsekuensi_id.required' => 'Pilih minimal satu konsekuensi.',
            'konsekuensi_id.min'      => 'Pilih minimal satu konsekuensi.',
        ]);

        $k = $this->konteks($siswaId, $periodeId);

        if (! $k['dasar']) {
            return back()->withErrors(['aksi' => 'Semua pelanggaran sudah ditindaklanjuti.']);
        }

        // Hanya konsekuensi dari aturan yang cocok dengan poin saat ini
        $diizinkan = $k['rekomendasi']->pluck('id')->all();
        $ids       = array_map('intval', $data['konsekuensi_id']);

        if (array_diff($ids, $diizinkan)) {
            return back()->withInput()->withErrors([
                'aksi' => 'Ada konsekuensi yang tidak sesuai dengan total poin saat ini.',
            ]);
        }

        try {
            DB::transaction(function () use ($ids, $k, $data, $request) {
                $now = now();

                foreach ($ids as $konsekuensiId) {
                    DB::table('detail_tindak_lanjut')->insert([
                        'riwayat_pelanggaran_id' => $k['dasar']->id,
                        'konsekuensi_id'         => $konsekuensiId,
                        'petugas_id'             => $request->user()->id,
                        'catatan'                => $data['catatan'] ?? null,
                        'tanggal_tindak_lanjut'  => $now,
                        'status'                 => 'direncanakan',
                        'created_at'             => $now,
                        'updated_at'             => $now,
                    ]);
                }
            });
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors([
                'aksi' => 'Konsekuensi tersebut baru saja ditetapkan oleh petugas lain. Muat ulang halaman.',
            ]);
        }

        return redirect()->route('kesiswaan.poin.show', [$siswaId, $periodeId])
            ->with('success', 'Konsekuensi ditetapkan. Pelanggaran sampai saat ini dinyatakan selesai ditindaklanjuti.');
    }

    /**
     * Pelanggaran periode ini, status ditangani, total poin, aturan, dan rekomendasi.
     * Pelanggaran dianggap ditangani bila disetujui sebelum tindak lanjut terakhir dibuat.
     */
    private function konteks(int $siswaId, int $periodeId): array
    {
        $batas = DB::table('detail_tindak_lanjut as d')
            ->join('riwayat_pelanggaran as r', 'r.id', '=', 'd.riwayat_pelanggaran_id')
            ->where('r.siswa_id', $siswaId)
            ->where('r.periode_poin_id', $periodeId)
            ->max('d.created_at');

        $pelanggaran = DB::table('riwayat_pelanggaran as rp')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->where('rp.siswa_id', $siswaId)
            ->where('rp.periode_poin_id', $periodeId)
            ->orderByDesc('rp.waktu_kejadian')
            ->orderByDesc('rp.id')
            ->get([
                'rp.id', 'rp.laporan_pelanggaran_id', 'rp.poin_diberikan',
                'rp.waktu_kejadian', 'rp.waktu_disetujui', 'j.nama_pelanggaran',
            ]);

        $pelanggaran->each(function ($p) use ($batas) {
            $p->ditangani = $batas !== null && $p->waktu_disetujui <= $batas;
        });

        $total       = (int) $pelanggaran->sum('poin_diberikan');
        $aturan      = RekomendasiKonsekuensi::aturan($periodeId, $total);
        $rekomendasi = $aturan ? RekomendasiKonsekuensi::konsekuensi($aturan->id) : collect();

        return [
            'pelanggaran' => $pelanggaran,
            'total'       => $total,
            'aturan'      => $aturan,
            'rekomendasi' => $rekomendasi,
            'dasar'       => $pelanggaran->firstWhere('ditangani', false),
        ];
    }
}