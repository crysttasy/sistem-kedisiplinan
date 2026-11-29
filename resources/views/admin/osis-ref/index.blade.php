@extends('layouts.app')

@section('title', $cfg['label'])
@section('role', 'Admin')
@section('heading', $cfg['label'])
@section('subheading', 'Kelola daftar ' . $cfg['item'] . ' yang bisa dipilih di menu Struktur OSIS.')

@php $kolom = $cfg['kolom']; @endphp

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar {{ $cfg['label'] }}</h2>
        <a href="{{ route('admin.osis-ref.create', ['jenis' => $jenis]) }}" class="btn-solid">+ Tambah</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama..." autocomplete="off">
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
                <div class="empty-state-icon"><x-ikon name="award" :size="30" /></div>
                <h3>Belum Ada Data</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Urutan</th><th>Nama</th><th>Deskripsi</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $r)
                            <tr>
                                <td>{{ $r->urutan }}</td>
                                <td>{{ $r->$kolom }}</td>
                                <td>{{ $r->deskripsi ?: '-' }}</td>
                                <td><span class="badge {{ $r->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($r->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.osis-ref.edit', ['jenis' => $jenis, 'id' => $r->id]) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.osis-ref.destroy', ['jenis' => $jenis, 'id' => $r->id]) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus {{ e($r->$kolom) }}?');">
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