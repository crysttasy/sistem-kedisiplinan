@extends('layouts.app')

@section('title', 'Laporan Masuk')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Laporan Masuk')
@section('subheading', 'Laporan dari OSIS dan Guru Mata Pelajaran langsung tercatat. Periksa bukti dan pantau di sini.')

@section('content')
<section class="section">
    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama atau NIS siswa..." autocomplete="off">
        <select name="status" class="form-control">
            <option value="">Semua status</option>
            <option value="{{ \App\Models\LaporanPelanggaran::DISETUJUI }}" @selected($status === \App\Models\LaporanPelanggaran::DISETUJUI)>Tercatat</option>
            <option value="{{ \App\Models\LaporanPelanggaran::DIBATALKAN }}" @selected($status === \App\Models\LaporanPelanggaran::DIBATALKAN)>Dikoreksi</option>
        </select>
        <button class="btn-secondary btn-ikon" type="submit"><x-ikon name="filter" :size="16" /> Terapkan</button>
    </form>

    <div class="panel">
        @if ($laporan->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="inbox" :size="30" /></div>
                <h3>Tidak Ada Laporan</h3>
                <p>Laporan yang masuk dari OSIS dan Guru Mata Pelajaran akan tampil di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Dilaporkan</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Pelapor</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporan as $l)
                            <tr>
                                <td>{{ $l->waktu_dilaporkan->translatedFormat('d M Y H:i') }}</td>
                                <td>{{ $l->siswa->nama_siswa }}</td>
                                <td>{{ $kelasMap[$l->riwayat_kelas_siswa_id] ?? '-' }}</td>
                                <td>{{ $l->jenis->nama_pelanggaran }}</td>
                                <td>{{ $l->pelapor->name }}<br><small>{{ $l->peran_pelapor }}</small></td>
                                <td><span class="chip-ikon"><x-ikon name="image" :size="14" /> {{ $l->bukti_count }}</span></td>
                                <td><span class="badge badge-{{ $l->status }}">{{ $l->statusLabel() }}</span></td>
                                <td><a href="{{ route('kesiswaan.laporan.show', $l) }}" class="link-ikon"><x-ikon name="eye" :size="16" /> Lihat</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $laporan->links('pagination::default') }}
</section>
@endsection
