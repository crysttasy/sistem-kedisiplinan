
@extends('layouts.app')

@section('title', 'Dashboard ' . $peran)
@section('role', $peran)
@section('heading', 'Dashboard ' . $peran)
@section('subheading', 'Ringkasan laporan pelanggaran yang Anda kirim.')

@section('content')

    {{-- SAMBUTAN PELAPOR --}}
    <section class="welcome-card pelapor-welcome">

        <div class="pelapor-welcome-content">
            <span class="welcome-label">PANEL PELAPOR</span>

            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>

            <p>
                Laporkan dugaan pelanggaran siswa dan pantau status
                pemeriksaannya melalui dashboard ini.
            </p>

            <div class="welcome-actions">
                <a href="{{ route('laporan.create') }}" class="pelapor-create-button">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Buat Laporan
                </a>
            </div>
        </div>

        <div class="pelapor-welcome-decoration" aria-hidden="true">
            <svg viewBox="0 0 180 180" fill="none">
                <path d="M48 28h58l27 27v96H48V28Z"
                    stroke="currentColor" stroke-width="2"/>
                <path d="M106 28v28h27"
                    stroke="currentColor" stroke-width="2"/>
                <path d="M67 82h47M67 98h47M67 114h30"
                    stroke="currentColor" stroke-width="3"
                    stroke-linecap="round"/>
                <circle cx="123" cy="130" r="22"
                    stroke="currentColor" stroke-width="2"/>
                <path d="M123 119v22M112 130h22"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round"/>
            </svg>
        </div>

    </section>

    {{-- STATISTIK LAPORAN --}}
    <section class="pelapor-stats-grid">

        {{-- Menunggu Pemeriksaan --}}
        <article class="pelapor-stat-card">
            <div class="pelapor-stat-top">
                <span class="pelapor-stat-icon orange">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>
                <span class="pelapor-stat-caption">DALAM PROSES</span>
            </div>

            <div class="pelapor-stat-value">
                {{ $hitung['menunggu_pemeriksaan'] ?? 0 }}
            </div>

            <div class="pelapor-stat-label">Menunggu Pemeriksaan</div>
        </article>

        {{-- Disetujui --}}
        <article class="pelapor-stat-card">
            <div class="pelapor-stat-top">
                <span class="pelapor-stat-icon green">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </span>
                <span class="pelapor-stat-caption">DISETUJUI</span>
            </div>

            <div class="pelapor-stat-value">
                {{ $hitung['disetujui'] ?? 0 }}
            </div>

            <div class="pelapor-stat-label">Disetujui</div>
        </article>

        {{-- Ditolak --}}
        <article class="pelapor-stat-card">
            <div class="pelapor-stat-top">
                <span class="pelapor-stat-icon red">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m9 9 6 6M15 9l-6 6"/>
                    </svg>
                </span>
                <span class="pelapor-stat-caption">DITOLAK</span>
            </div>

            <div class="pelapor-stat-value">
                {{ $hitung['ditolak'] ?? 0 }}
            </div>

            <div class="pelapor-stat-label">Ditolak</div>
        </article>

        {{-- Dibatalkan --}}
        <article class="pelapor-stat-card">
            <div class="pelapor-stat-top">
                <span class="pelapor-stat-icon navy">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M8 12h8"/>
                    </svg>
                </span>
                <span class="pelapor-stat-caption">DIBATALKAN</span>
            </div>

            <div class="pelapor-stat-value">
                {{ $hitung['dibatalkan'] ?? 0 }}
            </div>

            <div class="pelapor-stat-label">Dibatalkan</div>
        </article>

    </section>

    {{-- LAPORAN TERBARU --}}
    <section class="section pelapor-section">

        <div class="section-heading">
            <div>
                <h2>Laporan Terbaru</h2>
                <p class="pelapor-section-description">
                    Riwayat laporan pelanggaran yang telah Anda kirim.
                </p>
            </div>

            <a href="{{ route('laporan.index') }}" class="pelapor-view-all">
                Lihat Semua
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="panel">

            @if ($terbaru->isEmpty())

                <div class="empty-state pelapor-empty-state">

                    <div class="empty-state-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M8 3h8l4 4v14H4V3h4Z"/>
                            <path d="M8 11h8M8 15h8"/>
                        </svg>
                    </div>

                    <h3>Belum Ada Laporan</h3>

                    <p>
                        Laporan yang Anda kirim akan ditampilkan di sini.
                        Mulai buat laporan untuk mengisi daftar ini.
                    </p>

                    <a href="{{ route('laporan.create') }}"
                        class="pelapor-create-button pelapor-empty-button">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Buat Laporan
                    </a>

                </div>

            @else

                <div class="table-wrap">
                    <table class="data-table pelapor-table">

                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Jenis Pelanggaran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($terbaru as $l)
                                <tr>
                                    <td class="pelapor-student">
                                        {{ $l->siswa->nama_siswa }}
                                    </td>

                                    <td>
                                        {{ $l->jenis->nama_pelanggaran }}
                                    </td>

                                    <td>
                                        <span class="badge badge-{{ $l->status }}">
                                            {{ $l->statusLabel() }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('laporan.show', $l) }}"
                                            class="pelapor-detail-link">
                                            Detail
                                            <span aria-hidden="true">&rarr;</span>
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
