
@extends('layouts.app')

@section('title', 'Detail Surat')
@section('role', 'Wali Kelas')
@section('heading', 'Detail Surat')
@section('subheading', 'Pratinjau surat resmi untuk ' . $surat->nama_siswa . '.')

@section('content')

<style>
    .detail-surat-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* HEADER */
    .detail-surat-hero {
        position: relative;
        overflow: hidden;
        padding: 25px 28px;
        border-radius: 17px;
        background: linear-gradient(125deg, #172f57, #244b83 65%, #315f9e);
        color: #fff;
        box-shadow: 0 10px 28px rgba(30, 61, 105, .15);
    }

    .detail-surat-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: -55px;
        top: -100px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                    0 0 0 50px rgba(255,255,255,.025);
    }

    .detail-surat-label {
        margin-bottom: 9px;
        color: #c7dbfa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
        text-transform: uppercase;
    }

    .detail-surat-hero h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 8px;
        color: #fff;
        font-size: 21px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .detail-surat-hero p {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #d9e6f8;
        font-size: 12px;
    }

    .detail-surat-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 15px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
    }

    .detail-surat-status span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #70e3a1;
    }

    /* TOOLBAR */
    .detail-surat-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px 18px;
        border: 1px solid #e7edf5;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(25, 45, 75, .035);
    }

    .detail-surat-toolbar-info {
        color: #7c8ba0;
        font-size: 11px;
    }

    .detail-surat-actions {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .detail-surat-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 0 15px;
        border: 1px solid #e0e7f0;
        border-radius: 9px;
        background: #fff;
        color: #53647b;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .detail-surat-btn:hover {
        border-color: #315f9e;
        background: #f4f8fd;
        color: #315f9e;
    }

    .detail-surat-btn-primary {
        border-color: #315f9e;
        background: #315f9e;
        color: #fff;
    }

    .detail-surat-btn-primary:hover {
        background: #244b83;
        color: #fff;
    }

    /* DOCUMENT */
    .detail-surat-document {
        padding: 24px;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        background: #f3f6fa;
    }

    .detail-surat-document-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        color: #73839a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .detail-surat-document-label::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #315f9e;
    }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .detail-surat-hero {
            padding: 22px 20px;
        }

        .detail-surat-hero h2 {
            font-size: 17px;
        }

        .detail-surat-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-surat-actions {
            width: 100%;
        }

        .detail-surat-btn {
            flex: 1;
        }

        .detail-surat-document {
            padding: 12px;
        }
    }

    /* PRINT */
    @media print {
        @page {
            size: A4 portrait;
            margin: 2cm;
        }

        body {
            background: #fff !important;
        }

        .sidebar,
        .sidebar-overlay,
        .topbar,
        .detail-surat-hero,
        .detail-surat-toolbar,
        .detail-surat-document-label,
        .no-print {
            display: none !important;
        }

        .dashboard-wrapper,
        .main-content,
        .content-wrapper,
        .detail-surat-page,
        .section,
        .detail-surat-document {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            background: #fff !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        .kertas {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            box-shadow: none !important;
            border: none !important;
        }
    }
</style>

<section class="section detail-surat-page">

    {{-- HEADER --}}
    <div class="detail-surat-hero">
        <div class="detail-surat-label">
            ARSIP SURAT KESISWAAN
        </div>

        <h2>{{ $surat->nomor_surat }}</h2>

        <p>
            Dokumen surat resmi untuk siswa
            <strong>{{ $surat->nama_siswa }}</strong>
        </p>

        <div class="detail-surat-status">
            <span></span>
            Surat Telah Diterbitkan
        </div>
    </div>

    {{-- TOOLBAR --}}
    <div class="detail-surat-toolbar no-print">
        <div class="detail-surat-toolbar-info">
            <strong>Pratinjau Dokumen</strong>
            <br>
            Surat resmi dalam format siap cetak.
        </div>

        <div class="detail-surat-actions">
            <a
                href="{{ route('walikelas.surat.index') }}"
                class="detail-surat-btn"
            >
                &larr; Kembali
            </a>

            <button
                type="button"
                class="detail-surat-btn detail-surat-btn-primary"
                onclick="window.print()"
            >
                <x-ikon name="print" :size="16" /> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    {{-- DOKUMEN SURAT --}}
    <div class="detail-surat-document">
        <div class="detail-surat-document-label no-print">
            Pratinjau Surat Resmi
        </div>

        @include('surat._kertas', [
            'surat' => $surat,
            'identitas' => $identitas
        ])
    </div>

</section>
@endsection
