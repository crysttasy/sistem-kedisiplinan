@extends('layouts.app')

@section('title', 'Tindak Lanjut')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Tindak Lanjut')
@section('subheading', 'Pantau dan perbarui penanganan konsekuensi siswa.')

@section('content')
@error('aksi')
    <div class="alert alert-error">{{ $message }}</div>
@enderror

<section class="section">
    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama siswa...">
        <select name="status" class="form-control">
            <option value="semua" @selected($status === 'semua')>Semua status</option>
            @foreach ($label as $nilai => $teks)
                <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="check" :size="30" /></div>
                <h3>Tidak Ada Tindak Lanjut</h3>
                <p>Tindak lanjut muncul di sini setelah konsekuensi ditetapkan di halaman Poin Siswa.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Konsekuensi</th>
                            <th>Terkait</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $t)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_tindak_lanjut)->translatedFormat('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('kesiswaan.poin.show', [$t->siswa_id, $t->periode_poin_id]) }}">{{ $t->nama_siswa }}</a>
                                </td>
                                <td>{{ $t->nama_konsekuensi }}@if ($t->catatan)<br><small>{{ $t->catatan }}</small>@endif</td>
                                <td>{{ $t->nama_pelanggaran }}</td>
                                <td><span class="badge badge-{{ $t->status }}">{{ $label[$t->status] ?? $t->status }}</span></td>
                                <td>
                                    @if ($t->status === 'selesai')
                                        <small>
                                            Selesai {{ \Carbon\Carbon::parse($t->tanggal_penyelesaian)->translatedFormat('d M Y') }}<br>
                                            {{ $t->hasil_tindak_lanjut }}
                                        </small>
                                    @else
                                        <details class="inline-form">
                                            <summary>Perbarui</summary>
                                            <form method="POST" action="{{ route('kesiswaan.tindaklanjut.status', $t->id) }}">
                                                @csrf
                                                <div class="form-group">
                                                    <select name="status" class="form-control">
                                                        @if ($t->status === 'direncanakan')
                                                            <option value="berlangsung">Dalam Tindak Lanjut</option>
                                                        @endif
                                                        <option value="selesai">Selesai</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <textarea name="hasil_tindak_lanjut" rows="2" class="form-control"
                                                              placeholder="Hasil (wajib jika selesai)"></textarea>
                                                </div>
                                                <button type="submit" class="btn-solid">Simpan</button>
                                            </form>
                                        </details>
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