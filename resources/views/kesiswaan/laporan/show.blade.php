@extends('layouts.app')

@section('title', 'Pemeriksaan Laporan')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Pemeriksaan Laporan')
@section('subheading', 'Periksa detail dan bukti, lalu tentukan keputusan.')

@section('content')
@error('aksi')
    <div class="alert alert-error">{{ $message }}</div>
@enderror

<section class="section">
    <div class="section-heading">
        <h2>Laporan #{{ $laporan->id }}</h2>
        <a href="{{ $kembali }}">&larr; Kembali</a>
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
                <div class="detail-label">Dibatalkan oleh pelapor, alasan:</div>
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

@if ($laporan->status === \App\Models\LaporanPelanggaran::MENUNGGU)
<section class="section">
    <div class="section-heading"><h2>Keputusan</h2></div>

    @if ($bobot && $periode)
        <div class="info-box">
            Jika disetujui, siswa mendapat <strong>{{ $bobot->nilai_poin }} poin</strong>
            (bobot berlaku pada tanggal kejadian). Periode poin: <strong>{{ $periode->nama_periode }}</strong>.
            Akumulasi poin siswa di periode ini saat ini: <strong>{{ $akumulasi }}</strong>
            &rarr; setelah disetujui: <strong>{{ $akumulasi + $bobot->nilai_poin }}</strong>.
        </div>
    @else
        <div class="info-box warn">
            @if (! $bobot) Bobot poin untuk jenis pelanggaran ini belum dikonfigurasi pada tanggal kejadian. @endif
            @if (! $periode) Periode poin aktif untuk tanggal kejadian belum dikonfigurasi. @endif
            Laporan belum bisa disetujui sampai Admin melengkapinya. Laporan tetap bisa ditolak.
        </div>
    @endif

    <div class="action-grid">
        <form method="POST" action="{{ route('kesiswaan.laporan.setujui', $laporan) }}" class="form-card"
              onsubmit="return confirm('Setujui laporan ini? Poin akan dicatat.');">
            @csrf
            <h3>Setujui Laporan</h3>
            <div class="form-group">
                <label for="catatan_setuju">Catatan pemeriksaan (opsional)</label>
                <textarea id="catatan_setuju" name="catatan_pemeriksaan" rows="3" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn-solid" @disabled(! ($bobot && $periode))>Setujui</button>
        </form>

        <form method="POST" action="{{ route('kesiswaan.laporan.tolak', $laporan) }}" class="form-card"
              onsubmit="return confirm('Tolak laporan ini? Tidak ada poin yang dicatat.');">
            @csrf
            <h3>Tolak Laporan</h3>
            <div class="form-group">
                <label for="alasan_penolakan">Alasan penolakan</label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" class="form-control" required>{{ old('alasan_penolakan') }}</textarea>
                @error('alasan_penolakan') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn-danger">Tolak</button>
        </form>
    </div>
</section>
@elseif ($pemeriksaan)
<section class="section">
    <div class="section-heading"><h2>Hasil Pemeriksaan</h2></div>
    <div class="panel"><div class="panel-body">
        <div class="detail-grid">
            <div><div class="detail-label">Keputusan</div>
                <div class="detail-value">{{ ucfirst($pemeriksaan->keputusan) }}</div></div>
            <div><div class="detail-label">Pemeriksa</div>
                <div class="detail-value">{{ $pemeriksaan->nama_pemeriksa }}</div></div>
            <div><div class="detail-label">Waktu</div>
                <div class="detail-value">{{ \Carbon\Carbon::parse($pemeriksaan->waktu_pemeriksaan)->translatedFormat('d F Y H:i') }}</div></div>
        </div>
        @if ($pemeriksaan->alasan_penolakan)
            <div class="detail-label">Alasan penolakan</div>
            <p class="detail-text">{{ $pemeriksaan->alasan_penolakan }}</p>
        @endif
        @if ($pemeriksaan->catatan_pemeriksaan)
            <div class="detail-label">Catatan pemeriksaan</div>
            <p class="detail-text">{{ $pemeriksaan->catatan_pemeriksaan }}</p>
        @endif
    </div></div>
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
