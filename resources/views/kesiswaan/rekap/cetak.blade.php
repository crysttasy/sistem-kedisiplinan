
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Laporan Rekapitulasi Kedisiplinan - {{ $periode->nama_periode }}
    </title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <style>
        * {
            box-sizing: border-box;
        }

        @page {
            size: A4 portrait;
            margin: 15mm 15mm 17mm;
        }

        body {
            margin: 0;
            background: #eef2f7;
            color: #26364b;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            line-height: 1.5;
        }

        /* =========================================
           TOOLBAR
        ========================================= */

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 25px;
            background: #172f57;
            color: #fff;
            box-shadow: 0 3px 15px rgba(0,0,0,.12);
        }

        .toolbar-info strong {
            display: block;
            font-size: 13px;
        }

        .toolbar-info span {
            color: #c7d8ef;
            font-size: 10px;
        }

        .toolbar button {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            background: #fff;
            color: #244b83;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .toolbar button:hover {
            background: #eaf1fb;
        }

        /* =========================================
           HALAMAN
        ========================================= */

        .document {
            width: 210mm;
            min-height: 297mm;
            margin: 25px auto;
            padding: 15mm;
            background: #fff;
            box-shadow: 0 5px 30px rgba(20, 40, 70, .10);
        }

        /* =========================================
           KOP SEKOLAH
        ========================================= */

        .kop {
            display: table;
            width: 100%;
            table-layout: fixed;
            padding-bottom: 13px;
            border-bottom: 3px solid #172f57;
            margin-bottom: 4px;
        }

        .kop-logo,
        .kop-identitas,
        .kop-spacer {
            display: table-cell;
            vertical-align: middle;
        }

        .kop-logo {
            width: 85px;
            text-align: left;
        }

        .kop-logo img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }

        .kop-spacer {
            width: 85px;
        }

        .kop-identitas {
            text-align: center;
        }

        .kop-identitas h1 {
            margin: 0 0 5px;
            color: #172f57;
            font-family: "Times New Roman", serif;
            font-size: 19px;
            font-weight: 800;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .kop-identitas p {
            margin: 2px 0;
            color: #42536b;
            font-size: 9px;
            line-height: 1.4;
        }

        .kop-garis {
            height: 2px;
            margin-bottom: 23px;
            border-bottom: 1px solid #172f57;
        }

        /* =========================================
           JUDUL LAPORAN
        ========================================= */

        .report-heading {
            margin-bottom: 19px;
            text-align: center;
        }

        .report-heading .label {
            margin-bottom: 5px;
            color: #5477a4;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .report-heading h2 {
            margin: 0 0 7px;
            color: #172f57;
            font-size: 17px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .report-heading p {
            margin: 2px 0;
            color: #65758b;
            font-size: 9px;
        }

        /* =========================================
           INFORMASI LAPORAN
        ========================================= */

        .report-info {
            display: table;
            width: 100%;
            margin-bottom: 19px;
            padding: 10px 13px;
            border: 1px solid #dce5f0;
            border-radius: 5px;
            background: #f6f8fc;
        }

        .report-info-item {
            display: table-cell;
            width: 33.33%;
            vertical-align: middle;
        }

        .report-info-item span {
            display: block;
            margin-bottom: 3px;
            color: #8492a6;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .report-info-item strong {
            color: #263f62;
            font-size: 9px;
        }

        /* =========================================
           RINGKASAN STATISTIK
        ========================================= */

        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 19px 0 10px;
            padding-bottom: 7px;
            border-bottom: 1px solid #dce5f0;
            color: #172f57;
            font-size: 11px;
            font-weight: 800;
        }

        .section-number {
            display: inline-block;
            padding: 4px 7px;
            border-radius: 4px;
            background: #edf3fc;
            color: #315f9e;
            font-size: 9px;
        }

        .stat-grid {
            display: table;
            width: 100%;
            table-layout: fixed;
            border-spacing: 7px 0;
            margin: 0 -7px 16px;
        }

        .stat-card {
            display: table-cell;
            padding: 11px 8px;
            border: 1px solid #e1e8f1;
            border-top: 3px solid #315f9e;
            border-radius: 5px;
            background: #f8fafd;
            text-align: center;
        }

        .stat-card.green {
            border-top-color: #329568;
        }

        .stat-card.orange {
            border-top-color: #d99438;
        }

        .stat-card.purple {
            border-top-color: #8666bd;
        }

        .stat-card span {
            display: block;
            margin-bottom: 4px;
            color: #7d8ca1;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .stat-card strong {
            display: block;
            color: #203d65;
            font-size: 19px;
            font-weight: 800;
        }

        /* =========================================
           TABEL
        ========================================= */

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table {
            margin-bottom: 12px;
        }

        .report-table thead {
            display: table-header-group;
        }

        .report-table th {
            padding: 8px 7px;
            border: 1px solid #294a76;
            background: #244b83;
            color: #fff;
            font-size: 8px;
            font-weight: 700;
            text-align: left;
            vertical-align: middle;
        }

        .report-table td {
            padding: 7px;
            border: 1px solid #dce3ec;
            color: #394b63;
            font-size: 8.5px;
            vertical-align: top;
        }

        .report-table tbody tr:nth-child(even) {
            background: #f6f8fb;
        }

        .report-table tfoot th {
            padding: 8px 7px;
            border: 1px solid #cbd8e8;
            background: #eaf0f8;
            color: #244b83;
            font-size: 8.5px;
            font-weight: 800;
        }

        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .text-bold {
            font-weight: 700;
        }

        .point-value {
            color: #bd7825;
            font-weight: 800;
        }

        /* =========================================
           RINCIAN KELAS
        ========================================= */

        .kelas-block {
            margin-top: 18px;
        }

        .kelas-block.page-break {
            break-before: page;
            page-break-before: always;
        }

        .kelas-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 11px;
            padding: 10px 13px;
            border-left: 4px solid #315f9e;
            border-radius: 3px;
            background: #edf3fc;
        }

        .kelas-heading h3 {
            margin: 0;
            color: #244b83;
            font-size: 12px;
            font-weight: 800;
        }

        .kelas-heading span {
            color: #6d819c;
            font-size: 8px;
        }

        .empty-message {
            padding: 13px;
            border: 1px dashed #d6e0ec;
            border-radius: 5px;
            color: #8795a8;
            font-size: 9px;
            text-align: center;
        }

        /* =========================================
           DATA SISWA
        ========================================= */

        .siswa-block {
            margin-bottom: 17px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .siswa-heading {
            display: table;
            width: 100%;
            margin-bottom: 7px;
            padding: 8px 10px;
            border: 1px solid #e0e8f2;
            border-radius: 4px;
            background: #f8fafd;
        }

        .siswa-name {
            display: table-cell;
            color: #263f62;
            font-size: 9px;
            font-weight: 800;
        }

        .siswa-total {
            display: table-cell;
            color: #bd7825;
            font-size: 9px;
            font-weight: 800;
            text-align: right;
            white-space: nowrap;
        }

        .subtable-title {
            margin: 10px 0 5px;
            color: #315f9e;
            font-size: 8px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .subtable {
            margin-bottom: 7px;
        }

        .subtable th {
            padding: 6px;
            border: 1px solid #d5dfeb;
            background: #edf2f8;
            color: #385372;
            font-size: 7.5px;
            font-weight: 800;
            text-align: left;
        }

        .subtable td {
            padding: 6px;
            border: 1px solid #e0e6ee;
            color: #46566b;
            font-size: 7.5px;
            vertical-align: top;
        }

        .subtable tbody tr:nth-child(even) {
            background: #f8fafd;
        }

        .subtable thead {
            display: table-header-group;
        }

        .subtable tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .no-followup {
            margin: 5px 0 0;
            color: #8b98a9;
            font-size: 8px;
            font-style: italic;
        }

        /* =========================================
           FOOTER
        ========================================= */

        .report-footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #dce5f0;
            color: #718096;
            font-size: 8px;
            line-height: 1.6;
            text-align: center;
        }

        /* =========================================
           PRINT
        ========================================= */

        @media print {
            html,
            body {
                width: 100%;
                margin: 0;
                padding: 0;
                background: #fff;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .toolbar {
                display: none !important;
            }

            .document {
                width: auto;
                min-height: 0;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .kelas-block.page-break {
                break-before: page;
                page-break-before: always;
            }

            .siswa-block {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .report-table tr,
            .subtable tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .report-footer {
                break-inside: avoid;
            }
        }

        @media screen {
            .document {
                min-height: 297mm;
            }
        }
    </style>
</head>

<body>

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <div class="toolbar-info">
            <strong>Pratinjau Laporan Kedisiplinan</strong>
            <span>{{ $periode->nama_periode }}</span>
        </div>

        <button type="button" onclick="window.print()">
            &#128438; Cetak / Simpan PDF
        </button>
    </div>

    <main class="document">

        {{-- KOP SEKOLAH --}}
        <div class="kop">

            <div class="kop-logo">
                @if (isset($identitas) && !empty($identitas->logo))
                    <img
                        src="{{ asset('storage/' . $identitas->logo) }}"
                        alt="Logo Sekolah"
                    >
                @endif
            </div>

            <div class="kop-identitas">
                <h1>
                    {{ $identitas->nama_sekolah ?? 'SMP NEGERI 67 BANDUNG' }}
                </h1>

                @if (!empty($identitas->alamat))
                    <p>{{ $identitas->alamat }}</p>
                @endif

                @if (!empty($identitas->nomor_telepon) || !empty($identitas->email))
                    <p>
                        @if (!empty($identitas->nomor_telepon))
                            Telp. {{ $identitas->nomor_telepon }}
                        @endif

                        @if (!empty($identitas->nomor_telepon) && !empty($identitas->email))
                            &nbsp; | &nbsp;
                        @endif

                        @if (!empty($identitas->email))
                            {{ $identitas->email }}
                        @endif
                    </p>
                @endif
            </div>

            <div class="kop-spacer"></div>

        </div>

        <div class="kop-garis"></div>

        {{-- JUDUL --}}
        <div class="report-heading">
            <div class="label">Dokumen Resmi Sekolah</div>

            <h2>Laporan Rekapitulasi Kedisiplinan Siswa</h2>

            <p>
                Periode {{ $periode->nama_periode }}
            </p>

            <p>
                {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->translatedFormat('d F Y') }}
                -
                {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->translatedFormat('d F Y') }}
            </p>
        </div>

        {{-- INFORMASI LAPORAN --}}
        <div class="report-info">
            <div class="report-info-item">
                <span>Periode</span>
                <strong>{{ $periode->nama_periode }}</strong>
            </div>

            <div class="report-info-item">
                <span>Jumlah Kelas</span>
                <strong>{{ $rekap->count() }} Kelas</strong>
            </div>

            <div class="report-info-item">
                <span>Tanggal Cetak</span>
                <strong>{{ now()->translatedFormat('d F Y') }}</strong>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="section-title">
            <span class="section-number">01</span>
            RINGKASAN REKAPITULASI
        </div>

        @php
            $totalSiswa = $rekap->sum('jumlah_siswa');
            $totalMelanggar = $rekap->sum('siswa_melanggar');
            $totalPelanggaran = $rekap->sum('jumlah_pelanggaran');
            $totalPoin = $rekap->sum('total_poin');
        @endphp

        <div class="stat-grid">

            <div class="stat-card">
                <span>Total Siswa</span>
                <strong>{{ number_format($totalSiswa, 0, ',', '.') }}</strong>
            </div>

            <div class="stat-card green">
                <span>Siswa Melanggar</span>
                <strong>{{ number_format($totalMelanggar, 0, ',', '.') }}</strong>
            </div>

            <div class="stat-card orange">
                <span>Jumlah Pelanggaran</span>
                <strong>{{ number_format($totalPelanggaran, 0, ',', '.') }}</strong>
            </div>

            <div class="stat-card purple">
                <span>Total Poin</span>
                <strong>{{ number_format($totalPoin, 0, ',', '.') }}</strong>
            </div>

        </div>

        {{-- TABEL RINGKASAN KELAS --}}
        <div class="section-title">
            <span class="section-number">02</span>
            RINGKASAN PER KELAS
        </div>

        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 7%;" class="text-center">No.</th>
                    <th>Kelas</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th class="text-center">Siswa Melanggar</th>
                    <th class="text-center">Pelanggaran</th>
                    <th class="text-center">Total Poin</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($rekap as $r)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-bold">{{ $r->nama_kelas }}</td>
                        <td class="text-center">{{ $r->jumlah_siswa }}</td>
                        <td class="text-center">{{ $r->siswa_melanggar }}</td>
                        <td class="text-center">{{ $r->jumlah_pelanggaran }}</td>
                        <td class="text-center point-value">{{ $r->total_poin }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Tidak ada data rekapitulasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="2">TOTAL KESELURUHAN</th>
                    <th class="text-center">{{ $totalSiswa }}</th>
                    <th class="text-center">{{ $totalMelanggar }}</th>
                    <th class="text-center">{{ $totalPelanggaran }}</th>
                    <th class="text-center">{{ $totalPoin }}</th>
                </tr>
            </tfoot>
        </table>

        {{-- RINCIAN PER KELAS DAN SISWA --}}
        <div class="section-title">
            <span class="section-number">03</span>
            RINCIAN PELANGGARAN DAN TINDAK LANJUT
        </div>

        @forelse ($rekap as $r)

            @php
                $barisKelas = $pelanggaran
                    ->get($r->kelas_id, collect())
                    ->groupBy('siswa_id');
            @endphp

            <div class="kelas-block {{ $loop->first ? '' : 'page-break' }}">

                <div class="kelas-heading">
                    <h3>KELAS {{ $r->nama_kelas }}</h3>
                    <span>
                        {{ $barisKelas->count() }} Siswa Melanggar
                    </span>
                </div>

                @if ($barisKelas->isEmpty())

                    <div class="empty-message">
                        Tidak ada pelanggaran pada kelas ini selama periode laporan.
                    </div>

                @else

                    @foreach ($barisKelas as $siswaId => $baris)

                        @php
                            $s = $baris->first();
                        @endphp

                        <div class="siswa-block">

                            {{-- IDENTITAS SISWA --}}
                            <div class="siswa-heading">
                                <div class="siswa-name">
                                    {{ $loop->iteration }}.
                                    {{ $s->nama_siswa }}
                                    <span style="font-weight:400;">
                                        (NIS: {{ $s->nis }})
                                    </span>
                                </div>

                                <div class="siswa-total">
                                    Total {{ $baris->sum('poin_diberikan') }} Poin
                                </div>
                            </div>

                            {{-- RIWAYAT PELANGGARAN --}}
                            <div class="subtable-title">
                                Riwayat Pelanggaran
                            </div>

                            <table class="subtable">
                                <thead>
                                    <tr>
                                        <th style="width: 19%;">Waktu Kejadian</th>
                                        <th>Pelanggaran</th>
                                        <th style="width: 9%;" class="text-center">Poin</th>
                                        <th style="width: 27%;">Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($baris as $b)
                                        <tr>
                                            <td>
                                                {{ \Carbon\Carbon::parse($b->waktu_kejadian)->translatedFormat('d M Y H:i') }}
                                            </td>

                                            <td>{{ $b->nama_pelanggaran }}</td>

                                            <td class="text-center point-value">
                                                {{ $b->poin_diberikan }}
                                            </td>

                                            <td>{{ $b->keterangan ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{-- TINDAK LANJUT --}}
                            @php
                                $tl = $tindakLanjut->get($siswaId, collect());
                            @endphp

                            <div class="subtable-title">
                                Riwayat Tindak Lanjut
                            </div>

                            @if ($tl->isNotEmpty())

                                <table class="subtable">
                                    <thead>
                                        <tr>
                                            <th style="width: 18%;">Tanggal</th>
                                            <th>Konsekuensi</th>
                                            <th style="width: 13%;">Tingkat</th>
                                            <th style="width: 17%;">Petugas</th>
                                            <th style="width: 17%;">Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($tl as $t)
                                            <tr>
                                                <td>
                                                    {{ \Carbon\Carbon::parse($t->tanggal_tindak_lanjut)->translatedFormat('d M Y H:i') }}
                                                </td>

                                                <td>
                                                    <strong>{{ $t->nama_konsekuensi }}</strong>

                                                    @if ($t->catatan)
                                                        <br>
                                                        <span style="color:#78879a;">
                                                            {{ $t->catatan }}
                                                        </span>
                                                    @endif
                                                </td>

                                                <td>{{ $t->tingkat ?? '-' }}</td>

                                                <td>{{ $t->petugas }}</td>

                                                <td>
                                                    {{ \App\Http\Controllers\TindakLanjutController::LABEL[$t->status] ?? $t->status }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            @else

                                <p class="no-followup">
                                    Belum ada konsekuensi yang ditetapkan.
                                </p>

                            @endif

                        </div>

                    @endforeach

                @endif

            </div>

        @empty

            <div class="empty-message">
                Tidak ada data pelanggaran untuk ditampilkan.
            </div>

        @endforelse

        {{-- FOOTER --}}
        <div class="report-footer">
            <strong>{{ $identitas->nama_sekolah ?? 'SMP Negeri 67 Bandung' }}</strong>
            <br>
            Dokumen ini merupakan laporan rekapitulasi kedisiplinan siswa.
            <br>
            Dicetak oleh {{ $pencetak }}
            pada {{ now()->translatedFormat('d F Y, H:i') }}.
        </div>

    </main>

</body>
</html>
