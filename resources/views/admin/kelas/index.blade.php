@extends('layouts.app')

@section('title', 'Data Kelas')
@section('role', 'Admin')
@section('heading', 'Data Kelas')
@section('subheading', 'Kelola daftar kelas. Wali kelas ditentukan dari menu Penugasan Wali Kelas.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Kelas</h2>
        <a href="{{ route('admin.kelas.create') }}" class="btn-solid">+ Tambah Kelas</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama kelas..." autocomplete="off">
        <select name="tingkat" class="form-control">
            <option value="">Semua tingkat</option>
            @foreach ($tingkatList as $t)
                <option value="{{ $t }}" @selected($tingkat === $t)>{{ $t }}</option>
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
        @if ($kelas->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="class" :size="30" /></div>
                <h3>Tidak Ada Data Kelas</h3>
                <p>Tidak ada kelas yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama Kelas</th><th>Tingkat</th><th>Angkatan</th><th>Keterangan</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($kelas as $k)
                            <tr>
                                <td>{{ $k->nama_kelas }}</td>
                                <td>{{ $k->tingkat }}</td>
                                <td>{{ $k->nomor_angkatan ? 'Angkatan ' . $k->nomor_angkatan . ' (' . $k->tahun_masuk . ')' : '-' }}</td>
                                <td>{{ $k->keterangan ?: '-' }}</td>
                                <td><span class="badge {{ $k->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($k->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.kelas.edit', $k->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.kelas.destroy', $k->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus kelas {{ e($k->nama_kelas) }}?');">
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

    {{ $kelas->links('pagination::default') }}
</section>
@endsection