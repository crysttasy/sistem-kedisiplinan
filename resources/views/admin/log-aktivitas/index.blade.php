@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('role', 'Admin')
@section('heading', 'Log Aktivitas')
@section('subheading', 'Jejak lengkap kegiatan di sistem: login, laporan, surat, tambah/ubah/hapus data, dan cetak. Halaman ini hanya untuk dibaca.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Aktivitas</h2>
        <a href="{{ route('admin.log-aktivitas.cetak', request()->query()) }}" target="_blank" class="btn-secondary">Cetak / PDF</a>
    </div>

    <form method="GET" class="filter-bar">
        <select name="pengguna" class="form-control">
            <option value="0">Semua pengguna</option>
            @foreach ($penggunaList as $u)
                <option value="{{ $u->id }}" @selected($userId === (int) $u->id)>{{ $u->name }} ({{ $u->username }})</option>
            @endforeach
        </select>
        <select name="jenis" class="form-control">
            <option value="">Semua aktivitas</option>
            @foreach ($jenisList as $kunci => $j)
                <option value="{{ $kunci }}" @selected($aktivitas === $kunci)>{{ $j[0] }}</option>
            @endforeach
        </select>
        <input type="date" name="dari" value="{{ $dari }}" class="form-control" title="Dari tanggal">
        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control" title="Sampai tanggal">
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="list" :size="30" /></div>
                <h3>Belum Ada Aktivitas</h3>
                <p>Aktivitas yang terjadi setelah fitur ini aktif akan tercatat di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th><th>Keterangan</th><th>IP</th><th>Perangkat</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $l)
                            @php
                                $merah = in_array($l->aktivitas, ['Login gagal', 'Laporan ditolak', 'Laporan dibatalkan'], true)
                                    || str_starts_with($l->aktivitas, 'Hapus');
                            @endphp
                            <tr>
                                <td style="white-space:nowrap;">{{ \Carbon\Carbon::parse($l->waktu_aktivitas)->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $l->nama_pengguna ? $l->nama_pengguna . ' (' . $l->username . ')' : '-' }}</td>
                                <td><span class="badge {{ $merah ? 'badge-dibatalkan' : 'badge-disetujui' }}">{{ $l->aktivitas }}</span></td>
                                <td>{{ $l->deskripsi ?: '-' }}</td>
                                <td>{{ $l->ip_address ?: '-' }}</td>
                                <td title="{{ $l->user_agent }}">{{ \Illuminate\Support\Str::limit($l->user_agent ?: '-', 40) }}</td>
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