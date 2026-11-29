@extends('layouts.app')

@section('title', 'Tahun Ajaran')
@section('role', 'Admin')
@section('heading', 'Tahun Ajaran')
@section('subheading', 'Kelola tahun ajaran. Hanya satu yang bisa aktif.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Tahun Ajaran</h2>
        <a href="{{ route('admin.tahun-ajaran.create') }}" class="btn-solid">+ Tambah Tahun Ajaran</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari tahun ajaran..." autocomplete="off">
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($tahun->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="calendar" :size="30" /></div>
                <h3>Tidak Ada Tahun Ajaran</h3>
                <p>Belum ada data yang cocok.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Tahun Ajaran</th><th>Mulai</th><th>Selesai</th><th>Keterangan</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($tahun as $t)
                            <tr>
                                <td>{{ $t->nama_tahun_ajaran }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_mulai)->translatedFormat('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_selesai)->translatedFormat('d M Y') }}</td>
                                <td>{{ $t->keterangan ?: '-' }}</td>
                                <td><span class="badge {{ $t->is_aktif ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ $t->is_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.tahun-ajaran.edit', $t->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.tahun-ajaran.destroy', $t->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus tahun ajaran {{ e($t->nama_tahun_ajaran) }}? Tindakan ini tidak bisa dibatalkan.');">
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

    {{ $tahun->links('pagination::default') }}
</section>
@endsection