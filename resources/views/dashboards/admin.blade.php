
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('role', 'Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan data master dan akun pengguna sistem.')

@section('content')

    {{-- SAMBUTAN ADMIN --}}
    <section class="welcome-card admin-welcome">
        <div class="admin-welcome-content">
            <span class="welcome-label">PANEL ADMINISTRATOR</span>

            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>

            <p>
                Kelola data master, aturan kedisiplinan, akun pengguna,
                dan konfigurasi sistem melalui panel administrator.
            </p>
        </div>

        <div class="admin-welcome-decoration" aria-hidden="true">
            <svg viewBox="0 0 180 180" fill="none">
                <rect x="35" y="35" width="110" height="110" rx="24"
                    stroke="currentColor" stroke-width="2"/>
                <path d="M65 75H115M65 90H115M65 105H100"
                    stroke="currentColor" stroke-width="3"
                    stroke-linecap="round"/>
                <circle cx="125" cy="125" r="20"
                    stroke="currentColor" stroke-width="2"/>
                <path d="M116 125L123 132L135 117"
                    stroke="currentColor" stroke-width="3"
                    stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    {{-- STATISTIK UTAMA --}}
    <section class="admin-stats-grid">

        {{-- Siswa Aktif --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-icon blue">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
                <span class="admin-stat-caption">DATA SISWA</span>
            </div>

            <div class="admin-stat-value">{{ $stat['siswa'] }}</div>
            <div class="admin-stat-label">Siswa Aktif</div>
        </article>

        {{-- Guru Aktif --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-icon green">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 3L3 8l9 5 9-5-9-5Z"/>
                        <path d="M7 10.2V16c3 2.5 7 2.5 10 0v-5.8"/>
                        <path d="M21 8v6"/>
                    </svg>
                </span>
                <span class="admin-stat-caption">DATA GURU</span>
            </div>

            <div class="admin-stat-value">{{ $stat['guru'] }}</div>
            <div class="admin-stat-label">Guru Aktif</div>
        </article>

        {{-- Akun Aktif --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-icon orange">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <circle cx="9" cy="11" r="2"/>
                        <path d="M6 16c.7-1.3 1.7-2 3-2s2.3.7 3 2"/>
                        <path d="M15 10h3M15 14h3"/>
                    </svg>
                </span>
                <span class="admin-stat-caption">PENGGUNA SISTEM</span>
            </div>

            <div class="admin-stat-value">{{ $stat['akun'] }}</div>
            <div class="admin-stat-label">Akun Aktif</div>
        </article>

        {{-- Laporan Menunggu --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-icon red">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>
                <span class="admin-stat-caption">PERLU DIPANTAU</span>
            </div>

            <div class="admin-stat-value">{{ $stat['menunggu'] }}</div>
            <div class="admin-stat-label">Laporan Menunggu</div>
        </article>

        {{-- Pelanggaran Bulan Ini --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-icon navy">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M8 2v4M16 2v4"/>
                        <rect x="3" y="4" width="18" height="18" rx="3"/>
                        <path d="M3 10h18"/>
                        <path d="M8 14h3M8 18h3M15 14h1"/>
                    </svg>
                </span>
                <span class="admin-stat-caption">PERIODE BULAN INI</span>
            </div>

            <div class="admin-stat-value">{{ $stat['bulan_ini'] }}</div>
            <div class="admin-stat-label">Pelanggaran Bulan Ini</div>
        </article>

    </section>

    {{-- PERLU PERHATIAN --}}
    @if (count($perhatian))
        <section class="section admin-section">

            <div class="section-heading">
                <div>
                    <h2>Perlu Perhatian</h2>
                    <p class="admin-section-description">
                        Informasi yang membutuhkan tindak lanjut administrator.
                    </p>
                </div>

                <span class="admin-section-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 3 2.8 20h18.4L12 3Z"/>
                        <path d="M12 9v5M12 17h.01"/>
                    </svg>
                </span>
            </div>

            <div class="panel attention-panel">
                @foreach ($perhatian as $p)
                    <div class="attention-item">
                        <div class="attention-content">
                            <span class="attention-indicator"></span>
                            <span>{{ $p['teks'] }}</span>
                        </div>

                        <a href="{{ route($p['route']) }}" class="attention-link">
                            {{ $p['label'] }}
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                @endforeach
            </div>

        </section>
    @endif

    {{-- AKUN AKTIF PER ROLE --}}
    <section class="section admin-section">

        <div class="section-heading">
            <div>
                <h2>Akun Aktif per Role</h2>
                <p class="admin-section-description">
                    Ringkasan jumlah pengguna aktif berdasarkan hak akses.
                </p>
            </div>

            <span class="admin-section-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M20 8v6M17 11h6"/>
                </svg>
            </span>
        </div>

        <div class="panel">
            <div class="table-wrap">
                <table class="data-table admin-table">

                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Jumlah Akun Aktif</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($perRole as $r)
                            <tr>
                                <td>
                                    <span class="admin-role-name">
                                        {{ $r->nama_role }}
                                    </span>
                                </td>

                                <td>
                                    <span class="role-count">
                                        {{ $r->jumlah }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="table-empty">
                                    Belum ada data akun berdasarkan role.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </section>

    {{-- AKTIVITAS TERBARU --}}
    <section class="section admin-section">

        <div class="section-heading">
            <div>
                <h2>Aktivitas Terbaru</h2>
                <p class="admin-section-description">
                    Riwayat aktivitas pengguna dalam sistem.
                </p>
            </div>

            <a href="{{ route('admin.log-aktivitas.index') }}"
                class="admin-view-all">
                Lihat Semua
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="panel">

            @if ($aktivitas->isEmpty())

                <div class="empty-state">
                    <div class="empty-state-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M12 8v4l3 2"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>

                    <h3>Belum Ada Aktivitas</h3>

                    <p>
                        Login, logout, dan penerbitan surat
                        akan tercatat di sini.
                    </p>
                </div>

            @else

                <div class="table-wrap">
                    <table class="data-table admin-table">

                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Aktivitas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($aktivitas as $a)
                                <tr>
                                    <td class="activity-time">
                                        {{ \Carbon\Carbon::parse($a->waktu_aktivitas)->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="admin-activity-user">
                                        {{ $a->nama_pengguna ?: '-' }}
                                    </td>

                                    <td>
                                        {{ $a->aktivitas }}
                                    </td>

                                    <td class="admin-activity-description">
                                        {{ $a->deskripsi ?: '-' }}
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
