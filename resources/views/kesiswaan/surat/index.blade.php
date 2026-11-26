
@extends('layouts.app')

@section('title', 'Surat')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Manajemen Surat')
@section('subheading', 'Kelola dan pantau surat untuk pelanggaran berat siswa.')

@section('content')

<style>
/* =========================================================
   SURAT KESISWAAN — PREMIUM NAVY BLUE
========================================================= */

.surat-page {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

/* HEADER */

.surat-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    overflow: hidden;
    padding: 27px 30px;
    border: 1px solid #DCE6F3;
    border-radius: 17px;
    background: linear-gradient(115deg, #FFFFFF 0%, #F4F7FC 100%);
}

.surat-hero::after {
    position: absolute;
    top: -75px;
    right: 65px;
    width: 220px;
    height: 220px;
    border: 28px solid rgba(49, 95, 173, .045);
    border-radius: 50%;
    content: "";
    pointer-events: none;
}

.surat-hero-content {
    position: relative;
    z-index: 1;
    max-width: 620px;
}

.surat-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
    color: #315FAD;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.surat-eyebrow::before {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #4778C5;
    content: "";
}

.surat-hero h2 {
    margin: 0 0 8px;
    color: #18365F;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: -.5px;
}

.surat-hero p {
    max-width: 540px;
    margin: 0;
    color: #718096;
    font-size: 13px;
    line-height: 1.8;
}

.surat-hero-icon {
    position: relative;
    z-index: 1;
    display: flex;
    flex: 0 0 68px;
    align-items: center;
    justify-content: center;
    width: 68px;
    height: 68px;
    border: 1px solid #DCE6F3;
    border-radius: 18px;
    color: #315FAD;
    background: #FFFFFF;
    box-shadow: 0 7px 18px rgba(31, 61, 102, .07);
}

.surat-hero-icon svg {
    width: 32px;
    height: 32px;
}

/* SECTION HEADING */

.surat-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 15px;
}

.surat-section-title {
    margin: 0;
    color: #19365E;
    font-size: 16px;
    font-weight: 800;
}

.surat-section-description {
    margin: 5px 0 0;
    color: #8491A5;
    font-size: 12px;
}

/* FILTER */

.surat-filter-card {
    padding: 19px;
    border: 1px solid #E3EAF3;
    border-radius: 14px;
    background: #FFFFFF;
    box-shadow: 0 3px 12px rgba(20, 43, 75, .025);
}

.surat-filter-form {
    display: grid;
    grid-template-columns: minmax(200px, 1fr) minmax(180px, .55fr) auto auto;
    align-items: end;
    gap: 12px;
}

.surat-filter-group {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
}

.surat-filter-group label {
    color: #53657D;
    font-size: 11px;
    font-weight: 700;
}

.surat-filter-control {
    width: 100%;
    height: 43px;
    padding: 0 13px;
    border: 1px solid #DFE6EF;
    border-radius: 9px;
    outline: none;
    color: #334760;
    background: #FFFFFF;
    font-family: inherit;
    font-size: 12px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.surat-filter-control:focus {
    border-color: #6289C5;
    box-shadow: 0 0 0 3px rgba(49, 95, 173, .09);
}

.surat-search-wrap {
    position: relative;
}

.surat-search-wrap svg {
    position: absolute;
    top: 50%;
    left: 13px;
    width: 17px;
    height: 17px;
    color: #98A6B9;
    transform: translateY(-50%);
    pointer-events: none;
}

.surat-search-wrap .surat-filter-control {
    padding-left: 39px;
}

.surat-filter-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 43px;
    padding: 0 19px;
    border: 1px solid #315FAD;
    border-radius: 9px;
    color: #FFFFFF;
    background: #315FAD;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.surat-filter-button:hover {
    background: #254D91;
    transform: translateY(-1px);
}

.surat-filter-button svg {
    width: 15px;
    height: 15px;
}

.surat-reset-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 43px;
    padding: 0 15px;
    border: 1px solid #DFE6EF;
    border-radius: 9px;
    color: #64748B;
    background: #FFFFFF;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s ease, color .2s ease;
}

.surat-reset-button:hover {
    color: #315FAD;
    background: #F4F7FC;
}

/* TABLE PANEL */

.surat-table-card {
    overflow: hidden;
    border: 1px solid #E3EAF3;
    border-radius: 14px;
    background: #FFFFFF;
    box-shadow: 0 3px 14px rgba(20, 43, 75, .035);
}

.surat-table-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 19px 21px;
    border-bottom: 1px solid #EDF1F6;
}

