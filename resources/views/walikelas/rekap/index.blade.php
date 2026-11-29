
@extends('layouts.app')

@section('title', 'Rekap Kedisiplinan')
@section('role', 'Wali Kelas')
@section('heading', 'Rekap Kedisiplinan')
@section('subheading', 'Pantau perkembangan kedisiplinan siswa di kelas Anda.')

@section('content')

@php
    $totalSiswa = $siswa->count();
    $siswaMelanggar = $siswa->where('jumlah', '>', 0)->count();
    $totalPelanggaran = $siswa->sum('jumlah');
    $totalPoin = $siswa->sum('total_poin');
@endphp

<style>
    .wk-rekap-page {
        display: flex;
        flex-direction: column;
        gap: 21px;
    }

    /* HERO */
    .wk-rekap-hero {
        position: relative;
        overflow: hidden;
        padding: 27px 30px;
        border-radius: 18px;
        background: linear-gradient(125deg, #172f57 0%, #244b83 60%, #315f9e 100%);
        color: #fff;
        box-shadow: 0 12px 30px rgba(30, 61, 105, .15);
    }

    .wk-rekap-hero::after {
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

    .wk-rekap-hero-label {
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

    .wk-rekap-hero h2 {
        position: relative;
        z-index: 1;
        margin: 0 0 8px;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
    }

    .wk-rekap-hero p {
        position: relative;
        z-index: 1;
        max-width: 550px;
        margin: 0;
        color: #d9e6f8;
        font-size: 12px;
        line-height: 1.7;
    }

    /* FILTER */
    .wk-rekap-filter {
        display: flex;
        align-items: end;
        gap: 13px;
        flex-wrap: wrap;
        padding: 20px 22px;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25,45,75,.035);
    }

    .wk-rekap-filter-info {
        display: flex;
        align-items: center;
        gap: 11px;
        flex: 1;
        min-width: 180px;
    }

    .wk-rekap-filter-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 17px;
    }

    .wk-rekap-filter-info h3 {
        margin: 0;
        color: #253d60;
        font-size: 13px;
        font-weight: 800;
    }

    .wk-rekap-filter-info p {
        margin: 4px 0 0;
        color: #8b98aa;
        font-size: 10px;
    }

    .wk-rekap-filter-control {
        display: flex;
        align-items: end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .wk-rekap-filter-group label {
        display: block;
        margin-bottom: 7px;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
    }

    .wk-rekap-filter-group select {
        width: 220px;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #e0e7f0;
        border-radius: 9px;
        outline: none;
        background: #f9fbfd;
        color: #344761;
        font-size: 12px;
        box-sizing: border-box;
    }

    .wk-rekap-filter-group select:focus {
        border-color: #527db8;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(49,95,158,.08);
    }

    .wk-rekap-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 42px;
        padding: 0 16px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s ease;
    }

    .wk-rekap-btn-primary {
        background: #315f9e;
        color: #fff;
    }

    .wk-rekap-btn-primary:hover {
        background: #244b83;
        color: #fff;
        transform: translateY(-1px);
    }

    .wk-rekap-btn-print {
        background: #eaf7ef;
        border-color: #d5eddd;
        color: #25804a;
    }

    .wk-rekap-btn-print:hover {
        background: #25804a;
        border-color: #25804a;
        color: #fff;
        transform: translateY(-1px);
    }

    /* STATISTIK */
    .wk-rekap-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .wk-rekap-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 19px;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25,45,75,.035);
    }

    .wk-rekap-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 12px;
        font-size: 18px;
    }

    .wk-rekap-stat-icon.blue {
        background: #edf3fc;
        color: #315f9e;
    }

    .wk-rekap-stat-icon.green {
        background: #eaf7ef;
        color: #25804a;
    }

    .wk-rekap-stat-icon.orange {
        background: #fff4e8;
        color: #c27b24;
    }

    .wk-rekap-stat-icon.purple {
        background: #f2edfc;
        color: #8060b8;
    }

    .wk-rekap-stat-info {
        min-width: 0;
    }

    .wk-rekap-stat-info span {
        display: block;
        margin-bottom: 5px;
        color: #8794a7;
        font-size: 10px;
        font-weight: 600;
    }

    .wk-rekap-stat-info strong {
        display: block;
        color: #253d60;
        font-size: 22px;
        font-weight: 800;
        line-height: 1.2;
    }

    /* TABLE PANEL */
    .wk-rekap-panel {
        overflow: hidden;
        border: 1px solid #e7edf5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(25,45,75,.035);
    }

    .wk-rekap-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid #edf1f6;
    }

    .wk-rekap-panel-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .wk-rekap-panel-icon {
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

    .wk-rekap-panel-title h3 {
        margin: 0;
        color: #253d60;
        font-size: 14px;
        font-weight: 800;
    }

    .wk-rekap-panel-title p {
        margin: 4px 0 0;
        color: #8b98aa;
        font-size: 10px;
    }

    .wk-rekap-count {
        padding: 7px 11px;
        border-radius: 8px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* TABLE */
    .wk-rekap-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .wk-rekap-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }

    .wk-rekap-table thead th {
        padding: 15px 16px;
        background: #f6f8fc;
        color: #75849a;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .wk-rekap-table tbody td {
        padding: 15px 16px;
        border-bottom: 1px solid #edf1f6;
        color: #53647b;
        font-size: 12px;
        vertical-align: middle;
    }

    .wk-rekap-table tbody tr {
        transition: background .18s ease;
    }

    .wk-rekap-table tbody tr:hover {
        background: #f8fafd;
    }

    .wk-rekap-table tbody tr:last-child td {
        border-bottom: none;
    }

    .wk-rekap-class {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #315f9e;
        font-weight: 800;
    }

    .wk-rekap-class-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #edf3fc;
        font-size: 14px;
    }

    .wk-rekap-student {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 170px;
    }

    .wk-rekap-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .wk-rekap-student-name {
        color: #253d60;
        font-size: 12px;
        font-weight: 700;
    }

    .wk-rekap-nis {
        display: block;
        margin-top: 3px;
        color: #98a4b5;
        font-size: 10px;
    }

    .wk-rekap-number {
        color: #344761;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .wk-rekap-point {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 8px;
        background: #fff4e8;
        color: #c27b24;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
    }

    .wk-rekap-rule {
        color: #52647d;
        line-height: 1.5;
    }

    .wk-rekap-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 8px;
        background: #eaf7ef;
        color: #25804a;
        font-size: 10px;
        font-weight: 700;
    }

    .wk-rekap-status.warning {
        background: #fff4e8;
        color: #c27b24;
    }

    /* EMPTY STATE */
    .wk-rekap-empty {
        padding: 65px 25px;
        text-align: center;
    }

    .wk-rekap-empty-icon {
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

    .wk-rekap-empty h3 {
        margin: 0 0 8px;
        color: #253d60;
        font-size: 16px;
        font-weight: 800;
    }

    .wk-rekap-empty p {
        max-width: 400px;
        margin: 0 auto;
        color: #8b98aa;
        font-size: 12px;
        line-height: 1.7;
    }

    /* FOOTER */
    .wk-rekap-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 16px 22px;
        border-top: 1px solid #edf1f6;
        background: #f8fafd;
    }

    .wk-rekap-footer span {
        color: #8794a7;
        font-size: 10px;
    }

    .wk-rekap-footer strong {
        color: #253d60;
        font-size: 13px;
    }

    @media (max-width: 1000px) {
        .wk-rekap-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .wk-rekap-filter {
            align-items: stretch;
        }

        .wk-rekap-filter-info {
            flex-basis: 100%;
        }
    }

    @media (max-width: 600px) {
        .wk-rekap-hero {
            padding: 23px 20px;
        }

        .wk-rekap-hero h2 {
            font-size: 19px;
        }

        .wk-rekap-filter {
            padding: 17px;
        }

        .wk-rekap-filter-control {
            display: grid;
            grid-template-columns: 1fr;
            width: 100%;
        }

        .wk-rekap-filter-group select {
            width: 100%;
        }

        .wk-rekap-btn {
            width: 100%;
        }

        .wk-rekap-stat {
            gap: 9px;
            padding: 13px;
        }

        .wk-rekap-stat-icon {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .wk-rekap-stat-info span {
            font-size: 9px;
        }

        .wk-rekap-stat-info strong {
            font-size: 18px;
        }

        .wk-rekap-panel-header {
            padding: 17px;
        }
    }
</style>

<section class="section wk-rekap-page">

    {{-- HEADER --}}
    <div class="wk-rekap-hero">
        <div class="wk-rekap-hero-label">
            <x-ikon name="chart" :size="14" /> MONITORING KEDISIPLINAN
        </div>

        <h2>Rekap Kedisiplinan Siswa</h2>

        <p>
            Pantau jumlah pelanggaran, akumulasi poin, dan tahap pembinaan
            seluruh siswa di kelas yang menjadi tanggung jawab Anda.
        </p>
    </div>

    {{-- FILTER --}}
    <div class="wk-rekap-filter">

        <div class="wk-rekap-filter-info">
            <div class="wk-rekap-filter-icon"><x-ikon name="filter" :size="20" /></div>
            <div>
                <h3>Filter Periode</h3>
                <p>Pilih periode untuk melihat rekap kedisiplinan.</p>
            </div>
        </div>

        <form method="GET"
              action="{{ route('walikelas.rekap.index') }}"
              class="wk-rekap-filter-control">

            <div class="wk-rekap-filter-group">
                <label for="periode">Periode Akademik</label>
                <select name="periode" id="periode">
                    @foreach ($periodeList as $p)
                        <option value="{{ $p->id }}"
                            @selected($periodeId == $p->id)>
                            {{ $p->nama_periode }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="wk-rekap-btn wk-rekap-btn-primary">
                <x-ikon name="search" :size="16" /> Terapkan
            </button>

            <a href="{{ route('walikelas.rekap.cetak', ['periode' => $periodeId]) }}"
               target="_blank"
               class="wk-rekap-btn wk-rekap-btn-print">
                <x-ikon name="print" :size="16" /> Cetak Laporan
            </a>

        </form>
    </div>

    {{-- STATISTIK --}}
    <div class="wk-rekap-stats">

        <div class="wk-rekap-stat">
            <div class="wk-rekap-stat-icon blue"><x-ikon name="users" :size="22" /></div>
            <div class="wk-rekap-stat-info">
                <span>Jumlah Siswa</span>
                <strong>{{ number_format($totalSiswa, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="wk-rekap-stat">
            <div class="wk-rekap-stat-icon green"><x-ikon name="user" :size="22" /></div>
            <div class="wk-rekap-stat-info">
                <span>Siswa Melanggar</span>
                <strong>{{ number_format($siswaMelanggar, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="wk-rekap-stat">
            <div class="wk-rekap-stat-icon orange"><x-ikon name="warning" :size="22" /></div>
            <div class="wk-rekap-stat-info">
                <span>Total Pelanggaran</span>
                <strong>{{ number_format($totalPelanggaran, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="wk-rekap-stat">
            <div class="wk-rekap-stat-icon purple"><x-ikon name="star" :size="22" /></div>
            <div class="wk-rekap-stat-info">
                <span>Total Poin</span>
                <strong>{{ number_format($totalPoin, 0, ',', '.') }}</strong>
            </div>
        </div>

    </div>

    {{-- TABEL SISWA --}}
    <div class="wk-rekap-panel">

        <div class="wk-rekap-panel-header">
            <div class="wk-rekap-panel-title">
                <div class="wk-rekap-panel-icon"><x-ikon name="list" :size="22" /></div>
                <div>
                    <h3>Daftar Kedisiplinan Siswa</h3>
                    <p>Ringkasan pelanggaran dan tahap pembinaan setiap siswa.</p>
                </div>
            </div>

            <div class="wk-rekap-count">
                {{ $totalSiswa }} Siswa
            </div>
        </div>

        @if ($siswa->isEmpty())

            <div class="wk-rekap-empty">
                <div class="wk-rekap-empty-icon"><x-ikon name="list" :size="34" /></div>
                <h3>Data Siswa Belum Tersedia</h3>
                <p>
                    Anda belum memiliki penugasan wali kelas yang aktif,
                    atau belum ada siswa yang terdaftar di kelas tersebut.
                </p>
            </div>

        @else

            <div class="wk-rekap-table-wrap">
                <table class="wk-rekap-table">
                    <thead>
                        <tr>
                            <th style="width:55px;">No.</th>
                            <th>Kelas</th>
                            <th>Siswa</th>
                            <th>Pelanggaran</th>
                            <th>Total Poin</th>
                            <th>Tahap Pembinaan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($siswa as $index => $s)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="wk-rekap-class">
                                        <div class="wk-rekap-class-icon"><x-ikon name="school" :size="22" /></div>
                                        {{ $s->nama_kelas }}
                                    </div>
                                </td>

                                <td>
                                    <div class="wk-rekap-student">
                                        <div class="wk-rekap-avatar">
                                            {{ mb_substr($s->nama_siswa, 0, 1) }}
                                        </div>

                                        <div>
                                            <div class="wk-rekap-student-name">
                                                {{ $s->nama_siswa }}
                                            </div>
                                            <span class="wk-rekap-nis">
                                                NIS: {{ $s->nis }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="wk-rekap-number">
                                        {{ number_format($s->jumlah, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    <span class="wk-rekap-point">
                                        {{ number_format($s->total_poin, 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($s->aturan && $s->aturan->nama_aturan)
                                        <span class="wk-rekap-status warning">
                                            {{ $s->aturan->nama_aturan }}
                                        </span>
                                    @else
                                        <span class="wk-rekap-rule">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- TOTAL --}}
            <div class="wk-rekap-footer">
                <span>
                    Menampilkan <strong>{{ $totalSiswa }}</strong> siswa
                    pada periode yang dipilih.
                </span>

                <span>
                    Total poin kelas:
                    <strong>{{ number_format($totalPoin, 0, ',', '.') }}</strong>
                </span>
            </div>

        @endif

    </div>

</section>
@endsection
