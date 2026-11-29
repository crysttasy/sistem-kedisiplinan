
@extends('layouts.app')

@section('title', 'Buat Surat')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Buat Surat')
@section('subheading', 'Proses pembuatan surat administrasi kesiswaan.')

@section('content')

<style>
/* =========================================================
   CREATE SURAT — PREMIUM NAVY BLUE
========================================================= */

.create-surat-page {
    display: flex;
    flex-direction: column;
    gap: 21px;
}

/* HERO */

.create-surat-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    overflow: hidden;
    padding: 26px 29px;
    border: 1px solid #DCE6F3;
    border-radius: 16px;
    background: linear-gradient(115deg, #FFFFFF, #F3F7FD);
}

.create-surat-hero::after {
    position: absolute;
    top: -90px;
    right: 65px;
    width: 220px;
    height: 220px;
    border: 28px solid rgba(49, 95, 173, .045);
    border-radius: 50%;
    content: "";
    pointer-events: none;
}

.create-surat-hero-content {
    position: relative;
    z-index: 1;
}

.create-surat-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
    color: #315FAD;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
    text-transform: uppercase;
}

.create-surat-eyebrow::before {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #4778C5;
    content: "";
}

.create-surat-hero h2 {
    margin: 0 0 8px;
    color: #19365E;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.4px;
}

.create-surat-hero p {
    max-width: 570px;
    margin: 0;
    color: #718096;
    font-size: 12px;
    line-height: 1.8;
}

.create-surat-hero-icon {
    position: relative;
    z-index: 1;
    display: flex;
    flex: 0 0 65px;
    align-items: center;
    justify-content: center;
    width: 65px;
    height: 65px;
    border: 1px solid #DCE6F3;
    border-radius: 17px;
    color: #315FAD;
    background: #FFFFFF;
    box-shadow: 0 6px 18px rgba(31, 61, 102, .06);
}

.create-surat-hero-icon svg {
    width: 30px;
    height: 30px;
}

/* STEP INDICATOR */

.create-surat-steps {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
}

.create-surat-step {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    padding: 12px;
    border: 1px solid #E3EAF3;
    border-radius: 11px;
    background: #FFFFFF;
}

.create-surat-step-number {
    display: flex;
    flex: 0 0 29px;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    border-radius: 8px;
    color: #315FAD;
    background: #EDF3FC;
    font-size: 11px;
    font-weight: 800;
}

.create-surat-step-text {
    min-width: 0;
    overflow: hidden;
    color: #61728A;
    font-size: 10px;
    font-weight: 700;
    text-overflow: ellipsis;
}

/* CARD */

.create-surat-card {
    overflow: hidden;
    border: 1px solid #E3EAF3;
    border-radius: 14px;
    background: #FFFFFF;
    box-shadow: 0 3px 14px rgba(20, 43, 75, .035);
}

.create-surat-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 21px;
    border-bottom: 1px solid #EDF1F6;
}

.create-surat-card-icon {
    display: flex;
    flex: 0 0 37px;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    border: 1px solid #E1EAF7;
    border-radius: 10px;
    color: #315FAD;
    background: #F2F6FC;
}

.create-surat-card-icon svg {
    width: 18px;
    height: 18px;
}

.create-surat-card-heading {
    min-width: 0;
}

.create-surat-card-heading h3 {
    margin: 0;
    color: #19365E;
    font-size: 13px;
    font-weight: 800;
}

.create-surat-card-heading p {
    margin: 4px 0 0;
    color: #8A97A9;
    font-size: 11px;
    line-height: 1.5;
}

.create-surat-card-body {
    padding: 21px;
}

/* FORM */

.create-surat-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}

.create-surat-field label,
.create-surat-label {
    color: #465B76;
    font-size: 11px;
    font-weight: 800;
}

.create-surat-required {
    color: #D65B55;
}

