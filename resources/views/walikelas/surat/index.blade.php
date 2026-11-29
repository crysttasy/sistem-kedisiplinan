
@extends('layouts.app')

@section('title', 'Surat dari Kesiswaan')
@section('role', 'Wali Kelas')
@section('heading', 'Surat dari Kesiswaan')
@section('subheading', 'Arsip surat yang telah diterbitkan untuk siswa di kelas Anda.')

@section('content')

<style>
    .surat-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    /* HEADER */
    .surat-welcome {
        position: relative;
        overflow: hidden;
        padding: 26px 30px;
        border-radius: 18px;
        background: linear-gradient(125deg, #172f57 0%, #244b83 58%, #315f9e 100%);
        color: #fff;
        box-shadow: 0 12px 30px rgba(30, 61, 105, .16);
    }

    .surat-welcome::after {
        content: "";
        position: absolute;
        width: 210px;
        height: 210px;
        right: -65px;
        top: -100px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(255,255,255,.035),
                    0 0 0 50px rgba(255,255,255,.025);
    }

    .surat-welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #c7dbfa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .surat-welcome h2 {
        margin: 0 0 7px;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
    }

    .surat-welcome p {
        max-width: 550px;
        margin: 0;
        color: #d9e6f8;
        font-size: 13px;
        line-height: 1.7;
    }

    /* PANEL */
    .surat-panel {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e7edf5;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(25, 45, 75, .045);
    }

    .surat-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 21px 24px;
        border-bottom: 1px solid #edf1f6;
    }

    .surat-panel-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .surat-panel-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 19px;
    }

    .surat-panel-title h3 {
        margin: 0;
        color: #1d3558;
        font-size: 15px;
        font-weight: 800;
    }

    .surat-panel-title p {
        margin: 4px 0 0;
        color: #8996a8;
        font-size: 11px;
    }

    .surat-total {
        padding: 7px 12px;
        border-radius: 9px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* SEARCH */
    .surat-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 18px 24px;
        border-bottom: 1px solid #edf1f6;
    }

    .surat-search {
        position: relative;
        flex: 1;
        max-width: 420px;
    }

    .surat-search span {
        position: absolute;
        top: 50%;
        left: 13px;
        transform: translateY(-50%);
        color: #91a0b4;
        font-size: 16px;
    }

    .surat-search input {
        width: 100%;
        height: 42px;
        padding: 0 14px 0 39px;
        border: 1px solid #e1e8f0;
        border-radius: 10px;
        outline: none;
        background: #f9fbfd;
        color: #243b5c;
        font-size: 12px;
        transition: .2s ease;
        box-sizing: border-box;
    }

    .surat-search input:focus {
        border-color: #527db8;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(49, 95, 158, .09);
    }

    .surat-search input::placeholder {
        color: #a0adbd;
    }

    .surat-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 42px;
        padding: 0 17px;
        border: none;
        border-radius: 10px;
        background: #315f9e;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .surat-btn:hover {
        background: #244b83;
        color: #fff;
        transform: translateY(-1px);
    }

    .surat-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 14px;
        border: 1px solid #e1e8f0;
        border-radius: 10px;
        background: #fff;
        color: #66768c;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .surat-reset:hover {
        background: #f5f8fc;
        color: #315f9e;
    }

    /* TABLE */
    .surat-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .surat-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }

    .surat-table thead th {
        padding: 14px 18px;
        background: #f7f9fc;
        color: #78879b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .65px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .surat-table tbody td {
        padding: 16px 18px;
        border-bottom: 1px solid #edf1f6;
        color: #53647b;
        font-size: 12px;
        vertical-align: middle;
    }

    .surat-table tbody tr:last-child td {
        border-bottom: none;
    }

    .surat-table tbody tr {
        transition: background .18s ease;
    }

    .surat-table tbody tr:hover {
        background: #f9fbfe;
    }

    .surat-number {
        color: #315f9e !important;
        font-weight: 700;
        white-space: nowrap;
    }

    .surat-student {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 160px;
    }

    .surat-student-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .surat-student-name {
        color: #253d60;
        font-size: 12px;
        font-weight: 700;
    }

    .surat-perihal {
        max-width: 230px;
        color: #52647d;
        line-height: 1.5;
    }

    .surat-date {
        white-space: nowrap;
        color: #718096;
    }

    .surat-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        background: #eaf7ef;
        color: #25804a;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .surat-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #2da665;
    }

    .surat-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 13px;
        border: 1px solid #dce7f5;
        border-radius: 8px;
        background: #f4f8fd;
        color: #315f9e;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .surat-action:hover {
        border-color: #315f9e;
        background: #315f9e;
        color: #fff;
    }

    /* EMPTY STATE */
    .surat-empty {
        padding: 65px 25px;
        text-align: center;
    }

    .surat-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 76px;
        height: 76px;
        margin: 0 auto 18px;
        border-radius: 22px;
        background: #edf3fc;
        color: #315f9e;
        font-size: 30px;
    }

    .surat-empty h3 {
        margin: 0 0 8px;
        color: #253d60;
        font-size: 17px;
        font-weight: 800;
    }

    .surat-empty p {
        max-width: 400px;
        margin: 0 auto;
        color: #8a97a9;
        font-size: 12px;
        line-height: 1.7;
    }

    /* PAGINATION */
    .surat-pagination {
        padding: 16px 24px;
        border-top: 1px solid #edf1f6;
    }

    .surat-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .surat-pagination nav p {
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .surat-welcome {
            padding: 23px 20px;
        }

        .surat-welcome h2 {
            font-size: 19px;
        }

        .surat-panel-header {
            padding: 17px;
        }

        .surat-filter {
            flex-wrap: wrap;
            padding: 15px 17px;
        }

        .surat-search {
            flex-basis: 100%;
            max-width: none;
        }

        .surat-btn,
        .surat-reset {
            flex: 1;
        }

        .surat-pagination {
            padding: 14px 17px;
        }
    }
