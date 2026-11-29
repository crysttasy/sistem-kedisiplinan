@extends('layouts.app')

@section('title', 'Periode Poin')
@section('role', 'Admin')
@section('heading', 'Periode Poin')
@section('subheading', 'Periode penghitungan poin pelanggaran, misalnya per semester.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Periode Poin</h2>
        <a href="{{ route('admin.periode-poin.create') }}" class="btn-solid">+ Tambah Periode</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <select name="tahun" class="form-control">
            <option value="0" @selected($tahunId === 0)>Semua tahun ajaran</option>
            @foreach ($tahunList as $t)
                <option value="{{ $t->id }}" @selected($tahunId === (int) $t->id)>{{ $t->nama_tahun_ajaran }}</option>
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
                <div class="empty-state-icon"><x-ikon name="calendar" :size="30" /></div>
                <h3>Belum Ada Periode Poin</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Periode</th><th>Tahun Ajaran</th><th>Mulai</th><th>Selesai</th><th>Keterangan</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $p)
                            <tr>
                                <td>{{ $p->nama_periode }}</td>
                                <td>{{ $p->nama_tahun_ajaran }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y') }}</td>
                                <td>{{ $p->keterangan ?: '-' }}</td>
                                <td><span class="badge {{ $p->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($p->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.periode-poin.edit', $p->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.periode-poin.destroy', $p->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus periode {{ e($p->nama_periode) }}?');">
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