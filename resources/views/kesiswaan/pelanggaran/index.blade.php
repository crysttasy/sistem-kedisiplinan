@extends('layouts.app')

@section('title', 'Data Pelanggaran')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Data Pelanggaran')
@section('subheading', 'Catatan pelanggaran resmi dari laporan yang disetujui.')

@section('content')
<section class="section">
    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama siswa...">
        <select name="periode" class="form-control">
            <option value="">Semua periode</option>
            @foreach ($periodeList as $p)
                <option value="{{ $p->id }}" @selected($periode == $p->id)>{{ $p->nama_periode }}</option>
            @endforeach
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="file" :size="20" /></div>
                <h3>Belum Ada Data Pelanggaran</h3>
                <p>Pelanggaran resmi muncul di sini setelah laporan disetujui.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu Kejadian</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Pelanggaran</th>
                            <th>Poin</th>
                            <th>Periode</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $d)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($d->waktu_kejadian)->translatedFormat('d M Y H:i') }}</td>
                                <td>{{ $d->nama_siswa }}</td>
                                <td>{{ $d->nama_kelas }}</td>
                                <td>{{ $d->nama_pelanggaran }}</td>
                                <td><strong>{{ $d->poin_diberikan }}</strong></td>
                                <td>{{ $d->nama_periode }}</td>
                                <td><a href="{{ route('kesiswaan.laporan.show', $d->laporan_pelanggaran_id) }}">Laporan</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $data->links('pagination::default') }}
</section>
@endsection