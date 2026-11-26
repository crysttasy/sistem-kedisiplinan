
@extends('layouts.app')

@section('title', 'Detail Surat')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Detail Surat')
@section('subheading', 'Pratinjau dan pengelolaan dokumen surat kesiswaan.')

@section('content')

<style>
/* =========================================================
   DETAIL SURAT — PREMIUM NAVY BLUE
========================================================= */

.detail-surat-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* HEADER */

.detail-surat-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    overflow: hidden;
    padding: 23px 26px;
    border: 1px solid #DCE6F3;
    border-radius: 15px;
    background: linear-gradient(115deg, #FFFFFF, #F3F7FD);
}

.detail-surat-hero::after {
    position: absolute;
    top: -90px;
    right: 55px;
    width: 210px;
    height: 210px;
    border: 27px solid rgba(49, 95, 173, .045);
    border-radius: 50%;
    content: "";
    pointer-events: none;
}

.detail-surat-heading {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.detail-surat-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 9px;
    color: #315FAD;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
    text-transform: uppercase;
}

.detail-surat-eyebrow::before {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #4778C5;
    content: "";
}

.detail-surat-heading h2 {
    margin: 0 0 7px;
    color: #19365E;
    font-size: 20px;
    font-weight: 800;
    line-height: 1.45;
    overflow-wrap: anywhere;
}

.detail-surat-heading p {
    margin: 0;
    color: #718096;
    font-size: 12px;
    line-height: 1.7;
}

.detail-surat-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 12px;
    padding: 7px 11px;
    border: 1px solid #DFE8F5;
    border-radius: 7px;
    color: #315FAD;
    background: #F2F6FC;
    font-size: 10px;
    font-weight: 800;
}

.detail-surat-status::before {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    content: "";
}

.detail-surat-status.is-published {
    border-color: #CDE9DA;
    color: #238452;
    background: #EFFAF4;
}

.detail-surat-status.is-draft {
    border-color: #F1E0B9;
    color: #A87921;
    background: #FFFAED;
}

.detail-surat-hero-icon {
    position: relative;
    z-index: 1;
    display: flex;
    flex: 0 0 57px;
    align-items: center;
    justify-content: center;
    width: 57px;
    height: 57px;
    border: 1px solid #DCE6F3;
    border-radius: 15px;
    color: #315FAD;
    background: #FFFFFF;
}

.detail-surat-hero-icon svg {
    width: 27px;
    height: 27px;
}

/* TOOLBAR */

.detail-surat-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 15px 17px;
    border: 1px solid #E3EAF3;
    border-radius: 12px;
    background: #FFFFFF;
    box-shadow: 0 3px 12px rgba(20, 43, 75, .025);
}

.detail-surat-toolbar-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detail-surat-toolbar-info strong {
    color: #294565;
    font-size: 12px;
    font-weight: 800;
}

.detail-surat-toolbar-info span {
    color: #8996A8;
    font-size: 10px;
}

.detail-surat-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.detail-surat-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 39px;
    padding: 0 14px;
    border: 1px solid #DCE4EE;
    border-radius: 8px;
    color: #53657D;
    background: #FFFFFF;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
    transition: .2s ease;
}

.detail-surat-button:hover {
    border-color: #C6D5E8;
    color: #315FAD;
    background: #F5F8FD;
}

.detail-surat-button svg {
    width: 15px;
    height: 15px;
}

.detail-surat-button-primary {
    border-color: #315FAD;
    color: #FFFFFF;
    background: #315FAD;
}

.detail-surat-button-primary:hover {
    border-color: #254D91;
    color: #FFFFFF;
    background: #254D91;
}

/* ERROR */

.detail-surat-error {
    padding: 12px 15px;
    border: 1px solid #F2CECA;
    border-radius: 9px;
    color: #B64038;
    background: #FFF5F3;
    font-size: 12px;
    font-weight: 600;
}

/* DOCUMENT HEADING */

.detail-surat-document-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}

.detail-surat-document-heading h3 {
    margin: 0;
    color: #294565;
    font-size: 13px;
    font-weight: 800;
}

.detail-surat-document-heading span {
    color: #8996A8;
    font-size: 10px;
}

/* DOCUMENT WRAPPER */

.detail-surat-paper {
    overflow: visible;
    border: 1px solid #E1E7EF;
    border-radius: 12px;
    background: #FFFFFF;
    box-shadow: 0 5px 22px rgba(20, 43, 75, .055);
}