.surat-table-top h3 {
    margin: 0;
    color: #19365E;
    font-size: 14px;
    font-weight: 800;
}

.surat-table-top p {
    margin: 4px 0 0;
    color: #8A97A9;
    font-size: 11px;
}

.surat-table-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border: 1px solid #E1EAF7;
    border-radius: 7px;
    color: #315FAD;
    background: #F3F7FD;
    font-size: 10px;
    font-weight: 800;
}

.surat-table-label svg {
    width: 13px;
    height: 13px;
}

/* TABLE */

.surat-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.surat-table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
}

.surat-table thead th {
    padding: 13px 17px;
    border-bottom: 1px solid #E9EEF5;
    color: #8794A7;
    background: #F8FAFD;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .65px;
    text-align: left;
    text-transform: uppercase;
}

.surat-table tbody td {
    padding: 15px 17px;
    border-bottom: 1px solid #F0F3F7;
    color: #52647B;
    font-size: 12px;
    vertical-align: middle;
}

.surat-table tbody tr {
    transition: background .18s ease;
}

.surat-table tbody tr:hover {
    background: #F8FAFE;
}

.surat-table tbody tr:last-child td {
    border-bottom: 0;
}

.surat-number {
    color: #315FAD !important;
    font-size: 11px !important;
    font-weight: 800;
}

.surat-student {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #263F60;
    font-weight: 700;
}

.surat-student-avatar {
    display: flex;
    flex: 0 0 32px;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: 1px solid #E1EAF7;
    border-radius: 9px;
    color: #315FAD;
    background: #F1F5FC;
    font-size: 12px;
    font-weight: 800;
}

.surat-subject {
    max-width: 260px;
    overflow: hidden;
    color: #596B82;
    text-overflow: ellipsis;
}

.surat-date {
    color: #718096;
    font-size: 11px;
}

/* STATUS */

.surat-table .badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 10px;
    border: 1px solid transparent;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

/* ACTION */

.surat-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 33px;
    padding: 0 11px;
    border: 1px solid #DCE6F3;
    border-radius: 7px;
    color: #315FAD;
    background: #F7F9FD;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s ease;
}

.surat-action:hover {
    border-color: #315FAD;
    color: #FFFFFF;
    background: #315FAD;
}

.surat-action svg {
    width: 14px;
    height: 14px;
}

/* EMPTY STATE */

.surat-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 300px;
    padding: 35px 20px;
    text-align: center;
}

.surat-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 66px;
    height: 66px;
    margin-bottom: 17px;
    border: 1px solid #E1EAF7;
    border-radius: 19px;
    color: #527AB6;
    background: #F2F6FC;
}

.surat-empty-icon svg {
    width: 30px;
    height: 30px;
}

.surat-empty h3 {
    margin: 0 0 8px;
    color: #274467;
    font-size: 16px;
    font-weight: 800;
}

.surat-empty p {
    max-width: 390px;
    margin: 0;
    color: #8A97A9;
    font-size: 12px;
    line-height: 1.8;
}

/* PAGINATION */