</style>

<section class="section surat-page">

    {{-- HEADER --}}
    <div class="surat-welcome">
        <div class="surat-welcome-label">
            <span>▣</span>
            ARSIP SURAT SEKOLAH
        </div>

        <h2>Surat dari Kesiswaan</h2>

        <p>
            Seluruh surat resmi yang telah diterbitkan oleh bagian Kesiswaan
            untuk siswa di kelas Anda dapat dilihat melalui halaman ini.
        </p>
    </div>

    {{-- DAFTAR SURAT --}}
    <div class="surat-panel">

        <div class="surat-panel-header">
            <div class="surat-panel-title">
                <div class="surat-panel-icon"><x-ikon name="file" :size="22" /></div>
                <div>
                    <h3>Daftar Surat Siswa</h3>
                    <p>Informasi surat yang diterbitkan Kesiswaan</p>
                </div>
            </div>

            <div class="surat-total">
                {{ $data->total() }} Surat
            </div>
        </div>

        {{-- PENCARIAN --}}
        <form method="GET" action="{{ route('walikelas.surat.index') }}"
              class="surat-filter">

            <div class="surat-search">
                <span><x-ikon name="search" :size="16" /></span>
                <input
                    type="text"
                    name="cari"
                    value="{{ $cari }}"
                    placeholder="Cari nomor surat, nama siswa, atau perihal..."
                >
            </div>

            <button type="submit" class="surat-btn">
                <x-ikon name="search" :size="16" /> Cari Surat
            </button>

            @if ($cari)
                <a href="{{ route('walikelas.surat.index') }}" class="surat-reset">
                    Reset
                </a>
            @endif
        </form>

        {{-- ISI TABEL --}}
        @if ($data->isEmpty())

            <div class="surat-empty">
                <div class="surat-empty-icon"><x-ikon name="mail" :size="34" /></div>

                <h3>
                    {{ $cari ? 'Surat Tidak Ditemukan' : 'Belum Ada Surat' }}
                </h3>

                <p>
                    {{ $cari
                        ? 'Tidak ditemukan surat yang sesuai dengan kata kunci pencarian Anda. Coba gunakan kata kunci lain.'
                        : 'Surat yang telah diterbitkan oleh Kesiswaan untuk siswa di kelas Anda akan ditampilkan di sini.' }}
                </p>
            </div>

        @else

            <div class="surat-table-wrap">
                <table class="surat-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No.</th>
                            <th>Nomor Surat</th>
                            <th>Siswa</th>
                            <th>Perihal</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($data as $index => $r)
                            <tr>
                                <td>
                                    {{ $data->firstItem() + $index }}
                                </td>

                                <td class="surat-number">
                                    {{ $r->nomor_surat }}
                                </td>

                                <td>
                                    <div class="surat-student">
                                        <div class="surat-student-avatar">
                                            {{ mb_substr($r->nama_siswa, 0, 1) }}
                                        </div>

                                        <div class="surat-student-name">
                                            {{ $r->nama_siswa }}
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="surat-perihal">
                                        {{ $r->perihal }}
                                    </div>
                                </td>

                                <td class="surat-date">
                                    {{ \Carbon\Carbon::parse($r->tanggal_surat)->translatedFormat('d M Y') }}
                                </td>

                                <td>
                                    <span class="surat-status">
                                        Diterbitkan
                                    </span>
                                </td>

                                <td style="text-align:center;">
                                    <a
                                        href="{{ route('walikelas.surat.show', $r->id) }}"
                                        class="surat-action"
                                    >
                                        Lihat Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

        {{-- PAGINATION --}}
        @if ($data->hasPages())
            <div class="surat-pagination">
                {{ $data->appends(request()->query())->links('pagination::default') }}
            </div>
        @endif

    </div>

</section>
@endsection