/* RESPONSIVE */

@media (max-width: 650px) {
    .detail-surat-hero {
        padding: 20px 17px;
    }

    .detail-surat-heading h2 {
        font-size: 17px;
    }

    .detail-surat-hero-icon {
        flex-basis: 45px;
        width: 45px;
        height: 45px;
    }

    .detail-surat-hero-icon svg {
        width: 22px;
        height: 22px;
    }

    .detail-surat-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .detail-surat-actions {
        display: grid;
        grid-template-columns: 1fr;
    }

    .detail-surat-button {
        width: 100%;
    }

    .detail-surat-document-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-surat-paper {
        overflow-x: auto;
    }
}

/* PRINT */

@media print {
    @page {
        size: A4 portrait;
        margin: 0;
    }

    html,
    body {
        width: 100%;
        min-height: 0;
        margin: 0 !important;
        padding: 0 !important;
        background: #FFFFFF !important;
    }

    .sidebar,
    .sidebar-overlay,
    .topbar,
    .detail-surat-hero,
    .detail-surat-toolbar,
    .detail-surat-document-heading,
    .detail-surat-error,
    .no-print {
        display: none !important;
    }

    .dashboard-wrapper,
    .main-content,
    .detail-surat-page,
    .detail-surat-paper {
        display: block !important;
        width: 100% !important;
        max-width: none !important;
        min-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #FFFFFF !important;
    }

    .detail-surat-page {
        gap: 0 !important;
    }

    body {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>

<div class="detail-surat-page">

    {{-- HEADER --}}
    <section class="detail-surat-hero no-print">

        <div class="detail-surat-heading">
            <div class="detail-surat-eyebrow">
                Administrasi Kesiswaan
            </div>

            <h2>{{ $surat->nomor_surat }}</h2>

            <p>
                Pratinjau dokumen surat untuk siswa
                <strong>{{ $surat->nama_siswa }}</strong>.
            </p>

            <span class="detail-surat-status {{ $surat->status === 'diterbitkan' ? 'is-published' : 'is-draft' }}">
                {{ $label[$surat->status] ?? $surat->status }}
            </span>
        </div>

        <div class="detail-surat-hero-icon">
            <svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.6"
                stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <path d="M14 2v6h6"/>
                <path d="M8 13h8"/>
                <path d="M8 17h5"/>
            </svg>
        </div>

    </section>

    {{-- VALIDATION ERROR --}}
    @error('aksi')
        <div class="detail-surat-error no-print">
            {{ $message }}
        </div>
    @enderror

    {{-- TOOLBAR --}}
    <section class="detail-surat-toolbar no-print">

        <div class="detail-surat-toolbar-info">
            <strong>Kontrol Dokumen</strong>
            <span>
                Periksa isi surat sebelum mencetak atau menerbitkannya.
            </span>
        </div>

        <div class="detail-surat-actions">

            <a
                href="{{ route('kesiswaan.surat.index') }}"
                class="detail-surat-button"
            >
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="m15 18-6-6 6-6"/>
                    <path d="M9 12h12"/>
                </svg>
                Kembali
            </a>

            <button
                type="button"
                class="detail-surat-button"
                onclick="window.print()"
            >
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M6 9V2h12v7"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <path d="M6 14h12v8H6z"/>
                </svg>
                Cetak / Simpan PDF
            </button>

            @if ($surat->status === 'draft')
                <form
                    method="POST"
                    action="{{ route('kesiswaan.surat.terbitkan', $surat->id) }}"
                    onsubmit="return confirm('Terbitkan surat ini? Setelah terbit, surat tidak dapat diubah.');"
                >
                    @csrf

                    <button
                        type="submit"
                        class="detail-surat-button detail-surat-button-primary"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                        Terbitkan Surat
                    </button>
                </form>
            @endif

        </div>

    </section>

    {{-- DOCUMENT PREVIEW --}}
    <section>

        <div class="detail-surat-document-heading no-print">
            <h3>Pratinjau Dokumen</h3>
            <span>Format dokumen resmi sekolah · A4</span>
        </div>

        <div class="detail-surat-paper">
            @include('surat._kertas', [
                'surat' => $surat,
                'identitas' => $identitas
            ])
        </div>

    </section>

</div>

@endsection
