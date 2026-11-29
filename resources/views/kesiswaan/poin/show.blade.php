@extends('layouts.app')

@section('title', 'Detail Poin Siswa')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Detail Poin Siswa')
@section('subheading', 'Akumulasi poin, rekomendasi sistem, dan keputusan konsekuensi.')

@section('content')
@error('aksi')
    <div class="alert alert-error">{{ $message }}</div>
@enderror

<section class="section">
    <div class="section-heading">
        <h2>{{ $siswa->nama_siswa }}</h2>
        <a href="{{ route('kesiswaan.poin.index', ['periode' => $periode->id]) }}">&larr; Kembali</a>
    </div>
    <div class="panel"><div class="panel-body">
        <div class="detail-grid">
            <div><div class="detail-label">NIS</div><div class="detail-value">{{ $siswa->nis }}</div></div>
            <div><div class="detail-label">Kelas terakhir</div><div class="detail-value">{{ $kelas ?? '-' }}</div></div>
            <div><div class="detail-label">Periode poin</div><div class="detail-value">{{ $periode->nama_periode }}</div></div>
            <div><div class="detail-label">Total poin periode ini</div><div class="poin-besar">{{ $total }}</div></div>
        </div>
    </div></div>
</section>

<section class="section">
    <div class="section-heading"><h2>Rekomendasi Sistem</h2></div>
    @if ($aturan)
        <div class="info-box">
            Total <strong>{{ $total }}</strong> poin masuk aturan <strong>{{ $aturan->nama_aturan }}</strong>
            ({{ $aturan->poin_minimum }}{{ $aturan->poin_maksimum !== null ? ' - ' . $aturan->poin_maksimum : '+' }} poin).
            Rekomendasi ini hanya acuan, keputusan akhir ada pada Kesiswaan.
            @if ($rekomendasi->isNotEmpty())
                <ul class="file-list">
                    @foreach ($rekomendasi as $r)
                        <li>
                            {{ $r->nama_konsekuensi }}
                            @if ($r->is_utama) <span class="badge badge-utama">Utama</span> @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    @else
        <div class="info-box">Belum ada aturan konsekuensi yang cocok dengan total poin ini.</div>
    @endif
</section>

<section class="section">
    <div class="section-heading"><h2>Pelanggaran pada Periode Ini</h2></div>
    <div class="panel">
        @if ($pelanggaran->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="file" :size="20" /></div>
                <h3>Tidak Ada Pelanggaran</h3>
                <p>Siswa belum memiliki pelanggaran resmi pada periode ini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Waktu Kejadian</th><th>Pelanggaran</th><th>Poin</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($pelanggaran as $p)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($p->waktu_kejadian)->translatedFormat('d M Y H:i') }}</td>
                                <td>{{ $p->nama_pelanggaran }}</td>
                                <td><strong>{{ $p->poin_diberikan }}</strong></td>
                                <td>{{ $p->ditangani ? 'Sudah ditindaklanjuti' : 'Belum ditindaklanjuti' }}</td>
                                <td><a href="{{ route('kesiswaan.laporan.show', $p->laporan_pelanggaran_id) }}">Laporan</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>

<section class="section">
    <div class="section-heading"><h2>Konsekuensi yang Sudah Ditetapkan</h2></div>
    <div class="panel">
        @if ($tindakLanjut->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="check" :size="30" /></div>
                <h3>Belum Ada Keputusan</h3>
                <p>Konsekuensi yang ditetapkan akan tampil di sini.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Tanggal</th><th>Konsekuensi</th><th>Terkait</th><th>Petugas</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($tindakLanjut as $t)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_tindak_lanjut)->translatedFormat('d M Y H:i') }}</td>
                                <td>{{ $t->nama_konsekuensi }}@if ($t->catatan)<br><small>{{ $t->catatan }}</small>@endif</td>
                                <td>{{ $t->nama_pelanggaran }}</td>
                                <td>{{ $t->petugas }}</td>
                                <td><span class="badge badge-{{ $t->status }}">{{ \App\Http\Controllers\TindakLanjutController::LABEL[$t->status] ?? $t->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($adaBerat)
        <div style="margin-top:12px">
            <a href="{{ route('kesiswaan.surat.create', ['siswa_id' => $siswa->id]) }}" class="btn-solid">Buat Surat (Pelanggaran Berat)</a>
        </div>
    @endif
</section>

<section class="section">
    <div class="section-heading"><h2>Tetapkan Konsekuensi</h2></div>

    @if (! $dasar)
        <div class="info-box">Semua pelanggaran sudah ditindaklanjuti. Form muncul lagi kalau ada pelanggaran baru.</div>
    @elseif ($rekomendasi->isEmpty())
        <div class="info-box">Belum ada konsekuensi pada aturan yang cocok dengan total {{ $total }} poin. Minta Admin melengkapi aturan konsekuensi.</div>
    @else
        <form method="POST" action="{{ route('kesiswaan.poin.tetapkan', [$siswa->id, $periode->id]) }}" class="form-card"
              onsubmit="return confirm('Tetapkan konsekuensi yang dipilih?');">
            @csrf

            <div class="form-group">
                <label>Berdasarkan pelanggaran</label>
                <div class="form-hint">
                    {{ \Carbon\Carbon::parse($dasar->waktu_kejadian)->translatedFormat('d M Y') }} - {{ $dasar->nama_pelanggaran }}
                    (pelanggaran terbaru yang belum ditindaklanjuti)
                </div>
            </div>

            <div class="form-group">
                <label>Konsekuensi sesuai total {{ $total }} poin ({{ $aturan->nama_aturan }})</label>
                @php $terpilih = old('konsekuensi_id', $rekomendasi->pluck('id')->all()); @endphp
                <div class="check-list">
                    @foreach ($rekomendasi as $r)
                        <label class="check-item">
                            <input type="checkbox" name="konsekuensi_id[]" value="{{ $r->id }}" @checked(in_array($r->id, $terpilih))>
                            <span>
                                {{ $r->nama_konsekuensi }}
                                @if ($r->is_utama) <span class="badge badge-utama">Utama</span> @endif
                                @if ($r->tingkat)<small>Tingkat: {{ $r->tingkat }}</small>@endif
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('konsekuensi_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Tanggal tindak lanjut</label>
                <input type="text" class="form-control" value="{{ now()->translatedFormat('d F Y, H:i') }}" disabled>
                <div class="form-hint">Terisi otomatis saat disimpan.</div>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan (opsional)</label>
                <textarea id="catatan" name="catatan" rows="3" class="form-control">{{ old('catatan') }}</textarea>
                @error('catatan') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-solid">Tetapkan Konsekuensi</button>
        </form>
    @endif
</section>
@endsection