
@extends('layouts.app')

@section('title', 'Rekapitulasi')
@section('role', 'Guru Piket/Kesiswaan')
@section('heading', 'Rekapitulasi')
@section('subheading', 'Rekapitulasi pelanggaran dan poin kedisiplinan seluruh kelas.')

@section('content')

@php
    $totalSiswa = $rekap->sum('jumlah_siswa');
    $totalMelanggar = $rekap->sum('siswa_melanggar');
    $totalPelanggaran = $rekap->sum('jumlah_pelanggaran');
    $totalPoin = $rekap->sum('total_poin');
    $totalTindakLanjut = $rekap->sum(fn ($r) => $tindakLanjut[$r->kelas_id] ?? 0);
@endphp

<style>
    .rekap-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    /* HEADER */
    .rekap-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 18px;
        background: linear-gradient(125deg, #172f57 0%, #244b83 60%, #315f9e 100%);
        color: #fff;
        box-shadow: 0 12px 30px rgba(30, 61, 105, .15);
    }

    .rekap-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: -65px;
        top: -115px;
        border: 1px solid rgba(255,255,255,.14);
        border-radius: 50%;
        box-shadow:
            0 0 0 25px rgba(255,255,255,.035),
            0 0 0 50px rgba(255,255,255,.025);
    }

    .rekap-hero-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 11px;
        color: #c7dbfa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .rekap-hero h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 8px;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
    }

    .rekap-hero p {
        position: relative;
        z-index: 1;
        max-width: 550px;
        margin: 0;
        color: #d9e6f8;
        font-size: 12px;
        line-height: 1.7;
    }

    /* STATISTIK */
    .rekap-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .rekap-stat-card {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 19px;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25, 45, 75, .035);
    }

    .rekap-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 19px;
    }

    .rekap-stat-icon.blue {
        background: #edf3fc;
        color: #315f9e;
    }

    .rekap-stat-icon.green {
        background: #eaf7ef;
        color: #268454;
    }

    .rekap-stat-icon.orange {
        background: #fff4e8;
        color: #d58a32;
    }

    .rekap-stat-icon.purple {
        background: #f2edfc;
        color: #8060b8;
    }

    .rekap-stat-info {
        min-width: 0;
    }

    .rekap-stat-info span {
        display: block;
        margin-bottom: 5px;
        color: #8794a7;
        font-size: 10px;
        font-weight: 600;
    }

    .rekap-stat-info strong {
        display: block;
        color: #253d60;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
    }

    /* FILTER */
    .rekap-filter-panel {
        padding: 21px 23px;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25, 45, 75, .035);
    }

    .rekap-filter-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 17px;
    }

    .rekap-filter-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 16px;
    }

    .rekap-filter-heading h3 {
        margin: 0;
        color: #253d60;
        font-size: 14px;
        font-weight: 800;
    }

    .rekap-filter-heading p {
        margin: 3px 0 0;
        color: #8b98aa;
        font-size: 10px;
    }

    .rekap-filter-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto auto;
        align-items: end;
        gap: 12px;
    }

    .rekap-filter-group label {
        display: block;
        margin-bottom: 7px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .rekap-filter-group select {
        width: 100%;
        height: 43px;
        padding: 0 12px;
        border: 1px solid #e0e7f0;
        border-radius: 9px;
        outline: none;
        background: #f9fbfd;
        color: #344761;
        font-size: 12px;
        box-sizing: border-box;
        transition: .2s ease;
    }

    .rekap-filter-group select:focus {
        border-color: #527db8;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(49, 95, 158, .08);
    }

    .rekap-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 43px;
        padding: 0 17px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s ease;
    }

    .rekap-btn-primary {
        background: #315f9e;
        color: #fff;
    }

    .rekap-btn-primary:hover {
        background: #244b83;
        color: #fff;
        transform: translateY(-1px);
    }

    .rekap-btn-print {
        background: #eaf7ef;
        color: #25804a;
        border-color: #d5eddd;
    }

    .rekap-btn-print:hover {
        background: #25804a;
        border-color: #25804a;
        color: #fff;
        transform: translateY(-1px);
    }

    /* TABEL */
    .rekap-table-panel {
        overflow: hidden;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25, 45, 75, .035);
    }

    .rekap-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid #edf1f6;
    }

    .rekap-table-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .rekap-table-title-icon {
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

    .rekap-table-title h3 {
        margin: 0;
        color: #253d60;
        font-size: 14px;
        font-weight: 800;
    }

    .rekap-table-title p {
        margin: 4px 0 0;
        color: #8b98aa;
        font-size: 10px;
    }

    .rekap-count {
        padding: 7px 11px;
        border-radius: 8px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rekap-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .rekap-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .rekap-table thead th {
        padding: 15px 16px;
        background: #f6f8fc;
        color: #75849a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .55px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .rekap-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #edf1f6;
        color: #53647b;
        font-size: 12px;
        vertical-align: middle;
    }

    .rekap-table tbody tr {
        transition: background .18s ease;
    }

    .rekap-table tbody tr:hover {
        background: #f8fafd;
    }

    .rekap-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rekap-class {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #253d60;
        font-weight: 800;
    }

    .rekap-class-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 14px;
    }

    .rekap-number {
        color: #344761;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .rekap-point {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 8px;
        background: #fff4e8;
        color: #c27b24;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .rekap-followup {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 8px;
        background: #f2edfc;
        color: #8060b8;
        font-weight: 700;
    }

    .rekap-detail-link {
        display: inline-flex;
        align-items: center;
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

    .rekap-detail-link:hover {
        border-color: #315f9e;
        background: #315f9e;
        color: #fff;
    }

    /* TOTAL */
    .rekap-table tfoot th {
        padding: 16px;
        border-top: 2px solid #dce6f2;
        background: #edf3fc;
        color: #244b83;
        font-size: 11px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    /* EMPTY STATE */
    .rekap-empty {
        padding: 65px 25px;
        text-align: center;
    }

    .rekap-empty-icon {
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

    .rekap-empty h3 {
        margin: 0 0 8px;
        color: #253d60;
        font-size: 16px;
        font-weight: 800;
    }

    .rekap-empty p {
        margin: 0;
        color: #8b98aa;
        font-size: 12px;
    }

    /* RESPONSIVE */
    @media (max-width: 1000px) {
        .rekap-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .rekap-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .rekap-hero {
            padding: 23px 20px;
        }

        .rekap-hero h2 {
            font-size: 19px;
        }

        .rekap-stats {
            gap: 10px;
        }

        .rekap-stat-card {
            gap: 9px;
            padding: 13px;
        }

        .rekap-stat-icon {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .rekap-stat-info span {
            font-size: 9px;
        }

        .rekap-stat-info strong {
            font-size: 18px;
        }

        .rekap-filter-panel {
            padding: 17px;
        }

        .rekap-filter-form {
            grid-template-columns: 1fr;
        }

        .rekap-btn {
            width: 100%;
        }

        .rekap-table-header {
            padding: 17px;
        }
    }
</style>

<section class="section rekap-page">

    {{-- HEADER --}}
    <div class="rekap-hero">
        <div class="rekap-hero-label">
            <span><x-ikon name="chart" :size="14" /></span>
            LAPORAN KEDISIPLINAN SEKOLAH
        </div>

        <h2>Rekapitulasi Pelanggaran</h2>

        <p>
            Pantau statistik pelanggaran, akumulasi poin, dan tindak lanjut
            kedisiplinan siswa berdasarkan periode dan kelas.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="rekap-stats">

        <div class="rekap-stat-card">
            <div class="rekap-stat-icon blue"><x-ikon name="users" :size="22" /></div>
            <div class="rekap-stat-info">
                <span>Total Siswa</span>
                <strong>{{ number_format($totalSiswa, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="rekap-stat-card">
            <div class="rekap-stat-icon green"><x-ikon name="user" :size="22" /></div>
            <div class="rekap-stat-info">
                <span>Siswa Melanggar</span>
                <strong>{{ number_format($totalMelanggar, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="rekap-stat-card">
            <div class="rekap-stat-icon orange"><x-ikon name="warning" :size="22" /></div>
            <div class="rekap-stat-info">
                <span>Jumlah Pelanggaran</span>
                <strong>{{ number_format($totalPelanggaran, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="rekap-stat-card">
            <div class="rekap-stat-icon purple"><x-ikon name="star" :size="22" /></div>
            <div class="rekap-stat-info">
                <span>Total Poin</span>
                <strong>{{ number_format($totalPoin, 0, ',', '.') }}</strong>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="rekap-filter-panel">

        <div class="rekap-filter-heading">
            <div class="rekap-filter-heading-icon"><x-ikon name="filter" :size="20" /></div>
            <div>
                <h3>Filter Rekapitulasi</h3>
                <p>Pilih periode dan kelas untuk menampilkan data laporan.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('kesiswaan.rekap.index') }}"
              class="rekap-filter-form">

            <div class="rekap-filter-group">
                <label for="periode">Periode</label>
                <select name="periode" id="periode">
                    @foreach ($periodeList as $p)
                        <option value="{{ $p->id }}"
                            @selected($periodeId == $p->id)>
                            {{ $p->nama_periode }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="rekap-filter-group">
                <label for="kelas">Kelas</label>
                <select name="kelas" id="kelas">
                    <option value="">Semua kelas</option>
                    @foreach ($kelasList as $k)
                        <option value="{{ $k->id }}"
                            @selected($kelasId == $k->id)>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="rekap-btn rekap-btn-primary">
                <x-ikon name="search" :size="16" /> Terapkan Filter
            </button>

            <a
                href="{{ route('kesiswaan.rekap.cetak', array_filter([
                    'periode' => $periodeId,
                    'kelas' => $kelasId
                ])) }}"
                target="_blank"
                class="rekap-btn rekap-btn-print"
            >
                <x-ikon name="print" :size="20" /> Cetak Laporan
            </a>

        </form>
    </div>

    {{-- TABEL REKAP --}}
    <div class="rekap-table-panel">

        <div class="rekap-table-header">
            <div class="rekap-table-title">
                <div class="rekap-table-title-icon"><x-ikon name="list" :size="20" /></div>
                <div>
                    <h3>Rekapitulasi Per Kelas</h3>
                    <p>Ringkasan jumlah siswa, pelanggaran, poin, dan tindak lanjut.</p>
                </div>
            </div>

            <div class="rekap-count">
                {{ $rekap->count() }} Kelas
            </div>
        </div>

        @if ($rekap->isEmpty())

            <div class="rekap-empty">
                <div class="rekap-empty-icon"><x-ikon name="list" :size="20" /></div>
                <h3>Data Rekap Belum Tersedia</h3>
                <p>Tidak ada kelas yang cocok dengan periode dan filter yang dipilih.</p>
            </div>

        @else

            <div class="rekap-table-wrap">
                <table class="rekap-table">
                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th>Kelas</th>
                            <th>Jumlah Siswa</th>
                            <th>Siswa Melanggar</th>
                            <th>Pelanggaran</th>
                            <th>Total Poin</th>
                            <th>Tindak Lanjut</th>
                            <th style="text-align: center;">Detail</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rekap as $index => $r)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="rekap-class">
                                        <div class="rekap-class-icon"><x-ikon name="school" :size="20" /></div>
                                        {{ $r->nama_kelas }}
                                    </div>
                                </td>

                                <td>
                                    <span class="rekap-number">
                                        {{ number_format($r->jumlah_siswa, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="rekap-number">
                                        {{ number_format($r->siswa_melanggar, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="rekap-number">
                                        {{ number_format($r->jumlah_pelanggaran, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="rekap-point">
                                        {{ number_format($r->total_poin, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="rekap-followup">
                                        {{ number_format($tindakLanjut[$r->kelas_id] ?? 0, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td style="text-align: center;">
                                    <a
                                        href="{{ route('kesiswaan.rekap.show', [$r->kelas_id, $periodeId]) }}"
                                        class="rekap-detail-link"
                                    >
                                        Lihat Siswa &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="2">TOTAL KESELURUHAN</th>
                            <th>{{ number_format($totalSiswa, 0, ',', '.') }}</th>
                            <th>{{ number_format($totalMelanggar, 0, ',', '.') }}</th>
                            <th>{{ number_format($totalPelanggaran, 0, ',', '.') }}</th>
                            <th>{{ number_format($totalPoin, 0, ',', '.') }}</th>
                            <th>{{ number_format($totalTindakLanjut, 0, ',', '.') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        @endif

    </div>

</section>
@endsection
