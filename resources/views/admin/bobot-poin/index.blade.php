@extends('layouts.app')

@section('title', 'Bobot Poin')
@section('role', 'Admin')
@section('heading', 'Bobot Poin')
@section('subheading', 'Nilai poin tiap jenis pelanggaran beserta masa berlakunya. Untuk mengganti nilai, tambahkan bobot baru.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Bobot Poin</h2>
        <a href="{{ route('admin.bobot-poin.create', $jenisId ? ['jenis' => $jenisId] : []) }}" class="btn-solid">+ Tambah Bobot</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari kode atau nama..." autocomplete="off">
        <select name="jenis" class="form-control">
            <option value="0">Semua jenis</option>
            @foreach ($jenisList as $j)
                <option value="{{ $j->id }}" @selected($jenisId === (int) $j->id)>{{ $j->kode_pelanggaran }} - {{ $j->nama_pelanggaran }}</option>
            @endforeach
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">&#9678;</div>
                <h3>Belum Ada Bobot Poin</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kode</th><th>Pelanggaran</th><th>Poin</th><th>Berlaku Mulai</th><th>Berlaku Sampai</th><th>Keterangan</th><th>Dibuat Oleh</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $b)
                            @php
                                $berlaku = $b->tanggal_mulai_berlaku <= $hariIni
                                    && ($b->tanggal_selesai_berlaku === null || $b->tanggal_selesai_berlaku >= $hariIni);
                            @endphp
                            <tr>
                                <td>{{ $b->kode_pelanggaran }}</td>
                                <td>{{ $b->nama_pelanggaran }}</td>
                                <td>{{ $b->nilai_poin }}</td>
                                <td>{{ \Carbon\Carbon::parse($b->tanggal_mulai_berlaku)->translatedFormat('d M Y') }}</td>
                                <td>{{ $b->tanggal_selesai_berlaku ? \Carbon\Carbon::parse($b->tanggal_selesai_berlaku)->translatedFormat('d M Y') : '-' }}</td>
                                <td>{{ $b->keterangan ?: '-' }}</td>
                                <td>{{ $b->pembuat ?: '-' }}</td>
                                <td><span class="badge {{ $berlaku ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ $berlaku ? 'Berlaku' : 'Tidak berlaku' }}</span></td>
                                <td style="white-space:nowrap;">
                                    <form method="POST" action="{{ route('admin.bobot-poin.destroy', $b->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus bobot {{ e($b->kode_pelanggaran) }} ({{ $b->nilai_poin }} poin)?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:none;border:0;padding:0;color:#c0392b;cursor:pointer;font:inherit;">Hapus</button>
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