.create-surat-control {
    width: 100%;
    min-height: 44px;
    padding: 10px 13px;
    border: 1px solid #DFE6EF;
    border-radius: 9px;
    outline: none;
    color: #334760;
    background: #FFFFFF;
    font-family: inherit;
    font-size: 12px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.create-surat-control:focus {
    border-color: #6289C5;
    box-shadow: 0 0 0 3px rgba(49, 95, 173, .09);
}

.create-surat-control:disabled {
    color: #94A3B8;
    background: #F7F9FC;
    cursor: not-allowed;
}

.create-surat-hint {
    color: #8A97A9;
    font-size: 10px;
    line-height: 1.7;
}

.create-surat-error {
    color: #C84B42;
    font-size: 11px;
    font-weight: 600;
}

/* STUDENT SELECT */

.create-surat-student-select {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: end;
    gap: 13px;
}

.create-surat-primary-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 0 19px;
    border: 1px solid #315FAD;
    border-radius: 9px;
    color: #FFFFFF;
    background: #315FAD;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.create-surat-primary-button:hover {
    background: #254D91;
    transform: translateY(-1px);
}

.create-surat-primary-button svg {
    width: 15px;
    height: 15px;
}

/* INFO BOX */

.create-surat-info {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 15px;
    padding: 12px 14px;
    border: 1px solid #DFEAF8;
    border-radius: 9px;
    color: #55708F;
    background: #F5F8FD;
    font-size: 11px;
    line-height: 1.7;
}

.create-surat-info svg {
    flex: 0 0 16px;
    width: 16px;
    height: 16px;
    margin-top: 1px;
    color: #4778B9;
}

/* VIOLATION LIST */

.create-surat-violation-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.create-surat-violation {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 13px 14px;
    border: 1px solid #E5EBF3;
    border-radius: 10px;
    background: #FFFFFF;
    cursor: pointer;
    transition: border-color .18s ease, background .18s ease;
}

.create-surat-violation:hover {
    border-color: #B9CBE5;
    background: #F8FAFD;
}

.create-surat-violation input {
    flex: 0 0 16px;
    width: 16px;
    height: 16px;
    margin: 2px 0 0;
    accent-color: #315FAD;
    cursor: pointer;
}

.create-surat-violation-content {
    display: flex;
    flex: 1;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.create-surat-violation-name {
    color: #354C69;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.5;
}

.create-surat-violation-date {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #8A97A9;
    font-size: 10px;
}

.create-surat-violation-date svg {
    width: 12px;
    height: 12px;
}

.create-surat-empty-violation {
    padding: 19px;
    border: 1px dashed #D9E2ED;
    border-radius: 10px;
    color: #8190A4;
    background: #FAFBFD;
    font-size: 11px;
    line-height: 1.8;
}

/* GRID */

.create-surat-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 19px;
}

/* FORM ACTIONS */

.create-surat-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 21px;
    border-top: 1px solid #EDF1F6;
    background: #FBFCFE;
}

.create-surat-action-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 16px;
    border: 1px solid #DCE4EE;
    border-radius: 9px;
    color: #53657D;
    background: #FFFFFF;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.create-surat-action-button:hover {
    background: #F1F5FA;
}

.create-surat-action-button svg {
    width: 15px;
    height: 15px;
}

.create-surat-action-draft {
    border-color: #C9D7EA;
    color: #315FAD;
    background: #F5F8FD;
}

.create-surat-action-draft:hover {
    border-color: #315FAD;
    background: #EAF1FB;
}

.create-surat-action-publish {
    border-color: #315FAD;
    color: #FFFFFF;
    background: #315FAD;
}

.create-surat-action-publish:hover {
    border-color: #254D91;
    background: #254D91;
}

