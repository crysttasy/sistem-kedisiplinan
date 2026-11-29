<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CatatAktivitas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogAktivitasController extends Controller
{
    /** Pilihan jenis aktivitas => awalan teks aktivitas. */
    private const JENIS = [
        'login'   => ['Login & logout', ['Login', 'Logout']],
        'halaman' => ['Membuka halaman', ['Membuka']],
        'tambah'  => ['Menambah data', ['Tambah']],
        'ubah'    => ['Mengubah data', ['Ubah']],
        'hapus'   => ['Menghapus data', ['Hapus']],
        'cetak'   => ['Mencetak', ['Cetak']],
    ];

    public function index(Request $request)
    {
        [$q, $f] = $this->query($request);

        return view('admin.log-aktivitas.index', [
            'data'          => $q->paginate(20)->withQueryString(),
            'penggunaList'  => DB::table('users')
                ->whereIn('id', DB::table('log_aktivitas')->whereNotNull('user_id')->select('user_id'))
                ->orderBy('name')
                ->get(['id', 'name', 'username']),
            'jenisList'     => self::JENIS,
        ] + $f);
    }

    public function cetak(Request $request)
    {
        [$q, $f] = $this->query($request);

        $batas = 1000;
        $rows  = $q->limit($batas)->get();

        $filter = [];
        if ($f['userId']) {
            $u = DB::table('users')->where('id', $f['userId'])->first(['name']);
            if ($u) {
                $filter[] = 'Pengguna: ' . $u->name;
            }
        }
        if (isset(self::JENIS[$f['aktivitas']])) {
            $filter[] = 'Jenis: ' . self::JENIS[$f['aktivitas']][0];
        }
        if ($f['dari']) {
            $filter[] = 'Dari: ' . Carbon::parse($f['dari'])->format('d/m/Y');
        }
        if ($f['sampai']) {
            $filter[] = 'Sampai: ' . Carbon::parse($f['sampai'])->format('d/m/Y');
        }

        $baris = $rows->map(fn ($l) => [
            Carbon::parse($l->waktu_aktivitas)->format('d/m/Y H:i:s'),
            $l->nama_pengguna ? $l->nama_pengguna . ' (' . $l->username . ')' : '-',
            $l->aktivitas,
            $l->deskripsi ?: '-',
            $l->ip_address ?: '-',
        ])->all();

        CatatAktivitas::catat('Cetak Log Aktivitas', $filter ? implode(', ', $filter) : 'Semua aktivitas');

        return view('admin.cetak-tabel', [
            'judul'    => 'Log Aktivitas Sistem',
            'filter'   => implode(' | ', $filter),
            'sekolah'  => DB::table('identitas_sekolah')->orderBy('id')->first(['nama_sekolah', 'alamat']),
            'kolom'    => ['Waktu', 'Pengguna', 'Aktivitas', 'Keterangan', 'IP'],
            'baris'    => $baris,
            'pencetak' => Auth::user()->name ?? '-',
            'dicetak'  => now()->format('d/m/Y H:i'),
            'catatan'  => count($baris) >= $batas ? "Menampilkan {$batas} data terbaru." : null,
        ]);
    }

    private function query(Request $request): array
    {
        $userId    = (int) $request->query('pengguna');
        $aktivitas = (string) $request->query('jenis');
        $dari      = $this->tanggal($request->query('dari'));
        $sampai    = $this->tanggal($request->query('sampai'));

        $q = DB::table('log_aktivitas as l')
            ->leftJoin('users as u', 'u.id', '=', 'l.user_id')
            ->when($userId, fn ($w) => $w->where('l.user_id', $userId))
            ->when(isset(self::JENIS[$aktivitas]), fn ($w) => $w->where(function ($x) use ($aktivitas) {
                foreach (self::JENIS[$aktivitas][1] as $awalan) {
                    $x->orWhere('l.aktivitas', 'like', $awalan . '%');
                }
            }))
            ->when($dari, fn ($w) => $w->whereDate('l.waktu_aktivitas', '>=', $dari))
            ->when($sampai, fn ($w) => $w->whereDate('l.waktu_aktivitas', '<=', $sampai))
            ->orderByDesc('l.waktu_aktivitas')
            ->orderByDesc('l.id')
            ->select(['l.*', 'u.name as nama_pengguna', 'u.username']);

        return [$q, compact('userId', 'aktivitas', 'dari', 'sampai')];
    }

    private function tanggal($v): ?string
    {
        return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
    }
}