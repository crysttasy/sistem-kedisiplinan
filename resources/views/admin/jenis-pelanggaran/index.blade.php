@extends('layouts.app')

@section('title', 'Jenis Pelanggaran')
@section('role', 'Admin')
@section('heading', 'Jenis Pelanggaran')
@section('subheading', 'Kelola daftar pelanggaran yang bisa dilaporkan. Bobot poin diatur di menu terpisah.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Jenis Pelanggaran</h2>
        <a href="{{ route('admin.jenis-pelanggaran.create') }}" class="btn-solid">+ Tambah Jenis</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari kode atau nama..." autocomplete="off">
        <select name="kategori" class="form-control">
            <option value="0">Semua kategori</option>
            @foreach ($kategoriList as $k)
                <option value="{{ $k->id }}" @selected($kategoriId === (int) $k->id)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        <select name="status" class="form-control">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">&#9678;</div>
                <h3>Belum Ada Jenis Pelanggaran</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Nama Pelanggaran</th><th>Kategori</th><th>Tingkat</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $j)
                            <tr>
                                <td>{{ $j->kode_pelanggaran }}</td>
                                <td>{{ $j->nama_pelanggaran }}</td>
                                <td>{{ $j->nama_kategori }}</td>
                                <td>{{ $j->tingkat_pelanggaran ?: '-' }}</td>
                                <td><span class="badge {{ $j->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($j->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.jenis-pelanggaran.edit', $j->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.jenis-pelanggaran.destroy', $j->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus jenis pelanggaran {{ e($j->nama_pelanggaran) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:none;border:0;padding:0;margin-left:10px;color:#c0392b;cursor:pointer;font:inherit;">Hapus</button>
                                    </form>
                                </td>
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