@extends('layouts.app')

@section('title', 'Jadwal Piket Guru')
@section('role', 'Admin')
@section('heading', 'Jadwal Piket Guru')
@section('subheading', 'Atur guru yang bertugas piket pada tanggal tertentu.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Jadwal Piket</h2>
        <a href="{{ route('admin.piket-guru.create') }}" class="btn-solid">+ Tambah Jadwal</a>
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
                <div class="empty-state-icon"><x-ikon name="clock" :size="30" /></div>
                <h3>Tidak Ada Jadwal Piket</h3>
                <p>Belum ada jadwal yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Tanggal</th><th>Hari</th><th>Guru Piket</th><th>Tahun Ajaran</th><th>Keterangan</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $j)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($j->tanggal_piket)->translatedFormat('d M Y') }}</td>
                                <td>{{ $j->nama_hari ?: '-' }}</td>
                                <td>{{ implode('; ', $guruPerJadwal[$j->id] ?? []) ?: '-' }}</td>
                                <td>{{ $j->nama_tahun_ajaran }}</td>
                                <td>{{ $j->keterangan ?: '-' }}</td>
                                <td><span class="badge {{ $j->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($j->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.piket-guru.edit', $j->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.piket-guru.destroy', $j->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus jadwal piket tanggal {{ \Carbon\Carbon::parse($j->tanggal_piket)->format('d/m/Y') }}?');">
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