
@extends('layouts.app')

@section('title', 'Rekap Kelas')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Rekap Kelas ' . $kelas->nama_kelas)
@section('subheading', 'Rincian kedisiplinan siswa pada periode ' . $periode->nama_periode . '.')

@section('content')

@php
    $totalSiswa = $siswa->count();
    $totalPelanggaran = $siswa->sum('jumlah');
    $totalPoin = $siswa->sum('total_poin');
    $totalKonsekuensi = $siswa->sum('ditetapkan');
    $siswaMelanggar = $siswa->filter(fn ($s) => $s->jumlah > 0)->count();
@endphp

<style>
    .rekap-detail-page {
        display: flex;
        flex-direction: column;
        gap: 21px;
    }

    /* HEADER */
    .rekap-detail-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 18px;
        background: linear-gradient(125deg, #172f57 0%, #244b83 60%, #315f9e 100%);
        color: #fff;
        box-shadow: 0 12px 30px rgba(30, 61, 105, .15);
    }

    .rekap-detail-hero::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        right: -65px;
        top: -110px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                    0 0 0 50px rgba(255,255,255,.025);
    }

    .rekap-detail-label {
        margin-bottom: 10px;
        color: #c7dbfa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .rekap-detail-hero h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 8px;
        color: #fff;
        font-size: 25px;
        font-weight: 800;
    }

    .rekap-detail-hero p {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #d9e6f8;
        font-size: 12px;
        line-height: 1.7;
    }

    .rekap-detail-period {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 15px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 30px;
        background: rgba(255,255,255,.11);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
    }

    /* TOOLBAR */
    .rekap-detail-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 15px 19px;
        border: 1px solid #e7edf5;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25,45,75,.035);
    }

    .rekap-detail-toolbar-info {
        color: #8390a3;
        font-size: 11px;
    }

    .rekap-detail-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 39px;
        padding: 0 15px;
        border: 1px solid #dce5f0;
        border-radius: 9px;
        background: #fff;
        color: #52647d;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .rekap-detail-back:hover {
        border-color: #315f9e;
        background: #f4f8fd;
        color: #315f9e;
    }

    /* STATISTIK */
    .rekap-detail-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .rekap-detail-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 18px;
        border: 1px solid #e8edf4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25,45,75,.035);
    }

    .rekap-detail-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 11px;
        font-size: 18px;
    }

    .rekap-detail-stat-icon.blue {
        background: #edf3fc;
        color: #315f9e;
    }

    .rekap-detail-stat-icon.green {
        background: #eaf7ef;
        color: #25804a;
    }

    .rekap-detail-stat-icon.orange {
        background: #fff4e8;
        color: #c27b24;
    }

    .rekap-detail-stat-icon.purple {
        background: #f2edfc;
        color: #8060b8;
    }

    .rekap-detail-stat-info {
        min-width: 0;
    }

    .rekap-detail-stat-info span {
        display: block;
        margin-bottom: 5px;
        color: #8794a7;
        font-size: 10px;
        font-weight: 600;
    }

    .rekap-detail-stat-info strong {
        display: block;
        color: #253d60;
        font-size: 21px;
        font-weight: 800;
        line-height: 1.2;
    }

    /* TABLE PANEL */
    .rekap-detail-panel {
        overflow: hidden;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25,45,75,.035);
    }

    .rekap-detail-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid #edf1f6;
    }

    .rekap-detail-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .rekap-detail-panel-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 18px;
    }

    .rekap-detail-panel-title h3 {
        margin: 0;
        color: #253d60;
        font-size: 14px;
        font-weight: 800;
    }

    .rekap-detail-panel-title p {
        margin: 4px 0 0;
        color: #8b98aa;
        font-size: 10px;
    }

    .rekap-detail-count {
        padding: 7px 11px;
        border-radius: 8px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TABLE */
    .rekap-detail-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .rekap-detail-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .rekap-detail-table thead th {
        padding: 14px 16px;
        background: #f6f8fc;
        color: #75849a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .rekap-detail-table tbody td {
        padding: 15px 16px;
        border-bottom: 1px solid #edf1f6;
        color: #53647b;
        font-size: 12px;
        vertical-align: middle;
    }

    .rekap-detail-table tbody tr {
        transition: background .18s ease;
    }

    .rekap-detail-table tbody tr:hover {
        background: #f8fafd;
    }

    .rekap-detail-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rekap-detail-student {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 170px;
    }

    .rekap-detail-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .rekap-detail-student-name {
        color: #253d60;
        font-size: 12px;
        font-weight: 700;
    }

    .rekap-detail-nis {
        display: block;
        margin-top: 3px;
        color: #98a4b5;
        font-size: 10px;
    }

    .rekap-detail-count-number {
        color: #344761;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .rekap-detail-point {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 8px;
        background: #fff4e8;
        color: #c27b24;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .rekap-detail-rule {
        color: #52647d;
        line-height: 1.5;
    }

    .rekap-detail-followup {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 8px;
        background: #f2edfc;
        color: #8060b8;
        font-weight: 700;
    }

    .rekap-detail-no-followup {
        color: #a0acbb;
    }

    .rekap-detail-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border: 1px solid #dce7f5;
        border-radius: 8px;
        background: #f4f8fd;
        color: #315f9e;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .rekap-detail-action:hover {
        border-color: #315f9e;
        background: #315f9e;
        color: #fff;
    }

    .rekap-detail-no-action {
        color: #a0acbb;
        font-size: 11px;
    }

    /* EMPTY */
    .rekap-detail-empty {
        padding: 65px 25px;
        text-align: center;
    }

    .rekap-detail-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 75px;
        height: 75px;
        margin: 0 auto 17px;
        border-radius: 22px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 29px;
    }

    .rekap-detail-empty h3 {
        margin: 0 0 8px;
        color: #253d60;
        font-size: 16px;
        font-weight: 800;
    }

    .rekap-detail-empty p {
        margin: 0;
        color: #8b98aa;
        font-size: 12px;
    }

    /* FOOTER TOTAL */
    .rekap-detail-summary {
        display: flex;
        justify-content: flex-end;
        gap: 25px;
        flex-wrap: wrap;
        padding: 17px 23px;
        border-top: 1px solid #edf1f6;
        background: #f8fafd;
    }

    .rekap-detail-summary-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .rekap-detail-summary-item span {
        color: #8794a7;
        font-size: 10px;
    }

    .rekap-detail-summary-item strong {
        color: #253d60;
        font-size: 15px;
        font-weight: 800;
    }

    /* RESPONSIVE */
    @media (max-width: 1000px) {
        .rekap-detail-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .rekap-detail-hero {
            padding: 23px 20px;
        }

        .rekap-detail-hero h2 {
            font-size: 20px;
        }

        .rekap-detail-stat {
            gap: 9px;
            padding: 13px;
        }

        .rekap-detail-stat-icon {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .rekap-detail-stat-info span {
            font-size: 9px;
        }

        .rekap-detail-stat-info strong {
            font-size: 18px;
        }

        .rekap-detail-panel-header {
            padding: 17px;
        }

        .rekap-detail-summary {
            justify-content: flex-start;
            gap: 18px;
            padding: 15px 17px;
        }
    }
</style>

<section class="section rekap-detail-page">

    {{-- HEADER --}}
    <div class="rekap-detail-hero">
        <div class="rekap-detail-label">
            LAPORAN KEDISIPLINAN SEKOLAH
        </div>

        <h2>Rekapitulasi Kelas {{ $kelas->nama_kelas }}</h2>

        <p>
            Rincian data siswa, pelanggaran, akumulasi poin,
            dan konsekuensi yang telah ditetapkan.
        </p>

        <div class="rekap-detail-period">
            <x-ikon name="calendar" :size="20" /> Periode: {{ $periode->nama_periode }}
        </div>
    </div>

    {{-- TOOLBAR --}}
    <div class="rekap-detail-toolbar">
        <div class="rekap-detail-toolbar-info">
            <strong>Detail Rekapitulasi Kelas</strong>
            <br>
            Data kedisiplinan seluruh siswa dalam kelas ini.
        </div>

        <a
            href="{{ route('kesiswaan.rekap.index', ['periode' => $periode->id]) }}"
            class="rekap-detail-back"
        >
            &larr; Kembali ke Rekap
        </a>
    </div>

    {{-- STATISTIK --}}
    <div class="rekap-detail-stats">

        <div class="rekap-detail-stat">
            <div class="rekap-detail-stat-icon blue"><x-ikon name="users" :size="20" /></div>
            <div class="rekap-detail-stat-info">
                <span>Total Siswa</span>
                <strong>{{ number_format($totalSiswa, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="rekap-detail-stat">
            <div class="rekap-detail-stat-icon green"><x-ikon name="user" :size="20" /></div>
            <div class="rekap-detail-stat-info">
                <span>Siswa Melanggar</span>
                <strong>{{ number_format($siswaMelanggar, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="rekap-detail-stat">
            <div class="rekap-detail-stat-icon orange"><x-ikon name="warning" :size="20" /></div>
            <div class="rekap-detail-stat-info">
                <span>Total Pelanggaran</span>
                <strong>{{ number_format($totalPelanggaran, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="rekap-detail-stat">
            <div class="rekap-detail-stat-icon purple"><x-ikon name="star" :size="20" /></div>
            <div class="rekap-detail-stat-info">
                <span>Total Poin</span>
                <strong>{{ number_format($totalPoin, 0, ',', '.') }}</strong>
            </div>
        </div>

    </div>

    {{-- TABEL SISWA --}}
    <div class="rekap-detail-panel">

        <div class="rekap-detail-panel-header">
            <div class="rekap-detail-panel-title">
                <div class="rekap-detail-panel-icon"><x-ikon name="list" :size="20" /></div>
                <div>
                    <h3>Daftar Kedisiplinan Siswa</h3>
                    <p>Rincian pelanggaran dan tindak lanjut setiap siswa.</p>
                </div>
            </div>

            <div class="rekap-detail-count">
                {{ $totalSiswa }} Siswa
            </div>
        </div>

        @if ($siswa->isEmpty())

            <div class="rekap-detail-empty">
                <div class="rekap-detail-empty-icon"><x-ikon name="list" :size="20" /></div>
                <h3>Belum Ada Data Siswa</h3>
                <p>Belum ada siswa aktif yang terdaftar di kelas ini.</p>
            </div>

        @else

            <div class="rekap-detail-table-wrap">
                <table class="rekap-detail-table">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th>Siswa</th>
                            <th>Pelanggaran</th>
                            <th>Total Poin</th>
                            <th>Aturan Saat Ini</th>
                            <th>Konsekuensi Ditetapkan</th>
                            <th style="text-align:center;">Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($siswa as $index => $s)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="rekap-detail-student">
                                        <div class="rekap-detail-avatar">
                                            {{ mb_substr($s->nama_siswa, 0, 1) }}
                                        </div>

                                        <div>
                                            <div class="rekap-detail-student-name">
                                                {{ $s->nama_siswa }}
                                            </div>
                                            <span class="rekap-detail-nis">
                                                NIS: {{ $s->nis }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="rekap-detail-count-number">
                                        {{ number_format($s->jumlah, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="rekap-detail-point">
                                        {{ number_format($s->total_poin, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <div class="rekap-detail-rule">
                                        {{ $s->aturan->nama_aturan ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    @if ($s->ditetapkan > 0)
                                        <span class="rekap-detail-followup">
                                            {{ number_format($s->ditetapkan, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="rekap-detail-no-followup">Belum ada</span>
                                    @endif
                                </td>

                                <td style="text-align:center;">
                                    @if ($s->jumlah > 0)
                                        <a
                                            href="{{ route('kesiswaan.poin.show', [$s->id, $periode->id]) }}"
                                            class="rekap-detail-action"
                                        >
                                            Lihat Detail &rarr;
                                        </a>
                                    @else
                                        <span class="rekap-detail-no-action">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- RINGKASAN --}}
            <div class="rekap-detail-summary">
                <div class="rekap-detail-summary-item">
                    <span>Total Pelanggaran</span>
                    <strong>{{ number_format($totalPelanggaran, 0, ',', '.') }}</strong>
                </div>

                <div class="rekap-detail-summary-item">
                    <span>Total Poin</span>
                    <strong>{{ number_format($totalPoin, 0, ',', '.') }}</strong>
                </div>

                <div class="rekap-detail-summary-item">
                    <span>Konsekuensi Ditetapkan</span>
                    <strong>{{ number_format($totalKonsekuensi, 0, ',', '.') }}</strong>
                </div>
            </div>

        @endif

    </div>

</section>
@endsection
