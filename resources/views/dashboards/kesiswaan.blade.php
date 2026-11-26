
@extends('layouts.app')

@section('title', 'Dashboard Kesiswaan')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Dashboard Kesiswaan')
@section('subheading', 'Pusat pengelolaan dan pengawasan kedisiplinan siswa.')

@section('content')

    {{-- SAMBUTAN KESISWAAN --}}
    <section class="welcome-card kesiswaan-welcome">
        <div class="kesiswaan-welcome-content">
            <span class="welcome-label">PANEL KESISWAAN</span>

            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>

            <p>
                Periksa laporan, tetapkan keputusan, pantau poin,
                dan kelola tindak lanjut pelanggaran siswa.
            </p>
        </div>

        <div class="kesiswaan-welcome-decoration" aria-hidden="true">
            <svg viewBox="0 0 180 180" fill="none">
                <path d="M90 20L145 42V83C145 119 122 145 90 160C58 145 35 119 35 83V42L90 20Z"
                    stroke="currentColor" stroke-width="2"/>
                <path d="M65 88L82 105L117 68"
                    stroke="currentColor" stroke-width="4"
                    stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    {{-- STATISTIK UTAMA --}}
    <section class="kesiswaan-stats-grid">

        {{-- Menunggu Pemeriksaan --}}
        <article class="kesiswaan-stat-card">
            <div class="kesiswaan-stat-top">
                <span class="kesiswaan-stat-icon orange">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>
                <span class="kesiswaan-stat-caption">TINDAK LANJUT</span>
            </div>

            <div class="kesiswaan-stat-value">
                {{ $hitung['menunggu_pemeriksaan'] ?? 0 }}
            </div>

            <div class="kesiswaan-stat-label">Menunggu Pemeriksaan</div>
        </article>

        {{-- Total Pelanggaran Resmi --}}
        <article class="kesiswaan-stat-card">
            <div class="kesiswaan-stat-top">
                <span class="kesiswaan-stat-icon blue">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8l-5-5H8Z"/>
                        <path d="M14 3v5h5M8 13h8M8 17h8"/>
                    </svg>
                </span>
                <span class="kesiswaan-stat-caption">DATA RESMI</span>
            </div>

            <div class="kesiswaan-stat-value">{{ $totalPelanggaran }}</div>

            <div class="kesiswaan-stat-label">Total Pelanggaran Resmi</div>
        </article>

        {{-- Laporan Disetujui --}}
        <article class="kesiswaan-stat-card">
            <div class="kesiswaan-stat-top">
                <span class="kesiswaan-stat-icon green">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </span>
                <span class="kesiswaan-stat-caption">DISETUJUI</span>
            </div>

            <div class="kesiswaan-stat-value">
                {{ $hitung['disetujui'] ?? 0 }}
            </div>

            <div class="kesiswaan-stat-label">Laporan Disetujui</div>
        </article>

        {{-- Laporan Ditolak --}}
        <article class="kesiswaan-stat-card">
            <div class="kesiswaan-stat-top">
                <span class="kesiswaan-stat-icon red">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m9 9 6 6M15 9l-6 6"/>
                    </svg>
                </span>
                <span class="kesiswaan-stat-caption">DITOLAK</span>
            </div>

            <div class="kesiswaan-stat-value">
                {{ $hitung['ditolak'] ?? 0 }}
            </div>

            <div class="kesiswaan-stat-label">Laporan Ditolak</div>
        </article>

    </section>

    {{-- LAPORAN MENUNGGU PEMERIKSAAN --}}
    <section class="section kesiswaan-section">

        <div class="section-heading">
            <div>
                <h2>Laporan Menunggu Pemeriksaan</h2>
                <p class="kesiswaan-section-description">
                    Daftar laporan yang membutuhkan pemeriksaan dan keputusan Kesiswaan.
                </p>
            </div>

            <a href="{{ route('kesiswaan.laporan.index') }}"
                class="kesiswaan-view-all">
                Lihat Semua
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="panel">

            @if ($menunggu->isEmpty())

                <div class="empty-state kesiswaan-empty-state">
                    <div class="empty-state-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </div>

                    <h3>Tidak Ada Laporan Baru</h3>

                    <p>
                        Semua laporan sudah diperiksa.
                        Laporan baru yang masuk akan ditampilkan di sini.
                    </p>
                </div>

            @else

                <div class="table-wrap">
                    <table class="data-table kesiswaan-table">

                        <thead>
                            <tr>
                                <th>Waktu Dilaporkan</th>
                                <th>Siswa</th>
                                <th>Jenis Pelanggaran</th>
                                <th class="kesiswaan-action-heading">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($menunggu as $l)
                                <tr>
                                    <td class="kesiswaan-time">
                                        {{ $l->waktu_dilaporkan->translatedFormat('d M Y H:i') }}
                                    </td>

                                    <td class="kesiswaan-student">
                                        {{ $l->siswa->nama_siswa }}
                                    </td>

                                    <td>
                                        {{ $l->jenis->nama_pelanggaran }}
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('kesiswaan.laporan.show', $l) }}"
                                            class="kesiswaan-action"
                                        >
                                            <span>Periksa</span>
                                            <svg viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path d="M5 12h14M13 6l6 6-6 6"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @endif

        </div>

    </section>

@endsection
