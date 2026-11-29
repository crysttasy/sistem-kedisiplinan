@extends('layouts.app')

@section('title', 'Riwayat Konfigurasi')
@section('role', 'Admin')
@section('heading', 'Riwayat Konfigurasi')
@section('subheading', 'Semua tambah, ubah, dan hapus data yang dilakukan oleh semua role, lengkap dengan nilai sebelum dan sesudah. Halaman ini hanya untuk dibaca.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Perubahan</h2>
        <a href="{{ route('admin.riwayat-konfigurasi.cetak', request()->query()) }}" target="_blank" class="btn-secondary">Cetak / PDF</a>
    </div>

    <form method="GET" class="filter-bar">
        <select name="kode" class="form-control">
            <option value="">Semua data</option>
            @foreach ($konfigurasi as $k => $label)
                <option value="{{ $k }}" @selected($kode === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="jenis" class="form-control">
            <option value="">Semua jenis perubahan</option>
            @foreach ($jenisList as $k => $label)
                <option value="{{ $k }}" @selected($jenis === $k)>{{ $label }}</option>
            @endforeach
        </select>
        <input type="date" name="dari" value="{{ $dari }}" class="form-control" title="Dari tanggal">
        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control" title="Sampai tanggal">
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="history" :size="30" /></div>
                <h3>Belum Ada Riwayat</h3>
                <p>Perubahan aturan kedisiplinan yang dilakukan mulai sekarang akan tercatat di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Waktu</th><th>Pengguna</th><th>Data</th><th>Jenis</th><th>Rincian</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $r)
                            <tr>
                                <td style="white-space:nowrap;">{{ \Carbon\Carbon::parse($r->waktu_perubahan)->format('d/m/Y H:i') }}</td>
                                <td>{{ $r->pembuat ?: '-' }}</td>
                                <td>{{ $r->label }}</td>
                                <td><span class="badge {{ $r->jenis_perubahan === 'hapus' ? 'badge-dibatalkan' : 'badge-disetujui' }}">{{ $r->jenis_nama }}</span></td>
                                <td>
                                    @if (count($r->rincian))
                                        <details>
                                            <summary>{{ count($r->rincian) }} kolom</summary>
                                            <table class="data-table" style="margin-top:8px;">
                                                <thead><tr><th>Kolom</th><th>Sebelum</th><th>Sesudah</th></tr></thead>
                                                <tbody>
                                                    @foreach ($r->rincian as $c)
                                                        <tr>
                                                            <td>{{ $c['kolom'] }}</td>
                                                            <td style="white-space:pre-wrap;word-break:break-word;">{{ $c['sebelum'] !== null && $c['sebelum'] !== '' ? $c['sebelum'] : '-' }}</td>
                                                            <td style="white-space:pre-wrap;word-break:break-word;">{{ $c['sesudah'] !== null && $c['sesudah'] !== '' ? $c['sesudah'] : '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </details>
                                    @else
                                        {{ $r->keterangan ?: '-' }}
                                    @endif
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