@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('role', 'Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan sistem, grafik pelanggaran, dan jalan pintas pengelolaan data.')

@section('content')
@php
    $maksBulan = max(1, (int) $perBulan->max('jumlah'));
    $totalKategori = (int) $kategori->sum('jumlah');
    $palet = ['#2F5DAA', '#1E9E8F', '#E0902B', '#7B5BC9', '#D6483B', '#4FA3D9'];

    // conic-gradient untuk donut
    $segmen = [];
    $awal = 0;
    foreach ($kategori->take(6) as $i => $k) {
        $lebar = $totalKategori ? ($k->jumlah / $totalKategori) * 100 : 0;
        $segmen[] = $palet[$i % count($palet)] . ' ' . round($awal, 2) . '% ' . round($awal + $lebar, 2) . '%';
        $awal += $lebar;
    }
    $donut = $segmen ? 'conic-gradient(' . implode(', ', $segmen) . ')' : 'conic-gradient(#E3EAF5 0 100%)';

    $maksJenis = max(1, (int) ($topJenis->max('jumlah') ?? 1));
    $iconRole = [
        'Admin' => 'shield', 'OSIS' => 'award', 'Guru Mata Pelajaran' => 'user',
        'Guru Piket/Kesiswaan' => 'gavel', 'Wali Kelas' => 'class',
    ];
@endphp

