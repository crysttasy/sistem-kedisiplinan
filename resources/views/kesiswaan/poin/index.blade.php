@extends('layouts.app')

@section('title', 'Poin Siswa')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Poin Siswa')
@section('subheading', 'Akumulasi poin per siswa dan rekomendasi konsekuensi.')

@section('content')
<section class="section">
    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama siswa...">
        <select name="periode" class="form-control">
            @foreach ($periodeList as $p)
                <option value="{{ $p->id }}" @selected($periodeId == $p->id)>{{ $p->nama_periode }}</option>
            @endforeach
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="chart" :size="20" /></div>
                <h3>Belum Ada Poin</h3>
                <p>Poin muncul di sini setelah ada laporan yang disetujui pada periode ini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Pelanggaran</th>
                            <th>Total Poin</th>
                            <th>Rekomendasi Sistem</th>
                            <th>Keputusan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $d)
                            <tr>
                                <td>{{ $d->nama_siswa }}<br><small>{{ $d->nis }}</small></td>
                                <td>{{ $d->nama_kelas ?? '-' }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td><strong>{{ $d->total_poin }}</strong></td>
                                <td>
                                    @if ($d->aturan)
                                        <span class="badge badge-rekomendasi">{{ $d->aturan->nama_aturan }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $d->ditetapkan > 0 ? $d->ditetapkan . ' konsekuensi' : 'Belum ada' }}</td>
                                <td><a href="{{ route('kesiswaan.poin.show', [$d->siswa_id, $d->periode_poin_id]) }}">Detail</a></td>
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