@extends('layouts.app')

@section('title', 'Detail Laporan')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Detail Laporan')
@section('subheading', 'Periksa detail dan bukti. Poin sudah tercatat otomatis saat laporan dikirim.')

@section('content')

<section class="section">
    <div class="section-heading">
        <h2>Laporan #{{ $laporan->id }}</h2>
        <a href="{{ $kembali }}" class="link-ikon"><x-ikon name="back" :size="16" /> Kembali</a>
    </div>

    <div class="panel">
        <div class="panel-body">
            <div class="detail-grid">
                <div><div class="detail-label">Status</div>
                    <div class="detail-value"><span class="badge badge-{{ $laporan->status }}">{{ $laporan->statusLabel() }}</span></div></div>
                <div><div class="detail-label">Siswa</div>
                    <div class="detail-value">{{ $laporan->siswa->nama_siswa }} ({{ $laporan->siswa->nis }})</div></div>
                <div><div class="detail-label">Kelas saat kejadian</div>
                    <div class="detail-value">{{ $kelas ?? '-' }}</div></div>
                <div><div class="detail-label">Jenis pelanggaran</div>
                    <div class="detail-value">{{ $laporan->jenis->kode_pelanggaran }} - {{ $laporan->jenis->nama_pelanggaran }}</div></div>
                <div><div class="detail-label">Waktu kejadian</div>
                    <div class="detail-value">{{ $laporan->waktu_kejadian->translatedFormat('d F Y H:i') }}</div></div>
                <div><div class="detail-label">Lokasi</div>
                    <div class="detail-value">{{ $laporan->lokasi ?: '-' }}</div></div>
                <div><div class="detail-label">Pelapor</div>
                    <div class="detail-value">{{ $laporan->pelapor->name }} ({{ $laporan->peran_pelapor }})</div></div>
                <div><div class="detail-label">Dilaporkan</div>
                    <div class="detail-value">{{ $laporan->waktu_dilaporkan->translatedFormat('d F Y H:i') }}</div></div>
            </div>

            <div class="detail-label">Keterangan kejadian</div>
            <p class="detail-text">{{ $laporan->kronologi }}</p>

            @if ($laporan->status === \App\Models\LaporanPelanggaran::DIBATALKAN)
                <div class="detail-label">Alasan koreksi:</div>
                <p class="detail-text">{{ $laporan->alasan_pembatalan }}</p>
            @endif

            <div class="detail-label">Bukti foto</div>
            @include('partials.bukti-galeri')
        </div>
    </div>
</section>

@if ($pencatatan)
<section class="section">
    <div class="section-heading"><h2>Pencatatan Poin</h2></div>
    <div class="info-box">
        Laporan ini mencatat <strong>{{ $pencatatan->poin_diberikan }} poin</strong>
        pada periode <strong>{{ $pencatatan->nama_periode }}</strong>.
        Akumulasi poin siswa di periode ini: <strong>{{ $akumulasi }}</strong>.
        <a href="{{ route('kesiswaan.poin.show', [$laporan->siswa_id, $pencatatan->periode_poin_id]) }}" class="link-ikon">
            Lihat poin siswa <x-ikon name="arrow" :size="16" /></a>
    </div>
</section>
@endif

@error('aksi')
    <div class="alert alert-error">{{ $message }}</div>
@enderror

@if ($bisaDikoreksi)
<section class="section">
    <div class="section-heading"><h2>Koreksi Laporan</h2></div>
    <details class="koreksi-box">
        <summary class="link-ikon"><x-ikon name="warning" :size="16" /> Laporan ini keliru? Koreksi di sini</summary>
        <form method="POST" action="{{ route('kesiswaan.laporan.koreksi', $laporan) }}" class="form-card"
              onsubmit="return confirm('Koreksi laporan ini? Poin yang tercatat akan dihapus.');">
            @csrf
            <div class="form-group">
                <label for="alasan">Alasan koreksi</label>
                <textarea id="alasan" name="alasan" rows="3" class="form-control" required>{{ old('alasan') }}</textarea>
                <div class="form-hint">Hanya untuk laporan yang salah orang atau salah jenis. Tidak bisa dilakukan bila pelanggaran sudah dipakai untuk tindak lanjut atau surat.</div>
                @error('alasan') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn-danger">Koreksi Laporan</button>
        </form>
    </details>
</section>
@elseif ($alasanTerkunci)
<section class="section">
    <div class="section-heading"><h2>Koreksi Laporan</h2></div>
    <div class="info-box">
        Laporan ini <strong>tidak bisa dikoreksi</strong> karena pelanggarannya sudah dipakai untuk
        <strong>{{ $alasanTerkunci }}</strong>.
        Agar data tetap konsisten, hapus dulu tindak lanjut atau surat yang memakainya, lalu tombol koreksi akan muncul di sini.
    </div>
</section>
@endif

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
@endsection