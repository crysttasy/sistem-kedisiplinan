@extends('layouts.app')

@section('title', 'Master Konsekuensi')
@section('role', 'Admin')
@section('heading', 'Master Konsekuensi')
@section('subheading', 'Daftar sanksi atau tindakan yang bisa dikaitkan dengan rentang poin.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Konsekuensi</h2>
        <a href="{{ route('admin.konsekuensi.create') }}" class="btn-solid">+ Tambah Konsekuensi</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari kode atau nama..." autocomplete="off">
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
                <div class="empty-state-icon"><x-ikon name="gavel" :size="30" /></div>
                <h3>Belum Ada Konsekuensi</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Nama Konsekuensi</th><th>Tingkat</th><th>Deskripsi</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $k)
                            <tr>
                                <td>{{ $k->kode_konsekuensi }}</td>
                                <td>{{ $k->nama_konsekuensi }}</td>
                                <td>{{ $k->tingkat ?: '-' }}</td>
                                <td>{{ $k->deskripsi ?: '-' }}</td>
                                <td><span class="badge {{ $k->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($k->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.konsekuensi.edit', $k->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.konsekuensi.destroy', $k->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus konsekuensi {{ e($k->nama_konsekuensi) }}?');">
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