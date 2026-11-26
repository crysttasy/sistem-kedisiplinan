
@extends('layouts.app')

@section('title', 'Dashboard Wali Kelas')
@section('role', 'Wali Kelas')
@section('heading', 'Dashboard Wali Kelas')
@section('subheading', 'Pusat informasi kedisiplinan dan surat resmi kelas Anda.')

@section('content')

    {{-- SAMBUTAN WALI KELAS --}}
    <section class="welcome-card walikelas-welcome">

        <div class="walikelas-welcome-content">
            <span class="welcome-label">PANEL WALI KELAS</span>

            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>

            <p>
                Pantau perkembangan kedisiplinan siswa di kelas Anda
                dan akses surat resmi yang diterbitkan oleh bagian Kesiswaan.
            </p>

            <div class="welcome-actions">
                <a href="{{ route('walikelas.surat.index') }}"
                    class="walikelas-primary-button">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5v-12Z"/>
                        <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                        <path d="M8 7h8M8 10h8"/>
                    </svg>
                    Lihat Surat dari Kesiswaan
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="walikelas-welcome-decoration" aria-hidden="true">
            <svg viewBox="0 0 180 180" fill="none">
                <rect x="35" y="35" width="110" height="110" rx="18"
                    stroke="currentColor" stroke-width="2"/>
                <path d="M58 66h64M58 87h64M58 108h40"
                    stroke="currentColor" stroke-width="3"
                    stroke-linecap="round"/>
                <path d="m105 126 12 12 25-28"
                    stroke="currentColor" stroke-width="3"
                    stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

    </section>

    {{-- AKSES INFORMASI --}}
    <section class="section walikelas-section">

        <div class="section-heading">
            <div>
                <h2>Akses Informasi</h2>
                <p class="walikelas-section-description">
                    Informasi dan layanan yang dapat diakses oleh Wali Kelas.
                </p>
            </div>
        </div>

        <div class="walikelas-info-grid">

            {{-- PEMANTAUAN KEDISIPLINAN --}}
            <article class="panel walikelas-info-card">

                <div class="walikelas-info-icon blue">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 19V5M4 19h16"/>
                        <path d="m7 15 4-4 3 2 5-6"/>
                        <path d="M16 7h3v3"/>
                    </svg>
                </div>

                <div class="walikelas-info-content">
                    <span class="walikelas-info-label">INFORMASI KELAS</span>

                    <h3>Pemantauan Kedisiplinan</h3>

                    <p>
                        Gunakan informasi kedisiplinan siswa sebagai
                        bahan evaluasi dan pembinaan di kelas.
                    </p>
                </div>

            </article>

            {{-- SURAT KESISWAAN --}}
            <article class="panel walikelas-info-card">

                <div class="walikelas-info-icon green">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                </div>

                <div class="walikelas-info-content">
                    <span class="walikelas-info-label">SURAT RESMI</span>

                    <h3>Surat dari Kesiswaan</h3>

                    <p>
                        Baca dan periksa surat resmi yang diterbitkan
                        oleh bagian Kesiswaan terkait kedisiplinan siswa.
                    </p>

                    <a href="{{ route('walikelas.surat.index') }}"
                        class="walikelas-info-link">
                        Buka Daftar Surat
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

            </article>

        </div>

    </section>

@endsection
