@extends('layouts.app')

@section('title', 'Struktur OSIS')
@section('role', 'Admin')
@section('heading', 'Struktur OSIS')
@section('subheading', 'Kelola anggota OSIS per periode. Anggota aktif mendapat saran role OSIS di menu Akun dan Role.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Anggota OSIS</h2>
        <a href="{{ route('admin.anggota-osis.create') }}" class="btn-solid">+ Tambah Anggota</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama atau NIS..." autocomplete="off">
        <select name="periode" class="form-control">
            <option value="0" @selected($periodeId === 0)>Semua periode</option>
            @foreach ($periodeList as $p)
                <option value="{{ $p->id }}" @selected($periodeId === (int) $p->id)>{{ $p->nama_periode }}</option>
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
                <div class="empty-state-icon"><x-ikon name="users" :size="30" /></div>
                <h3>Tidak Ada Anggota OSIS</h3>
                <p>Belum ada anggota yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>NIS</th><th>Periode</th><th>Jabatan</th><th>Seksi/Bidang</th><th>Mulai</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $a)
                            <tr>
                                <td>{{ $a->nama_siswa }}</td>
                                <td>{{ $a->nis }}</td>
                                <td>{{ $a->nama_periode }}</td>
                                <td>{{ $a->nama_jabatan ?: '-' }}</td>
                                <td>{{ $a->nama_bidang ?: '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($a->tanggal_mulai)->translatedFormat('d M Y') }}</td>
                                <td><span class="badge {{ $a->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($a->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.anggota-osis.edit', $a->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.anggota-osis.destroy', $a->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus {{ e($a->nama_siswa) }} dari OSIS {{ e($a->nama_periode) }}?');">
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