@extends('layouts.app')

@section('title', 'Data Siswa Kelas')
@section('role', 'Wali Kelas')
@section('heading', 'Data Siswa Kelas')
@section('subheading', 'Seluruh siswa di kelas perwalian Anda. Klik kartu siswa untuk melihat profil lengkapnya.')

@section('content')
@include('walikelas._gaya')

<section class="section wk-cari">
    <form method="GET" class="filter-bar" action="{{ route('walikelas.siswa.index') }}">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control"
               placeholder="Cari nama atau NIS siswa..." autocomplete="off">
    </form>

    @php
        $total   = $siswa->count();
        $bersih  = $siswa->where('jumlah', 0)->count();
        $waspada = $siswa->where('status_kelas', 'waspada')->count();
        $totalPoin = $siswa->sum('total_poin');
    @endphp

    <div class="wk-ringkas">
        <div class="wk-kartu wk-mini">
            <div class="wk-mini-ikon"><x-ikon name="users" :size="22" /></div>
            <div><strong>{{ $total }}</strong><span>Siswa</span></div>
        </div>
        <div class="wk-kartu wk-mini">
            <div class="wk-mini-ikon hijau"><x-ikon name="check" :size="22" /></div>
            <div><strong>{{ $bersih }}</strong><span>Tanpa pelanggaran</span></div>
        </div>
        <div class="wk-kartu wk-mini">
            <div class="wk-mini-ikon oranye"><x-ikon name="warning" :size="22" /></div>
            <div><strong>{{ $waspada }}</strong><span>Perlu perhatian</span></div>
        </div>
        <div class="wk-kartu wk-mini">
            <div class="wk-mini-ikon merah"><x-ikon name="chart" :size="22" /></div>
            <div><strong>{{ $totalPoin }}</strong><span>Total poin{{ $periode ? ' · ' . $periode->nama_periode : '' }}</span></div>
        </div>
    </div>

    @if ($siswa->isEmpty())
        <div class="wk-kartu wk-kosong">
            <div class="ikon-bulat"><x-ikon name="users" :size="30" /></div>
            <h3>Tidak Ada Siswa</h3>
            <p>{{ $cari ? 'Tidak ada siswa yang cocok dengan pencarian.' : 'Anda belum memiliki penugasan wali kelas yang aktif.' }}</p>
        </div>
    @else
        <div class="wk-grid-siswa">
            @foreach ($siswa as $s)
                <a href="{{ route('walikelas.siswa.show', $s->id) }}" class="wk-kartu wk-siswa">
                    <div class="wk-siswa-atas">
                        <div class="wk-avatar a{{ $s->id % 4 }}">{{ mb_strtoupper(mb_substr($s->nama_siswa, 0, 1)) }}</div>
                        <div>
                            <h3>{{ $s->nama_siswa }}</h3>
                            <small>NIS {{ $s->nis }} &middot; {{ $s->nama_kelas }}</small>
                        </div>
                    </div>

                    <div class="wk-siswa-angka">
                        <div><strong>{{ $s->jumlah }}</strong><span>Pelanggaran</span></div>
                        <div><strong>{{ $s->total_poin }}</strong><span>Total poin</span></div>
                    </div>

                    <div class="wk-siswa-bawah">
                        <span class="wk-badge {{ $s->status_kelas }}">{{ $s->status_teks }}</span>
                        <span class="wk-buka">Lihat profil <x-ikon name="arrow" :size="15" /></span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

@include('partials.live-search')
@endsection