.surat-pagination {
    display: flex;
    justify-content: flex-end;
    margin-top: 2px;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .surat-filter-form {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 600px) {
    .surat-hero {
        padding: 22px 19px;
    }

    .surat-hero h2 {
        font-size: 19px;
    }

    .surat-hero p {
        font-size: 12px;
    }

    .surat-hero-icon {
        flex-basis: 48px;
        width: 48px;
        height: 48px;
        border-radius: 13px;
    }

    .surat-hero-icon svg {
        width: 24px;
        height: 24px;
    }

    .surat-filter-card {
        padding: 15px;
    }

    .surat-filter-form {
        grid-template-columns: 1fr;
    }

    .surat-filter-button,
    .surat-reset-button {
        width: 100%;
    }

    .surat-table-top {
        align-items: flex-start;
        padding: 16px;
    }

    .surat-pagination {
        justify-content: center;
    }
}
</style>

<div class="surat-page">

    {{-- HERO HEADER --}}
    <section class="surat-hero">
        <div class="surat-hero-content">
            <div class="surat-eyebrow">
                Administrasi Kesiswaan
            </div>

            <h2>Pengelolaan Surat Siswa</h2>

            <p>
                Pusat pengelolaan surat untuk penanganan pelanggaran
                berat siswa. Pantau nomor surat, identitas siswa,
                perihal, tanggal, dan status penerbitan dalam satu halaman.
            </p>
        </div>

        <div class="surat-hero-icon">
            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6"/>
                <path d="M8 13h8"/>
                <path d="M8 17h8"/>
                <path d="M8 9h1"/>
            </svg>
        </div>
    </section>

    {{-- FILTER SECTION --}}
    <section>
        <div class="surat-section-heading">
            <div>
                <h2 class="surat-section-title">Pencarian Surat</h2>
                <p class="surat-section-description">
                    Temukan surat berdasarkan nama siswa, nomor surat, atau status.
                </p>
            </div>
        </div>

        <div class="surat-filter-card">
            <form method="GET" action="{{ url()->current() }}" class="surat-filter-form">

                <div class="surat-filter-group">
                    <label for="cari">Kata Kunci</label>

                    <div class="surat-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-4-4"/>
                        </svg>

                        <input
                            type="text"
                            id="cari"
                            name="cari"
                            value="{{ $cari }}"
                            class="surat-filter-control"
                            placeholder="Cari nama siswa atau nomor surat..."
                        >
                    </div>
                </div>

                <div class="surat-filter-group">
                    <label for="status">Status Surat</label>

                    <select
                        name="status"
                        id="status"
                        class="surat-filter-control"
                    >
                        <option value="semua">Semua Status</option>

                        @foreach ($label as $nilai => $teks)
                            <option
                                value="{{ $nilai }}"
                                @selected($status === $nilai)
                            >
                                {{ $teks }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="surat-filter-button">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 7h16"/>
                        <path d="M7 12h10"/>
                        <path d="M10 17h4"/>
                    </svg>
                    Terapkan
                </button>

                <a
                    href="{{ url()->current() }}"
                    class="surat-reset-button"
                >
                    Reset
                </a>

            </form>
        </div>
    </section>

    {{-- TABLE SECTION --}}
    <section>
        <div class="surat-section-heading">
            <div>
                <h2 class="surat-section-title">Daftar Surat</h2>
                <p class="surat-section-description">
                    Informasi surat yang telah tercatat dalam sistem.
                </p>
            </div>
        </div>

        <div class="surat-table-card">

            <div class="surat-table-top">
                <div>
                    <h3>Data Surat Kesiswaan</h3>
                    <p>Daftar surat berdasarkan hasil pencarian dan filter.</p>
                </div>

                <div class="surat-table-label">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M8 6h13"/>
                        <path d="M8 12h13"/>
                        <path d="M8 18h13"/>
                        <path d="M3 6h.01"/>
                        <path d="M3 12h.01"/>
                        <path d="M3 18h.01"/>
                    </svg>
                    Data Surat
                </div>
            </div>

            @if ($data->isEmpty())

                {{-- EMPTY STATE --}}
                <div class="surat-empty">
                    <div class="surat-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                            <path d="M9 13h6"/>
                            <path d="M9 17h4"/>
                        </svg>
                    </div>

                    <h3>Belum Ada Surat</h3>

                    <p>
                        Belum terdapat surat yang sesuai dengan data pencarian.
                        Surat dibuat melalui halaman Detail Poin siswa
                        setelah konsekuensi berat ditetapkan.
                    </p>
                </div>

            @else

                {{-- DATA TABLE --}}
                <div class="surat-table-wrap">
                    <table class="surat-table">
                        <thead>
                            <tr>
                                <th>Nomor Surat</th>
                                <th>Nama Siswa</th>
                                <th>Perihal</th>
                                <th>Tanggal Surat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($data as $r)
                                <tr>
                                    <td class="surat-number">
                                        {{ $r->nomor_surat }}
                                    </td>

                                    <td>
                                        <div class="surat-student">
                                            <div class="surat-student-avatar">
                                                {{ strtoupper(mb_substr($r->nama_siswa ?? '-', 0, 1)) }}
                                            </div>

                                            <span>{{ $r->nama_siswa }}</span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="surat-subject" title="{{ $r->perihal }}">
                                            {{ $r->perihal }}
                                        </div>
                                    </td>

                                    <td class="surat-date">
                                        {{ \Carbon\Carbon::parse($r->tanggal_surat)->translatedFormat('d M Y') }}
                                    </td>

                                    <td>
                                        <span class="badge badge-{{ $r->status === 'diterbitkan' ? 'disetujui' : 'menunggu_pemeriksaan' }}">
                                            {{ $label[$r->status] ?? $r->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('kesiswaan.surat.show', $r->id) }}"
                                            class="surat-action"
                                        >
                                            <svg viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            Detail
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

    {{-- PAGINATION --}}
    <div class="surat-pagination">
        {{ $data->appends(request()->query())->links('pagination::default') }}
    </div>

</div>

@endsection
