@extends('layouts.app')

@section('title', 'Jenis Surat')
@section('role', 'Admin')
@section('heading', 'Jenis Surat')
@section('subheading', 'Kelompok surat yang bisa dibuat Kesiswaan. Setiap jenis punya template sendiri.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Jenis Surat</h2>
        <a href="{{ route('admin.jenis-surat.create') }}" class="btn-solid">+ Tambah Jenis Surat</a>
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
                <div class="empty-state-icon"><x-ikon name="file" :size="30" /></div>
                <h3>Belum Ada Jenis Surat</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Nama Jenis Surat</th><th>Deskripsi</th><th>Template</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $j)
                            <tr>
                                <td>{{ $j->kode_surat }}</td>
                                <td>{{ $j->nama_jenis_surat }}</td>
                                <td>{{ $j->deskripsi ?: '-' }}</td>
                                <td>{{ $j->jumlah_template }} template</td>
                                <td><span class="badge {{ $j->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($j->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.jenis-surat.edit', $j->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.jenis-surat.destroy', $j->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus jenis surat {{ e($j->nama_jenis_surat) }}?');">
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