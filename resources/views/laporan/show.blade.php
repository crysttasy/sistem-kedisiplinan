@extends('layouts.app')

@section('title', 'Detail Laporan')
@section('role', $peran)
@section('heading', 'Detail Laporan')
@section('subheading', 'Informasi lengkap dan riwayat status laporan.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Laporan #{{ $laporan->id }}</h2>
        <a href="{{ route('laporan.index') }}">&larr; Kembali</a>
    </div>

    <div class="panel">
        <div class="panel-body">
            <div class="detail-grid">
                <div><div class="detail-label">Status</div>
                    <div class="detail-value"><span class="badge badge-{{ $laporan->status }}">{{ $laporan->statusLabel() }}</span></div></div>
                <div><div class="detail-label">Siswa</div>
                    <div class="detail-value">{{ $laporan->siswa->nama_siswa }}</div></div>
                <div><div class="detail-label">Kelas saat kejadian</div>
                    <div class="detail-value">{{ $kelas ?? '-' }}</div></div>
                <div><div class="detail-label">Jenis pelanggaran</div>
                    <div class="detail-value">{{ $laporan->jenis->nama_pelanggaran }}</div></div>
                <div><div class="detail-label">Waktu kejadian</div>
                    <div class="detail-value">{{ $laporan->waktu_kejadian->translatedFormat('d F Y H:i') }}</div></div>
                <div><div class="detail-label">Lokasi</div>
                    <div class="detail-value">{{ $laporan->lokasi ?: '-' }}</div></div>
            </div>

            <div class="detail-label">Keterangan kejadian</div>
            <p class="detail-text">{{ $laporan->kronologi }}</p>

            @if ($laporan->status === \App\Models\LaporanPelanggaran::DIBATALKAN)
                <div class="detail-label">Alasan pembatalan</div>
                <p class="detail-text">{{ $laporan->alasan_pembatalan }}</p>
            @endif

            <div class="detail-label">Bukti</div>
            @if ($laporan->bukti->isEmpty())
                <p>Tidak ada bukti dilampirkan.</p>
            @else
                <ul class="file-list">
                    @foreach ($laporan->bukti as $b)
                        <li><a href="{{ route('laporan.bukti', $b) }}" target="_blank">{{ $b->nama_file }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>

<section class="section">
    <div class="section-heading"><h2>Riwayat Status</h2></div>
    <div class="panel"><div class="panel-body">
        <ul class="timeline">
            @foreach ($laporan->riwayatStatus as $r)
                <li>
                    <strong>{{ \App\Models\LaporanPelanggaran::LABEL[$r->status_baru] ?? $r->status_baru }}</strong>
                    <small>{{ $r->waktu_perubahan->translatedFormat('d F Y H:i') }}
                        @if ($r->user) &middot; {{ $r->user->name }} @endif</small>
                    @if ($r->keterangan) <div>{{ $r->keterangan }}</div> @endif
                </li>
            @endforeach
        </ul>
    </div></div>
</section>

@if ($laporan->bisaDibatalkan())
<section class="section">
    <div class="section-heading"><h2>Batalkan Laporan</h2></div>
    <form method="POST" action="{{ route('laporan.batalkan', $laporan) }}" class="form-card"
          onsubmit="return confirm('Batalkan laporan ini? Tindakan tidak dapat diurungkan.');">
        @csrf
        <div class="form-group">
            <label for="alasan_pembatalan">Alasan pembatalan</label>
            <textarea id="alasan_pembatalan" name="alasan_pembatalan" rows="3" class="form-control" required>{{ old('alasan_pembatalan') }}</textarea>
            <div class="form-hint">Laporan hanya dapat dibatalkan selama belum diperiksa Kesiswaan.</div>
            @error('alasan_pembatalan') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn-danger">Batalkan Laporan</button>
    </form>
</section>
@endif
@endsection