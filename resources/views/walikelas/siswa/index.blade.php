@extends('layouts.app')

@section('title', 'Data Siswa Kelas')
@section('role', 'Wali Kelas')
@section('heading', 'Data Siswa Kelas')
@section('subheading', 'Siswa di kelas perwalian Anda beserta poin periode berjalan.')

@section('content')
<section class="section">
    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama siswa..." autocomplete="off">
    </form>

    <div class="panel">
        @if ($siswa->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">&#9636;</div>
                <h3>Tidak Ada Siswa</h3>
                <p>{{ $cari ? 'Tidak ada siswa yang cocok dengan pencarian.' : 'Anda belum memiliki penugasan wali kelas yang aktif.' }}</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>NIS</th><th>Kelas</th><th>Pelanggaran</th><th>Total Poin</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $s)
                            <tr>
                                <td>{{ $s->nama_siswa }}</td>
                                <td>{{ $s->nis }}</td>
                                <td>{{ $s->nama_kelas }}</td>
                                <td>{{ $poin[$s->id]->jumlah ?? 0 }}</td>
                                <td>{{ $poin[$s->id]->total_poin ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>

@include('partials.live-search')
@endsection