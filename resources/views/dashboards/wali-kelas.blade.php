@extends('layouts.app')

@section('title', 'Dashboard Wali Kelas')
@section('role', 'Wali Kelas')
@section('heading', 'Dashboard Wali Kelas')
@section('subheading', 'Pantau kedisiplinan siswa dan surat resmi kelas perwalian Anda.')

@section('content')
@include('walikelas._gaya')

{{-- SAMBUTAN --}}
<section class="welcome-card walikelas-welcome">
    <div class="walikelas-welcome-content">
        <span class="welcome-label">PANEL WALI KELAS{{ $kelas->isNotEmpty() ? ' · ' . $kelas->implode(', ') : '' }}</span>

        <h2>Selamat datang, {{ auth()->user()->name }}!</h2>

        <p>
            @if ($kelas->isEmpty())
                Anda belum memiliki penugasan wali kelas yang aktif. Hubungi Admin untuk mengatur penugasan.
            @elseif ($periode)
                Periode berjalan: <strong>{{ $periode->nama_periode }}</strong>
                ({{ \Carbon\Carbon::parse($periode->tanggal_mulai)->translatedFormat('d M Y') }}
                &ndash; {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->translatedFormat('d M Y') }}).
                Pantau siswa Anda dan baca surat dari Kesiswaan.
            @else
                Belum ada periode poin yang berjalan hari ini. Data poin akan tampil saat periode aktif.
            @endif
        </p>

        <div class="welcome-actions">
            <a href="{{ route('walikelas.siswa.index') }}" class="walikelas-primary-button">
                <x-ikon name="users" :size="18" /> Lihat Siswa Kelas <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>

    <div class="walikelas-welcome-decoration" aria-hidden="true">
        <svg viewBox="0 0 180 180" fill="none">
            <rect x="35" y="35" width="110" height="110" rx="18" stroke="currentColor" stroke-width="2"/>
            <path d="M58 66h64M58 87h64M58 108h40" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            <path d="m105 126 12 12 25-28" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
</section>

@if ($kelas->isEmpty())
    <section class="section">
        <div class="wk-kartu wk-kosong">
            <div class="ikon-bulat"><x-ikon name="class" :size="30" /></div>
            <h3>Belum Ada Kelas Perwalian</h3>
            <p>Data siswa, pelanggaran, dan surat akan muncul di sini setelah Admin menetapkan Anda sebagai wali kelas.</p>
        </div>
    </section>
@else

{{-- STATISTIK --}}
<section class="kesiswaan-stats-grid">
    <article class="kesiswaan-stat-card">
        <div class="kesiswaan-stat-top">
            <span class="kesiswaan-stat-icon blue"><x-ikon name="users" :size="22" /></span>
            <span class="kesiswaan-stat-caption">KELAS ANDA</span>
        </div>
        <div class="kesiswaan-stat-value">{{ $jumlahSiswa }}</div>
        <div class="kesiswaan-stat-label">Siswa Aktif</div>
    </article>

    <article class="kesiswaan-stat-card">
        <div class="kesiswaan-stat-top">
            <span class="kesiswaan-stat-icon orange"><x-ikon name="warning" :size="22" /></span>
            <span class="kesiswaan-stat-caption">PERIODE INI</span>
        </div>
        <div class="kesiswaan-stat-value">{{ (int) $ringkas->jumlah }}</div>
        <div class="kesiswaan-stat-label">Pelanggaran Tercatat</div>
    </article>

    <article class="kesiswaan-stat-card">
        <div class="kesiswaan-stat-top">
            <span class="kesiswaan-stat-icon red"><x-ikon name="chart" :size="22" /></span>
            <span class="kesiswaan-stat-caption">PERIODE INI</span>
        </div>
        <div class="kesiswaan-stat-value">{{ (int) $ringkas->poin }}</div>
        <div class="kesiswaan-stat-label">Total Poin &middot; {{ (int) $ringkas->siswa }} siswa</div>
    </article>

    <article class="kesiswaan-stat-card">
        <div class="kesiswaan-stat-top">
            <span class="kesiswaan-stat-icon green"><x-ikon name="mail" :size="22" /></span>
            <span class="kesiswaan-stat-caption">SURAT RESMI</span>
        </div>
        <div class="kesiswaan-stat-value">{{ $jumlahSurat }}</div>
        <div class="kesiswaan-stat-label">Surat Diterbitkan</div>
    </article>
</section>

