@extends('layouts.app')

@section('title', 'Laporan Saya')
@section('role', $peran)
@section('heading', 'Laporan Saya')
@section('subheading', 'Laporan yang pernah Anda kirim dan statusnya.')

@section('content')
<section class="section">
    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama siswa..." autocomplete="off">
        <select name="status" class="form-control">
            <option value="">Semua status</option>
            @foreach ([
                \App\Models\LaporanPelanggaran::MENUNGGU   => 'Menunggu pemeriksaan',
                \App\Models\LaporanPelanggaran::DISETUJUI  => 'Disetujui',
                \App\Models\LaporanPelanggaran::DITOLAK    => 'Ditolak',
                \App\Models\LaporanPelanggaran::DIBATALKAN => 'Dibatalkan',
            ] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($laporan->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">&#9636;</div>
                <h3>Belum Ada Laporan</h3>
                <p>Laporan yang Anda kirim akan tampil di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Dilaporkan</th><th>Siswa</th><th>Jenis Pelanggaran</th><th>Lokasi</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($laporan as $l)
                            <tr>
                                <td>{{ $l->waktu_dilaporkan->translatedFormat('d M Y H:i') }}</td>
                                <td>{{ $l->siswa->nama_siswa }}</td>
                                <td>{{ $l->jenis->nama_pelanggaran }}</td>
                                <td>{{ $l->lokasi ?: '-' }}</td>
                                <td><span class="badge badge-{{ $l->status }}">{{ ucfirst(str_replace('_', ' ', $l->status)) }}</span></td>
                                <td><a href="{{ route('laporan.show', $l) }}">Buka</a></td>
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
