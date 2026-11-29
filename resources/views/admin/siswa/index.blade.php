@extends('layouts.app')

@section('title', 'Data Siswa')
@section('role', 'Admin')
@section('heading', 'Data Siswa')
@section('subheading', 'Kelola data siswa. Akun login dibuat dari menu Akun dan Role.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Siswa</h2>
        <a href="{{ route('admin.siswa.create') }}" class="btn-solid">+ Tambah Siswa</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama, NIS, atau NISN..." autocomplete="off">
        <select name="status" class="form-control">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($siswa->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="users" :size="30" /></div>
                <h3>Tidak Ada Data Siswa</h3>
                <p>Tidak ada siswa yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>NIS</th><th>NISN</th><th>L/P</th><th>Telepon</th><th>Akun</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $s)
                            <tr>
                                <td>{{ $s->nama_siswa }}</td>
                                <td>{{ $s->nis }}</td>
                                <td>{{ $s->nisn ?: '-' }}</td>
                                <td>{{ $s->jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}</td>
                                <td>{{ $s->nomor_telepon ?: '-' }}</td>
                                <td>{{ $s->user_id ? 'Sudah punya akun' : 'Belum dibuat' }}</td>
                                <td><span class="badge {{ $s->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($s->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.siswa.edit', $s->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.siswa.destroy', $s->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus data siswa {{ e($s->nama_siswa) }}?');">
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

    {{ $siswa->links('pagination::default') }}
</section>
@endsection