{{-- DUA KOLOM: PERLU PERHATIAN & TERBARU --}}
<div class="wk-dua">
    <section>
        <div class="wk-judul">
            <div>
                <h2>Siswa Perlu Perhatian</h2>
                <p>Poin tertinggi pada periode berjalan.</p>
            </div>
            <a href="{{ route('walikelas.rekap.index') }}" class="wk-lihat">Rekap <x-ikon name="arrow" :size="15" /></a>
        </div>

        <div class="wk-kartu">
            @if ($perhatian->isEmpty())
                <div class="wk-kosong">
                    <div class="ikon-bulat"><x-ikon name="check" :size="30" /></div>
                    <h3>Semua Aman</h3>
                    <p>Belum ada siswa yang mendapat poin pada periode berjalan.</p>
                </div>
            @else
                <ul class="wk-daftar">
                    @foreach ($perhatian as $s)
                        <li>
                            <a href="{{ route('walikelas.siswa.show', $s->id) }}" class="wk-baris">
                                <div class="wk-avatar a{{ $s->id % 4 }}">{{ mb_strtoupper(mb_substr($s->nama_siswa, 0, 1)) }}</div>
                                <div class="wk-baris-isi">
                                    <strong>{{ $s->nama_siswa }}</strong>
                                    <small>{{ $s->nama_kelas }} &middot; {{ $s->jumlah }} pelanggaran</small>
                                </div>
                                <div class="wk-baris-kanan">
                                    <span class="wk-poin">{{ (int) $s->total_poin }} poin</span>
                                    <span class="wk-badge {{ $s->status_kelas }}">{{ $s->status_teks }}</span>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section>
        <div class="wk-judul">
            <div>
                <h2>Pelanggaran Terbaru</h2>
                <p>Catatan terakhir di kelas Anda.</p>
            </div>
            <a href="{{ route('walikelas.pelanggaran.index') }}" class="wk-lihat">Lihat Semua <x-ikon name="arrow" :size="15" /></a>
        </div>

        <div class="wk-kartu">
            @if ($terbaru->isEmpty())
                <div class="wk-kosong">
                    <div class="ikon-bulat"><x-ikon name="history" :size="30" /></div>
                    <h3>Belum Ada Pelanggaran</h3>
                    <p>Pelanggaran siswa kelas Anda akan tampil di sini.</p>
                </div>
            @else
                <ul class="wk-daftar">
                    @foreach ($terbaru as $r)
                        <li>
                            <a href="{{ route('walikelas.siswa.show', $r->siswa_id) }}" class="wk-baris">
                                <div class="wk-avatar a{{ $r->siswa_id % 4 }}">{{ mb_strtoupper(mb_substr($r->nama_siswa, 0, 1)) }}</div>
                                <div class="wk-baris-isi">
                                    <strong>{{ $r->nama_siswa }}</strong>
                                    <small>{{ $r->nama_pelanggaran }} &middot; {{ \Carbon\Carbon::parse($r->waktu_kejadian)->translatedFormat('d M Y, H:i') }}</small>
                                </div>
                                <span class="wk-poin">+{{ $r->poin_diberikan }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</div>

{{-- SURAT TERBARU --}}
<section class="wk-bagian">
    <div class="wk-judul">
        <div>
            <h2>Surat dari Kesiswaan</h2>
            <p>Surat resmi terbaru untuk siswa kelas Anda.</p>
        </div>
        <a href="{{ route('walikelas.surat.index') }}" class="wk-lihat">Buka Daftar Surat <x-ikon name="arrow" :size="15" /></a>
    </div>

    <div class="wk-kartu">
        @if ($suratTerbaru->isEmpty())
            <div class="wk-kosong">
                <div class="ikon-bulat"><x-ikon name="mail" :size="30" /></div>
                <h3>Belum Ada Surat</h3>
                <p>Surat yang diterbitkan Kesiswaan untuk siswa kelas Anda akan muncul di sini.</p>
            </div>
        @else
            <ul class="wk-daftar">
                @foreach ($suratTerbaru as $su)
                    <li>
                        <a href="{{ route('walikelas.surat.show', $su->id) }}" class="wk-baris">
                            <div class="wk-avatar a1"><x-ikon name="mail" :size="20" /></div>
                            <div class="wk-baris-isi">
                                <strong>{{ $su->perihal }}</strong>
                                <small>{{ $su->nama_siswa }} &middot; {{ $su->nomor_surat }}</small>
                            </div>
                            <small>{{ \Carbon\Carbon::parse($su->tanggal_surat)->translatedFormat('d M Y') }}</small>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

{{-- AKSES CEPAT --}}
<section class="wk-bagian">
    <div class="wk-judul"><h2>Akses Cepat</h2></div>
    <div class="wk-tile-grid">
        <a href="{{ route('walikelas.siswa.index') }}" class="wk-kartu wk-tile">
            <div class="wk-mini-ikon"><x-ikon name="users" :size="22" /></div>
            <div><strong>Data Siswa Kelas</strong><small>Profil dan poin tiap siswa</small></div>
        </a>
        <a href="{{ route('walikelas.pelanggaran.index') }}" class="wk-kartu wk-tile">
            <div class="wk-mini-ikon oranye"><x-ikon name="history" :size="22" /></div>
            <div><strong>Riwayat Pelanggaran</strong><small>Lengkap dengan pratinjau</small></div>
        </a>
        <a href="{{ route('walikelas.rekap.index') }}" class="wk-kartu wk-tile">
            <div class="wk-mini-ikon hijau"><x-ikon name="chart" :size="22" /></div>
            <div><strong>Rekap Kelas</strong><small>Rekap poin dan cetak</small></div>
        </a>
        <a href="{{ route('walikelas.surat.index') }}" class="wk-kartu wk-tile">
            <div class="wk-mini-ikon merah"><x-ikon name="mail" :size="22" /></div>
            <div><strong>Surat Kesiswaan</strong><small>Surat resmi terbit</small></div>
        </a>
    </div>
</section>

@endif
@endsection