.create-surat-action-button:focus-visible {
    outline: 2px solid #7FA4D8;
    outline-offset: 3px;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .create-surat-steps {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .create-surat-hero {
        padding: 21px 18px;
    }

    .create-surat-hero h2 {
        font-size: 19px;
    }

    .create-surat-hero p {
        font-size: 11px;
    }

    .create-surat-hero-icon {
        flex-basis: 47px;
        width: 47px;
        height: 47px;
    }

    .create-surat-hero-icon svg {
        width: 23px;
        height: 23px;
    }

    .create-surat-steps {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .create-surat-step {
        padding: 10px;
    }

    .create-surat-student-select {
        grid-template-columns: 1fr;
    }

    .create-surat-student-select button {
        width: 100%;
    }

    .create-surat-grid {
        grid-template-columns: 1fr;
    }

    .create-surat-card-body {
        padding: 17px;
    }

    .create-surat-actions {
        flex-direction: column;
        align-items: stretch;
        padding: 16px;
    }

    .create-surat-action-button {
        width: 100%;
    }
}
</style>

<div class="create-surat-page">

    {{-- HERO --}}
    <section class="create-surat-hero">
        <div class="create-surat-hero-content">
            <div class="create-surat-eyebrow">
                Administrasi Kesiswaan
            </div>

            <h2>Pembuatan Surat Siswa</h2>

            <p>
                Lengkapi informasi siswa, pilih catatan pelanggaran,
                tentukan template, dan pilih penandatangan untuk
                membuat surat administrasi kesiswaan.
            </p>
        </div>

        <div class="create-surat-hero-icon">
            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6"/>
                <path d="M8 13h8"/>
                <path d="M8 17h5"/>
                <path d="M8 9h1"/>
            </svg>
        </div>
    </section>

    {{-- STEP INDICATOR --}}
    <div class="create-surat-steps">
        <div class="create-surat-step">
            <span class="create-surat-step-number">01</span>
            <span class="create-surat-step-text">Pilih Siswa</span>
        </div>

        <div class="create-surat-step">
            <span class="create-surat-step-number">02</span>
            <span class="create-surat-step-text">Pelanggaran</span>
        </div>

        <div class="create-surat-step">
            <span class="create-surat-step-number">03</span>
            <span class="create-surat-step-text">Template Surat</span>
        </div>

        <div class="create-surat-step">
            <span class="create-surat-step-number">04</span>
            <span class="create-surat-step-text">Penandatangan</span>
        </div>

        <div class="create-surat-step">
            <span class="create-surat-step-number">05</span>
            <span class="create-surat-step-text">Tanggal Surat</span>
        </div>
    </div>

    {{-- PILIH SISWA --}}
    <section class="create-surat-card">

        <div class="create-surat-card-header">
            <div class="create-surat-card-icon">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="9" cy="8" r="4"/>
                    <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                    <path d="M19 8v6"/>
                    <path d="M16 11h6"/>
                </svg>
            </div>

            <div class="create-surat-card-heading">
                <h3>01. Identitas Siswa</h3>
                <p>Pilih siswa yang memiliki catatan pelanggaran.</p>
            </div>
        </div>

        <div class="create-surat-card-body">

            <form
                method="GET"
                action="{{ route('kesiswaan.surat.create') }}"
            >
                <div class="create-surat-student-select">

                    <div class="create-surat-field">
                        <label for="siswa_id_pilih">
                            Siswa <span class="create-surat-required">*</span>
                        </label>

                        <select
                            id="siswa_id_pilih"
                            name="siswa_id"
                            class="create-surat-control"
                            required
                        >
                            <option value="">-- Pilih siswa --</option>

                            @foreach ($siswaList as $s)
                                <option
                                    value="{{ $s->siswa_id }}"
                                    @selected($siswaId == $s->siswa_id)
                                >
                                    {{ $s->nama_kelas }} -
                                    {{ $s->nama_siswa }}
                                    ({{ $s->nis }})
                                </option>
                            @endforeach
                        </select>

                        <span class="create-surat-hint">
                            @if ($siswaList->isEmpty())
                                Belum ada siswa dengan konsekuensi tingkat Berat. Tetapkan konsekuensi
                                lebih dulu lewat menu Poin Siswa. Pastikan juga Admin sudah mengisi
                                Master Konsekuensi (tingkat Berat) dan Aturan Konsekuensi untuk periode aktif.
                            @else
                                Hanya siswa dengan konsekuensi tingkat Berat yang ditampilkan dalam daftar.
                            @endif
                        </span>
                    </div>

                    <button type="submit" class="create-surat-primary-button">
                        Tampilkan Pelanggaran

                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>

                </div>
            </form>

            <div class="create-surat-info">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 11v5"/>
                    <path d="M12 8h.01"/>
                </svg>

                <span>
                    Pilih siswa terlebih dahulu untuk menampilkan
                    riwayat pelanggaran yang dapat dilampirkan
                    ke dalam surat.
                </span>
            </div>

        </div>
    </section>

    {{-- FORM SURAT --}}
    @if ($siswaId)

        <form
            method="POST"
            action="{{ route('kesiswaan.surat.store') }}"
            class="create-surat-card"
            id="createSuratForm"
        >
            @csrf

            <input type="hidden" name="siswa_id" value="{{ $siswaId }}">

            {{-- PELANGGARAN --}}
            <div class="create-surat-card-header">
                <div class="create-surat-card-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 3 2.5 20h19L12 3z"/>
                        <path d="M12 9v5"/>
                        <path d="M12 17h.01"/>
                    </svg>
                </div>

                <div class="create-surat-card-heading">
                    <h3>02. Pelanggaran yang Dilampirkan</h3>
                    <p>Pilih catatan pelanggaran yang akan dimasukkan ke surat.</p>
                </div>
            </div>

            <div class="create-surat-card-body">

                @forelse ($pelanggaran as $p)
                    <div class="create-surat-violation-list">

                        <label class="create-surat-violation">
                            <input
                                type="checkbox"
                                name="riwayat_pelanggaran_ids[]"
                                value="{{ $p->id }}"
                                @checked(in_array(
                                    $p->id,
                                    old('riwayat_pelanggaran_ids', [])
                                ))
                            >

                            <span class="create-surat-violation-content">
                                <span class="create-surat-violation-name">
                                    {{ $p->nama_pelanggaran }}
                                </span>

                                <span class="create-surat-violation-date">
                                    <svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path d="M16 3v4M8 3v4M3 10h18"/>
                                    </svg>

                                    {{ \Carbon\Carbon::parse($p->waktu_kejadian)->translatedFormat('d M Y') }}
                                </span>
                            </span>
                        </label>

                    </div>
                @empty

                    <div class="create-surat-empty-violation">
                        Belum ada catatan pelanggaran untuk siswa ini.
                        Silakan periksa kembali data pelanggaran siswa
                        sebelum melanjutkan pembuatan surat.
                    </div>

                @endforelse

                @error('riwayat_pelanggaran_ids')
                    <div class="create-surat-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- TEMPLATE DAN PENANDATANGAN --}}
            <div class="create-surat-card-header">
                <div class="create-surat-card-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 4h16v16H4z"/>
                        <path d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </div>

                <div class="create-surat-card-heading">
                    <h3>03–04. Format dan Pengesahan Surat</h3>
                    <p>Tentukan template surat dan pejabat yang menandatangani.</p>
                </div>
            </div>

            <div class="create-surat-card-body">

                <div class="create-surat-grid">

                    <div class="create-surat-field">
                        <label for="template_surat_id">
                            Template Surat
                            <span class="create-surat-required">*</span>
                        </label>

                        <select
                            id="template_surat_id"
                            name="template_surat_id"
                            class="create-surat-control"
                            required
                        >
                            <option value="">-- Pilih template --</option>

                            @foreach ($templateList as $t)
                                <option
                                    value="{{ $t->id }}"
                                    @selected(old('template_surat_id') == $t->id)
                                >
                                    {{ $t->nama_jenis_surat }} -
                                    {{ $t->nama_template }}
                                    (v{{ $t->versi }})
                                </option>
                            @endforeach
                        </select>

                        @if ($templateList->isEmpty())
                            <span class="create-surat-hint">
                                Belum ada template yang berlaku. Jalankan
                                SuratSeeder atau minta Admin menambahkannya.
                            </span>
                        @endif

                        @error('template_surat_id')
                            <span class="create-surat-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="create-surat-field">
                        <label for="penandatangan_surat_id">
                            Penandatangan
                            <span class="create-surat-required">*</span>
                        </label>

                        <select
                            id="penandatangan_surat_id"
                            name="penandatangan_surat_id"
                            class="create-surat-control"
                            required
                        >
                            <option value="">-- Pilih penandatangan --</option>

                            @foreach ($penandatangan as $t)
                                <option
                                    value="{{ $t->id }}"
                                    @selected(old('penandatangan_surat_id') == $t->id)
                                >
                                    {{ $t->nama_penandatangan }} -
                                    {{ $t->jabatan }}
                                </option>
                            @endforeach
                        </select>

                        @error('penandatangan_surat_id')
                            <span class="create-surat-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

            </div>

            {{-- TANGGAL SURAT --}}
            <div class="create-surat-card-header">
                <div class="create-surat-card-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M16 3v4M8 3v4M3 10h18"/>
                        <path d="m9 15 2 2 4-4"/>
                    </svg>
                </div>

                <div class="create-surat-card-heading">
                    <h3>05. Tanggal Surat</h3>
                    <p>Tentukan tanggal resmi penerbitan surat.</p>
                </div>
            </div>

            <div class="create-surat-card-body">

                <div class="create-surat-field">
                    <label for="tanggal_surat">
                        Tanggal Surat
                        <span class="create-surat-required">*</span>
                    </label>

                    <input
                        type="date"
                        id="tanggal_surat"
                        name="tanggal_surat"
                        value="{{ old('tanggal_surat', now()->toDateString()) }}"
                        class="create-surat-control"
                        required
                    >

                    @error('tanggal_surat')
                        <span class="create-surat-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="create-surat-field">
                    <label for="tanggal_panggilan">Tanggal Pemanggilan</label>
                    <input type="date" id="tanggal_panggilan" name="tanggal_panggilan"
                           value="{{ old('tanggal_panggilan', now()->addWeekdays(3)->toDateString()) }}"
                           class="create-surat-control">
                    <span class="create-surat-hint">Hari terisi otomatis. Dipakai kalau template memuat jadwal pemanggilan.</span>
                    @error('tanggal_panggilan')
                        <span class="create-surat-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="create-surat-field">
                    <label for="jam_panggilan">Jam Pemanggilan</label>
                    <input type="time" id="jam_panggilan" name="jam_panggilan"
                           value="{{ old('jam_panggilan', '09:00') }}" class="create-surat-control">
                    @error('jam_panggilan')
                        <span class="create-surat-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="create-surat-field">
                    <label for="tempat_panggilan">Tempat Pemanggilan</label>
                    <input type="text" id="tempat_panggilan" name="tempat_panggilan" maxlength="120"
                           value="{{ old('tempat_panggilan', 'Ruang Kesiswaan') }}" class="create-surat-control">
                    @error('tempat_panggilan')
                        <span class="create-surat-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="create-surat-actions">

                <a
                    href="{{ route('kesiswaan.surat.index') }}"
                    class="create-surat-action-button"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    name="aksi"
                    value="draft"
                    class="create-surat-action-button create-surat-action-draft"
                >
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h8"/>
                    </svg>
                    Simpan sebagai Draf
                </button>

                <button
                    type="submit"
                    name="aksi"
                    value="terbitkan"
                    class="create-surat-action-button create-surat-action-publish"
                    onclick="return confirm('Buat dan terbitkan surat ini? Setelah terbit, surat tidak dapat diubah.');"
                >
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                    Buat &amp; Terbitkan
                </button>

            </div>

        </form>

    @endif

</div>

@endsection