<div class="adm">

    {{-- HERO --}}
    <section class="adm-hero">
        <div class="adm-hero-isi">
            <span class="adm-hero-label"><x-ikon name="shield" :size="14" /> Panel Administrator</span>
            <h2>{{ $salam }}, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}!</h2>
            <p>{{ $sekolah ?: 'Sistem Kedisiplinan Siswa' }} &middot; {{ now()->translatedFormat('l, d F Y') }}</p>

            <div class="adm-chips">
                <span class="adm-chip"><x-ikon name="calendar" :size="14" /> Tahun ajaran: <strong>{{ $tahunAktif ?: 'belum diatur' }}</strong></span>
                <span class="adm-chip"><x-ikon name="award" :size="14" /> Periode poin: <strong>{{ $periodeAktif->nama_periode ?? 'belum berlaku' }}</strong></span>
            </div>
        </div>

        <div class="adm-hero-kpi">
            <span>Pelanggaran bulan ini</span>
            <strong>{{ number_format($stat['bulan_ini'], 0, ',', '.') }}</strong>
            @if ($selisih === 0)
                <em class="adm-delta">sama dengan bulan lalu</em>
            @else
                <em class="adm-delta {{ $selisih > 0 ? 'naik' : 'turun' }}">
                    {{ $selisih > 0 ? '▲' : '▼' }} {{ abs($selisih) }} dari bulan lalu
                </em>
            @endif
        </div>
    </section>

    {{-- PERHATIAN --}}
    @if (count($perhatian))
        <section class="adm-perhatian">
            @foreach ($perhatian as $p)
                <a href="{{ route($p['route']) }}" class="adm-perhatian-item">
                    <span class="adm-perhatian-ikon"><x-ikon name="warning" :size="20" /></span>
                    <span class="adm-perhatian-teks">{{ $p['teks'] }}<small>{{ $p['label'] }} &rarr;</small></span>
                </a>
            @endforeach
        </section>
    @endif

    {{-- STATISTIK --}}
    <section class="adm-stat">
        @foreach ([
            ['users',  'Siswa aktif',        $stat['siswa'],      'biru',   'admin.siswa.index'],
            ['user',   'Guru aktif',         $stat['guru'],       'hijau',  'admin.guru.index'],
            ['shield', 'Akun aktif',         $stat['akun'],       'ungu',   'admin.akun.index'],
            ['inbox',  'Laporan tercatat',   $stat['menunggu'],   'oranye', 'kesiswaan.laporan.index'],
            ['chart',  'Poin bulan ini',     $stat['poin_bulan'], 'merah',  'admin.log-aktivitas.index'],
        ] as [$ikon, $label, $nilai, $warna, $rute])
            <a href="{{ route($rute) }}" class="adm-kartu adm-{{ $warna }}">
                <span class="adm-kartu-ikon"><x-ikon :name="$ikon" :size="22" /></span>
                <span class="adm-kartu-nilai">{{ number_format($nilai, 0, ',', '.') }}</span>
                <span class="adm-kartu-label">{{ $label }}</span>
            </a>
        @endforeach
    </section>

    {{-- GRAFIK --}}
    <section class="adm-baris adm-baris-2-1">
        <div class="adm-panel">
            <div class="adm-panel-kepala">
                <div>
                    <h3>Pelanggaran 6 Bulan Terakhir</h3>
                    <p>Jumlah pelanggaran yang tercatat tiap bulan.</p>
                </div>
                <span class="adm-panel-ikon"><x-ikon name="chart" :size="20" /></span>
            </div>

            <div class="adm-batang">
                @foreach ($perBulan as $b)
                    <div class="adm-batang-kolom" title="{{ $b['jumlah'] }} pelanggaran, {{ $b['poin'] }} poin">
                        <span class="adm-batang-nilai">{{ $b['jumlah'] }}</span>
                        <div class="adm-batang-wadah">
                            <div class="adm-batang-isi {{ $loop->last ? 'sekarang' : '' }}"
                                 style="height: {{ max(4, round(($b['jumlah'] / $maksBulan) * 100)) }}%"></div>
                        </div>
                        <span class="adm-batang-label">{{ $b['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="adm-panel">
            <div class="adm-panel-kepala">
                <div>
                    <h3>Sebaran Kategori</h3>
                    <p>{{ $periodeAktif ? 'Periode ' . $periodeAktif->nama_periode : 'Semua data' }}</p>
                </div>
                <span class="adm-panel-ikon"><x-ikon name="layers" :size="20" /></span>
            </div>

            @if ($totalKategori === 0)
                <div class="adm-kosong"><x-ikon name="layers" :size="26" /><span>Belum ada pelanggaran tercatat.</span></div>
            @else
                <div class="adm-donut-wadah">
                    <div class="adm-donut" style="background: {{ $donut }}">
                        <div class="adm-donut-isi"><strong>{{ $totalKategori }}</strong><span>pelanggaran</span></div>
                    </div>
                </div>
                <ul class="adm-legenda">
                    @foreach ($kategori->take(6) as $i => $k)
                        <li>
                            <i style="background: {{ $palet[$i % count($palet)] }}"></i>
                            <span>{{ $k->nama_kategori }}</span>
                            <b>{{ $k->jumlah }}</b>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="adm-baris adm-baris-1-1">
        <div class="adm-panel">
            <div class="adm-panel-kepala">
                <div>
                    <h3>Pelanggaran Terbanyak</h3>
                    <p>Lima jenis yang paling sering dilaporkan.</p>
                </div>
                <span class="adm-panel-ikon"><x-ikon name="warning" :size="20" /></span>
            </div>

            @forelse ($topJenis as $j)
                <div class="adm-bar-baris">
                    <div class="adm-bar-judul"><span>{{ $j->nama_pelanggaran }}</span><b>{{ $j->jumlah }}x</b></div>
                    <div class="adm-bar-rel"><div style="width: {{ round(($j->jumlah / $maksJenis) * 100) }}%"></div></div>
                </div>
            @empty
                <div class="adm-kosong"><x-ikon name="warning" :size="26" /><span>Belum ada data pelanggaran.</span></div>
            @endforelse
        </div>

        <div class="adm-panel">
            <div class="adm-panel-kepala">
                <div>
                    <h3>Poin Siswa Tertinggi</h3>
                    <p>Siswa yang perlu mendapat perhatian lebih.</p>
                </div>
                <span class="adm-panel-ikon"><x-ikon name="star" :size="20" /></span>
            </div>

            @forelse ($topSiswa as $s)
                <div class="adm-siswa">
                    <span class="adm-peringkat adm-p{{ $loop->iteration }}">{{ $loop->iteration }}</span>
                    <span class="adm-siswa-nama"><strong>{{ $s->nama_siswa }}</strong><small>{{ $s->nama_kelas ?: 'Tanpa kelas' }} &middot; {{ $s->kali }} pelanggaran</small></span>
                    <span class="adm-siswa-poin">{{ $s->total }}<small>poin</small></span>
                </div>
            @empty
                <div class="adm-kosong"><x-ikon name="star" :size="26" /><span>Belum ada siswa dengan poin.</span></div>
            @endforelse
        </div>
    </section>

    {{-- AKUN & AKTIVITAS --}}
    <section class="adm-baris adm-baris-1-2">
        <div class="adm-panel">
            <div class="adm-panel-kepala">
                <div>
                    <h3>Akun per Role</h3>
                    <p>Pengguna aktif menurut perannya.</p>
                </div>
                <span class="adm-panel-ikon"><x-ikon name="users" :size="20" /></span>
            </div>

            @foreach ($perRole as $r)
                <div class="adm-role">
                    <span class="adm-role-ikon"><x-ikon :name="$iconRole[$r->nama_role] ?? 'user'" :size="18" /></span>
                    <span class="adm-role-nama">{{ $r->nama_role }}</span>
                    <span class="adm-role-jumlah">{{ $r->jumlah }}</span>
                </div>
            @endforeach
        </div>

        <div class="adm-panel">
            <div class="adm-panel-kepala">
                <div>
                    <h3>Aktivitas Terbaru</h3>
                    <p>Jejak terakhir di sistem.</p>
                </div>
                <a href="{{ route('admin.log-aktivitas.index') }}" class="link-ikon">Lihat semua <x-ikon name="arrow" :size="16" /></a>
            </div>

            @forelse ($aktivitas as $a)
                <div class="adm-jejak">
                    <span class="adm-jejak-titik"></span>
                    <div>
                        <strong>{{ $a->aktivitas }}</strong>
                        <p>{{ \Illuminate\Support\Str::limit($a->deskripsi ?: '-', 90) }}</p>
                        <small>{{ $a->nama_pengguna ?: 'Sistem' }} &middot; {{ \Carbon\Carbon::parse($a->waktu_aktivitas)->diffForHumans() }}</small>
                    </div>
                </div>
            @empty
                <div class="adm-kosong"><x-ikon name="history" :size="26" /><span>Belum ada aktivitas.</span></div>
            @endforelse
        </div>
    </section>

    {{-- JALAN PINTAS --}}
    <section class="adm-panel">
        <div class="adm-panel-kepala">
            <div>
                <h3>Jalan Pintas</h3>
                <p>Pekerjaan yang paling sering dilakukan Admin.</p>
            </div>
        </div>

        <div class="adm-pintas">
            @foreach ([
                ['plus',     'Tambah Siswa',             'admin.siswa.create'],
                ['plus',     'Tambah Guru',              'admin.guru.create'],
                ['shield',   'Buat Akun',                'admin.akun.create'],
                ['warning',  'Jenis Pelanggaran & Poin', 'admin.jenis-pelanggaran.index'],
                ['mail',     'Template Surat',           'admin.template-surat.index'],
                ['school',   'Identitas Sekolah',        'admin.identitas-sekolah.edit'],
                ['history',  'Riwayat Konfigurasi',      'admin.riwayat-konfigurasi.index'],
                ['list',     'Log Aktivitas',            'admin.log-aktivitas.index'],
            ] as [$ikon, $label, $rute])
                <a href="{{ route($rute) }}" class="adm-pintas-item">
                    <span><x-ikon :name="$ikon" :size="20" /></span>
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </section>
</div>

<style>
    .adm { display: flex; flex-direction: column; gap: 22px; }

    /* hero */
    .adm-hero {
        position: relative; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 24px;
        padding: 30px 34px; border-radius: 26px; overflow: hidden; color: #fff;
        background: linear-gradient(125deg, #14305C 0%, #2F5DAA 58%, #4F9BC9 100%);
        box-shadow: 0 22px 50px rgba(30, 70, 130, .28);
    }
    .adm-hero::before, .adm-hero::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.08); }
    .adm-hero::before { width: 320px; height: 320px; right: -80px; top: -140px; }
    .adm-hero::after { width: 200px; height: 200px; right: 160px; bottom: -120px; }
    .adm-hero-isi, .adm-hero-kpi { position: relative; z-index: 1; }
    .adm-hero-label { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 999px; background: rgba(255,255,255,.16); font-size: 11px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; }
    .adm-hero h2 { margin: 12px 0 4px; font-size: 28px; font-weight: 800; color: #fff; }
    .adm-hero p { margin: 0 0 16px; opacity: .85; }
    .adm-chips { display: flex; flex-wrap: wrap; gap: 10px; }
    .adm-chip { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 999px; background: rgba(255,255,255,.14); font-size: 12.5px; }
    .adm-hero-kpi { min-width: 210px; padding: 20px 24px; border-radius: 20px; background: rgba(255,255,255,.14); backdrop-filter: blur(6px); text-align: center; }
    .adm-hero-kpi span { display: block; font-size: 12px; opacity: .85; }
    .adm-hero-kpi strong { display: block; margin: 4px 0; font-size: 46px; line-height: 1; font-weight: 800; }
    .adm-delta { font-style: normal; font-size: 12px; padding: 3px 10px; border-radius: 999px; background: rgba(255,255,255,.18); }
    .adm-delta.naik { background: rgba(255, 140, 120, .35); }
    .adm-delta.turun { background: rgba(120, 230, 180, .3); }

    /* perhatian */
    .adm-perhatian { display: grid; gap: 10px; }
    .adm-perhatian-item { display: flex; align-items: center; gap: 14px; padding: 14px 18px; border: 1px solid #F1DDB0; border-radius: 16px; background: #FFF9EA; color: #6B4B0E; text-decoration: none; transition: transform .15s ease, box-shadow .15s ease; }
    .adm-perhatian-item:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(199,125,14,.14); }
    .adm-perhatian-ikon { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; background: #FFE9B8; color: #B8730A; flex-shrink: 0; }
    .adm-perhatian-teks { font-size: 13.5px; font-weight: 600; }
    .adm-perhatian-teks small { display: block; margin-top: 2px; color: #B8730A; font-weight: 800; }

    /* statistik */
    .adm-stat { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px; }
    .adm-kartu { position: relative; display: flex; flex-direction: column; gap: 4px; padding: 20px; border: 1px solid #E1EAF6; border-radius: 20px; background: #fff; color: inherit; text-decoration: none; overflow: hidden; box-shadow: 0 2px 4px rgba(25,54,94,.04), 0 12px 28px rgba(25,54,94,.06); transition: transform .18s ease, box-shadow .18s ease; }
    .adm-kartu:hover { transform: translateY(-3px); box-shadow: 0 18px 38px rgba(25,54,94,.14); }
    .adm-kartu::after { content: ""; position: absolute; right: -26px; top: -26px; width: 90px; height: 90px; border-radius: 50%; background: var(--w, #E8F0FD); opacity: .7; }
    .adm-kartu-ikon { display: grid; place-items: center; width: 46px; height: 46px; margin-bottom: 8px; border-radius: 14px; background: var(--w, #E8F0FD); color: var(--c, #2F5DAA); position: relative; z-index: 1; }
    .adm-kartu-nilai { position: relative; z-index: 1; color: #19365E; font-size: 32px; font-weight: 800; line-height: 1.1; }
    .adm-kartu-label { position: relative; z-index: 1; color: #7A8AA0; font-size: 13px; font-weight: 600; }
    .adm-biru { --c: #2F5DAA; --w: #E4EDFC; }
    .adm-hijau { --c: #1E9E7A; --w: #DFF5EC; }
    .adm-ungu { --c: #7B5BC9; --w: #EDE7FB; }
    .adm-oranye { --c: #D9811C; --w: #FFEFD6; }
    .adm-merah { --c: #D6483B; --w: #FFE6E2; }

    /* baris panel */
    .adm-baris { display: grid; gap: 22px; }
    .adm-baris-2-1 { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); }
    .adm-baris-1-1 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .adm-baris-1-2 { grid-template-columns: minmax(0, 1fr) minmax(0, 2fr); }
    @media (max-width: 960px) { .adm-baris-2-1, .adm-baris-1-1, .adm-baris-1-2 { grid-template-columns: 1fr; } }

    .adm-panel { padding: 22px 24px; border: 1px solid #E1EAF6; border-radius: 22px; background: #fff; box-shadow: 0 2px 4px rgba(25,54,94,.04), 0 14px 32px rgba(25,54,94,.06); }
    .adm-panel-kepala { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .adm-panel-kepala h3 { margin: 0; color: #19365E; font-size: 16px; font-weight: 800; }
    .adm-panel-kepala p { margin: 3px 0 0; color: #7A8AA0; font-size: 12.5px; }
    .adm-panel-ikon { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: #EEF3FC; color: #2F5DAA; flex-shrink: 0; }

    .adm-kosong { display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 30px 10px; color: #9AA8BC; text-align: center; font-size: 13px; }

    /* batang */
    .adm-batang { display: grid; grid-template-columns: repeat(6, 1fr); gap: 14px; align-items: end; height: 230px; }
    .adm-batang-kolom { display: flex; flex-direction: column; align-items: center; gap: 6px; height: 100%; }
    .adm-batang-nilai { color: #19365E; font-size: 13px; font-weight: 800; }
    .adm-batang-wadah { display: flex; align-items: flex-end; justify-content: center; flex: 1; width: 100%; max-width: 54px; border-radius: 14px; background: #F1F5FB; overflow: hidden; }
    .adm-batang-isi { width: 100%; border-radius: 14px 14px 0 0; background: linear-gradient(180deg, #7FA6E6, #2F5DAA); transition: height .6s cubic-bezier(.2, .8, .2, 1); }
    .adm-batang-isi.sekarang { background: linear-gradient(180deg, #F0A94B, #D9811C); }
    .adm-batang-label { color: #7A8AA0; font-size: 12px; font-weight: 700; text-transform: capitalize; }

    /* donut */
    .adm-donut-wadah { display: flex; justify-content: center; margin: 4px 0 18px; }
    .adm-donut { display: grid; place-items: center; width: 168px; height: 168px; border-radius: 50%; }
    .adm-donut-isi { display: flex; flex-direction: column; align-items: center; justify-content: center; width: 110px; height: 110px; border-radius: 50%; background: #fff; box-shadow: inset 0 0 0 1px #EEF2F9; }
    .adm-donut-isi strong { color: #19365E; font-size: 28px; font-weight: 800; line-height: 1; }
    .adm-donut-isi span { color: #7A8AA0; font-size: 11px; }
    .adm-legenda { margin: 0; padding: 0; list-style: none; }
    .adm-legenda li { display: flex; align-items: center; gap: 10px; padding: 7px 0; border-bottom: 1px dashed #E6EDF8; font-size: 13px; }
    .adm-legenda li:last-child { border-bottom: 0; }
    .adm-legenda i { width: 12px; height: 12px; border-radius: 4px; flex-shrink: 0; }
    .adm-legenda span { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #3C506C; }
    .adm-legenda b { color: #19365E; }

    /* bar horizontal */
    .adm-bar-baris { margin-bottom: 16px; }
    .adm-bar-judul { display: flex; justify-content: space-between; gap: 10px; margin-bottom: 6px; font-size: 13px; color: #3C506C; }
    .adm-bar-judul b { color: #19365E; }
    .adm-bar-rel { height: 10px; border-radius: 999px; background: #EEF3FB; overflow: hidden; }
    .adm-bar-rel div { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #2F5DAA, #66B5D6); }

    /* siswa */
    .adm-siswa { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px dashed #E6EDF8; }
    .adm-siswa:last-child { border-bottom: 0; }
    .adm-peringkat { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 10px; background: #EEF3FC; color: #4A5F82; font-weight: 800; font-size: 13px; flex-shrink: 0; }
    .adm-p1 { background: #FFE9B8; color: #A8670A; } .adm-p2 { background: #E7ECF3; color: #5A6B82; } .adm-p3 { background: #F7DFCB; color: #9A5A2A; }
    .adm-siswa-nama { flex: 1; min-width: 0; }
    .adm-siswa-nama strong { display: block; color: #19365E; font-size: 13.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .adm-siswa-nama small { color: #7A8AA0; font-size: 12px; }
    .adm-siswa-poin { color: #D6483B; font-size: 20px; font-weight: 800; text-align: right; line-height: 1; }
    .adm-siswa-poin small { display: block; margin-top: 2px; color: #9AA8BC; font-size: 10.5px; font-weight: 600; }

    /* role */
    .adm-role { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px dashed #E6EDF8; }
    .adm-role:last-child { border-bottom: 0; }
    .adm-role-ikon { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 11px; background: #EEF3FC; color: #2F5DAA; }
    .adm-role-nama { flex: 1; color: #3C506C; font-weight: 600; font-size: 13.5px; }
    .adm-role-jumlah { min-width: 34px; padding: 3px 10px; border-radius: 999px; background: #2F5DAA; color: #fff; font-size: 12.5px; font-weight: 800; text-align: center; }

    /* jejak */
    .adm-jejak { display: flex; gap: 14px; padding: 0 0 16px 4px; position: relative; }
    .adm-jejak::before { content: ""; position: absolute; left: 9px; top: 18px; bottom: -2px; width: 2px; background: #E3EBF7; }
    .adm-jejak:last-child::before { display: none; }
    .adm-jejak-titik { width: 12px; height: 12px; margin-top: 5px; border-radius: 50%; background: #2F5DAA; box-shadow: 0 0 0 4px #E4EDFC; flex-shrink: 0; position: relative; z-index: 1; }
    .adm-jejak strong { color: #19365E; font-size: 13.5px; }
    .adm-jejak p { margin: 2px 0; color: #5D6E86; font-size: 12.5px; overflow-wrap: anywhere; }
    .adm-jejak small { color: #9AA8BC; font-size: 11.5px; }

    /* jalan pintas */
    .adm-pintas { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; }
    .adm-pintas-item { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border: 1px solid #E1EAF6; border-radius: 16px; background: #F8FAFE; color: #19365E; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: all .15s ease; }
    .adm-pintas-item span { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 12px; background: #fff; color: #2F5DAA; box-shadow: 0 4px 10px rgba(25,54,94,.1); transition: all .15s ease; }
    .adm-pintas-item:hover { border-color: #2F5DAA; background: #fff; transform: translateY(-2px); box-shadow: 0 12px 26px rgba(47,93,170,.16); }
    .adm-pintas-item:hover span { background: #2F5DAA; color: #fff; }

    @media (max-width: 640px) {
        .adm-hero { padding: 24px 20px; }
        .adm-hero h2 { font-size: 22px; }
        .adm-hero-kpi { width: 100%; }
        .adm-batang { gap: 8px; }
    }
</style>
@endsection
