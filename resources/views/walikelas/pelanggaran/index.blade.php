@extends('layouts.app')

@section('title', 'Riwayat Pelanggaran')
@section('role', 'Wali Kelas')
@section('heading', 'Riwayat Pelanggaran')
@section('subheading', 'Pelanggaran resmi siswa di kelas perwalian Anda.')

@section('content')
<section class="section">
    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama siswa..." autocomplete="off">
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">&#9719;</div>
                <h3>Belum Ada Pelanggaran</h3>
                <p>Pelanggaran yang sudah disetujui Kesiswaan akan tampil di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Waktu Kejadian</th><th>Siswa</th><th>Pelanggaran</th><th>Poin</th><th>Keterangan</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $r)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($r->waktu_kejadian)->translatedFormat('d M Y H:i') }}</td>
                                <td>{{ $r->nama_siswa }}</td>
                                <td>{{ $r->nama_pelanggaran }}</td>
                                <td>{{ $r->poin_diberikan }}</td>
                                <td>{{ $r->keterangan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $data->links('pagination::default') }}
</section>

@include('partials.live-search')
@endsection