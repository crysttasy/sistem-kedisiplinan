<?php

namespace App\Http\Controllers;

use App\Support\CatatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TindakLanjutController extends Controller
{
    public const LABEL = [
        'direncanakan' => 'Direncanakan',
        'berlangsung'  => 'Dalam Tindak Lanjut',
        'selesai'      => 'Selesai',
    ];

    public function index(Request $request)
    {
        $status = $request->query('status', 'semua');
        $cari   = trim((string) $request->query('cari'));

        $data = DB::table('detail_tindak_lanjut as d')
            ->join('riwayat_pelanggaran as rp', 'rp.id', '=', 'd.riwayat_pelanggaran_id')
            ->join('siswa as s', 's.id', '=', 'rp.siswa_id')
            ->join('jenis_pelanggaran as j', 'j.id', '=', 'rp.jenis_pelanggaran_id')
            ->join('konsekuensi as k', 'k.id', '=', 'd.konsekuensi_id')
            ->join('users as u', 'u.id', '=', 'd.petugas_id')
            ->when($status !== 'semua', fn ($q) => $q->where('d.status', $status))
            ->when($cari, fn ($q) => $q->where('s.nama_siswa', 'like', "%{$cari}%"))
            ->orderByRaw("FIELD(d.status, 'berlangsung', 'direncanakan', 'selesai')")
            ->orderByDesc('d.tanggal_tindak_lanjut')
            ->select([
                'd.id', 'd.status', 'd.tanggal_tindak_lanjut', 'd.catatan',
                'd.tanggal_penyelesaian', 'd.hasil_tindak_lanjut',
                'rp.siswa_id', 'rp.periode_poin_id',
                's.nama_siswa', 'k.nama_konsekuensi', 'j.nama_pelanggaran', 'u.name as petugas',
            ])
            ->paginate(15)
            ->withQueryString();

        return view('kesiswaan.tindaklanjut.index', [
            'data' => $data, 'status' => $status, 'cari' => $cari, 'label' => self::LABEL,
        ]);
    }

    public function ubahStatus(Request $request, int $tindakLanjut)
    {
        $data = $request->validate([
            'status'              => ['required', 'in:berlangsung,selesai'],
            'hasil_tindak_lanjut' => ['required_if:status,selesai', 'nullable', 'string', 'min:5', 'max:1000'],
        ], [
            'hasil_tindak_lanjut.required_if' => 'Hasil tindak lanjut wajib diisi saat menyelesaikan.',
            'hasil_tindak_lanjut.min'         => 'Hasil tindak lanjut minimal 5 karakter.',
        ]);

        $error = DB::transaction(function () use ($tindakLanjut, $data) {
            $row = DB::table('detail_tindak_lanjut')->where('id', $tindakLanjut)->lockForUpdate()->first();

            if (! $row) {
                abort(404);
            }
            if ($row->status === 'selesai') {
                return 'Tindak lanjut ini sudah selesai dan tidak dapat diubah.';
            }
            if ($row->status === $data['status']) {
                return 'Status sudah ' . self::LABEL[$row->status] . '.';
            }

            $selesai = $data['status'] === 'selesai';

            DB::table('detail_tindak_lanjut')->where('id', $row->id)->update([
                'status'               => $data['status'],
                'hasil_tindak_lanjut'  => $data['hasil_tindak_lanjut'] ?? $row->hasil_tindak_lanjut,
                'tanggal_penyelesaian' => $selesai ? now() : null,
                'updated_at'           => now(),
            ]);

            return null;
        });

        if ($error) {
            return back()->withErrors(['aksi' => $error]);
        }

        CatatAktivitas::catat('Status tindak lanjut diubah', 'Tindak lanjut #' . $tindakLanjut . ' menjadi ' . $data['status'] . '.');

        return redirect()->route('kesiswaan.tindaklanjut.index')
            ->with('success', 'Status tindak lanjut diperbarui.');
    }
}