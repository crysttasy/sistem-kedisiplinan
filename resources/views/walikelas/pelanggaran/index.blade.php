@extends('layouts.app')

@section('title', 'Riwayat Pelanggaran')
@section('role', 'Wali Kelas')
@section('heading', 'Riwayat Pelanggaran')
@section('subheading', 'Pelanggaran resmi siswa di kelas perwalian Anda. Klik Pratinjau untuk melihat rinciannya.')

@section('content')
@include('walikelas._gaya')

<section class="section wk-cari">
    <form method="GET" class="filter-bar" action="{{ route('walikelas.pelanggaran.index') }}">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari nama atau NIS siswa..." autocomplete="off">
        <select name="periode" class="form-control">
            <option value="">Semua periode</option>
            @foreach ($periodeList as $p)
                <option value="{{ $p->id }}" @selected($periodeId == $p->id)>{{ $p->nama_periode }}</option>
            @endforeach
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="wk-ringkas">
        <div class="wk-kartu wk-mini">
            <div class="wk-mini-ikon oranye"><x-ikon name="warning" :size="22" /></div>
            <div><strong>{{ (int) $ringkas->jumlah }}</strong><span>Pelanggaran</span></div>
        </div>
        <div class="wk-kartu wk-mini">
            <div class="wk-mini-ikon merah"><x-ikon name="chart" :size="22" /></div>
            <div><strong>{{ (int) $ringkas->poin }}</strong><span>Total poin</span></div>
        </div>
        <div class="wk-kartu wk-mini">
            <div class="wk-mini-ikon"><x-ikon name="users" :size="22" /></div>
            <div><strong>{{ (int) $ringkas->siswa }}</strong><span>Siswa terlibat</span></div>
        </div>
    </div>

    <div class="wk-kartu" style="overflow:hidden">
        @if ($data->isEmpty())
            <div class="wk-kosong">
                <div class="ikon-bulat"><x-ikon name="history" :size="30" /></div>
                <h3>Belum Ada Pelanggaran</h3>
                <p>{{ ($cari || $periodeId) ? 'Tidak ada pelanggaran yang cocok dengan pencarian.' : 'Pelanggaran siswa kelas Anda akan tampil di sini.' }}</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="wk-tabel">
                    <thead>
                        <tr><th>Waktu Kejadian</th><th>Siswa</th><th>Pelanggaran</th><th>Poin</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $r)
                            <tr>
                                <td data-label="Waktu kejadian">{{ \Carbon\Carbon::parse($r->waktu_kejadian)->translatedFormat('d M Y') }}
                                    <small>{{ \Carbon\Carbon::parse($r->waktu_kejadian)->format('H:i') }}</small></td>
                                <td data-label="Siswa">
                                    <div class="wk-sel-siswa">
                                        <div class="wk-avatar a{{ $r->siswa_id % 4 }}">{{ mb_strtoupper(mb_substr($r->nama_siswa, 0, 1)) }}</div>
                                        <div>
                                            <strong>{{ $r->nama_siswa }}</strong>
                                            <small>{{ $r->nama_kelas }} &middot; NIS {{ $r->nis }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Pelanggaran"><span class="wk-kode">{{ $r->kode_pelanggaran }}</span>{{ $r->nama_pelanggaran }}
                                    @if ($r->nama_kategori) <small>{{ $r->nama_kategori }} &middot; {{ $r->nama_periode }}</small> @endif</td>
                                <td data-label="Poin"><span class="wk-poin">+{{ $r->poin_diberikan }}</span></td>
                                <td class="wk-aksi">
                                    <button type="button" class="wk-btn-lihat" data-wk-pratinjau
                                            data-detail="{{ json_encode([
                                                'siswa'    => $r->nama_siswa,
                                                'kelas'    => $r->nama_kelas,
                                                'kode'     => $r->kode_pelanggaran,
                                                'nama'     => $r->nama_pelanggaran,
                                                'kategori' => $r->nama_kategori ?: '-',
                                                'tingkat'  => $r->tingkat_pelanggaran ?: '-',
                                                'poin'     => $r->poin_diberikan,
                                                'waktu'    => \Carbon\Carbon::parse($r->waktu_kejadian)->translatedFormat('d F Y, H:i'),
                                                'lokasi'   => $r->lokasi ?: '-',
                                                'pelapor'  => ($r->nama_pelapor ?: '-') . ($r->peran_pelapor ? ' (' . $r->peran_pelapor . ')' : ''),
                                                'periode'  => $r->nama_periode,
                                                'catatan'  => $r->keterangan ?: '-',
                                                'profil'   => route('walikelas.siswa.show', $r->siswa_id),
                                            ], JSON_UNESCAPED_UNICODE) }}">
                                        <x-ikon name="eye" :size="15" /> Pratinjau
                                    </button>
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

@include('partials.live-search')
@include('walikelas._pratinjau')
@endsection