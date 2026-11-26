@extends('layouts.app')

@section('title', 'Laporan Masuk')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Laporan Masuk')
@section('subheading', 'Periksa laporan dari OSIS dan Guru Mata Pelajaran.')

@section('content')
<section class="section">
    <div class="panel">
        @if ($laporan->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">&#10003;</div>
                <h3>Tidak Ada Laporan</h3>
                <p>Semua laporan sudah diperiksa.</p>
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
                                <td><a href="{{ route('kesiswaan.laporan.show', $l) }}">Periksa</a></td>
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
