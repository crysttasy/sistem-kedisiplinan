@extends('layouts.app')

@section('title', 'Data Guru')
@section('role', 'Admin')
@section('heading', 'Data Guru')
@section('subheading', 'Kelola data guru. Akun login dibuat dari menu Akun dan Role.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Guru</h2>
        <a href="{{ route('admin.guru.create') }}" class="btn-solid">+ Tambah Guru</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama, NIP, atau email..." autocomplete="off">
        <select name="status" class="form-control">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($guru->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="user" :size="30" /></div>
                <h3>Tidak Ada Data Guru</h3>
                <p>Tidak ada guru yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama Lengkap</th><th>NIP</th><th>Email</th><th>Telepon</th><th>Akun</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($guru as $g)
                            <tr>
                                <td>{{ \App\Support\FormatNama::guru($g) }}</td>
                                <td>{{ \App\Support\FormatNama::nip($g->nip) }}</td>
                                <td>{{ $g->email ?: '-' }}</td>
                                <td>{{ $g->nomor_telepon ?: '-' }}</td>
                                <td>{{ $g->user_id ? 'Sudah punya akun' : 'Belum dibuat' }}</td>
                                <td><span class="badge {{ $g->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($g->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.guru.edit', $g->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.guru.destroy', $g->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus data guru {{ e(\App\Support\FormatNama::guru($g)) }}?');">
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

    {{ $guru->links('pagination::default') }}
</section>
@endsection