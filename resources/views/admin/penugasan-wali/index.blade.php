@extends('layouts.app')

@section('title', 'Penugasan Wali Kelas')
@section('role', 'Admin')
@section('heading', 'Penugasan Wali Kelas')
@section('subheading', 'Guru yang menjadi wali kelas pada tiap kelas per tahun ajaran.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Penugasan</h2>
        <a href="{{ route('admin.penugasan-wali.create') }}" class="btn-solid">+ Tambah Penugasan</a>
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
                <div class="empty-state-icon"><x-ikon name="users" :size="30" /></div>
                <h3>Belum Ada Penugasan</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kelas</th><th>Wali Kelas</th><th>Tahun Ajaran</th><th>Mulai</th><th>Selesai</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $w)
                            <tr>
                                <td>{{ $w->nama_kelas }}</td>
                                <td>{{ $namaGuru[$w->id] }}</td>
                                <td>{{ $w->nama_tahun_ajaran }}</td>
                                <td>{{ \Carbon\Carbon::parse($w->tanggal_mulai)->translatedFormat('d M Y') }}</td>
                                <td>{{ $w->tanggal_selesai ? \Carbon\Carbon::parse($w->tanggal_selesai)->translatedFormat('d M Y') : '-' }}</td>
                                <td><span class="badge {{ $w->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($w->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.penugasan-wali.edit', $w->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.penugasan-wali.destroy', $w->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus penugasan wali kelas {{ e($w->nama_kelas) }}?');">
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