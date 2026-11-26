
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Kedisiplinan Kelas - {{ $periode->nama_periode }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <style>
        * {
            box-sizing: border-box;
        }

        @page {
            size: A4;
            margin: 15mm 14mm 17mm;
        }

        body {
            margin: 0;
            background: #eef2f7;
            color: #26364d;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            line-height: 1.5;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 13px;
            background: #172f57;
            box-shadow: 0 3px 12px rgba(0,0,0,.12);
        }

        .toolbar button {
            padding: 10px 19px;
            border: 0;
            border-radius: 7px;
            background: #fff;
            color: #244b83;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .toolbar button:hover {
            background: #eaf1fb;
        }

        .toolbar .close-btn {
            background: rgba(255,255,255,.13);
            color: #fff;
            border: 1px solid rgba(255,255,255,.2);
        }

        .report {
            width: 210mm;
            min-height: 297mm;
            margin: 25px auto;
            padding: 15mm 14mm 17mm;
            background: #fff;
            box-shadow: 0 5px 25px rgba(30,50,80,.10);
        }

        /* KOP LAPORAN */
        .report-header {
            padding-bottom: 15px;
            border-bottom: 3px solid #244b83;
            position: relative;
            text-align: center;
        }

        .report-header::after {
            content: "";
            display: block;
            height: 1px;
            margin-top: 4px;
            background: #9bb1d0;
        }

        .report-brand {
            margin-bottom: 5px;
            color: #315f9e;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .report-header h1 {
            margin: 0;
            color: #172f57;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: .7px;
        }

        .report-subtitle {
            margin-top: 5px;
            color: #63748b;
            font-size: 10px;
        }

        .report-period {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 13px;
            border: 1px solid #d9e4f2;
            border-radius: 20px;
            background: #f2f6fc;
            color: #315f9e;
            font-size: 9px;
            font-weight: 700;
        }

        /* SECTION */
        .section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 19px 0 10px;
            padding-bottom: 7px;
            border-bottom: 1px solid #dce5f0;
            color: #1d3d68;
            font-size: 12px;
            font-weight: 800;
        }

        .section-title::before {
            content: "";
            width: 4px;
            height: 16px;
            border-radius: 3px;
            background: #315f9e;
        }

        /* KELAS */
        .kelas-block {
            page-break-before: always;
            break-before: page;
        }

        .kelas-block.first {
            page-break-before: auto;
            break-before: auto;
        }

        .kelas-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin: 19px 0 12px;
            padding: 12px 14px;
            border: 1px solid #dce6f3;
            border-left: 4px solid #315f9e;
            border-radius: 7px;
            background: #f3f7fc;
        }

        .kelas-heading-label {
            margin-bottom: 3px;
            color: #7b8ca3;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .kelas-heading h2 {
            margin: 0;
            color: #172f57;
            font-size: 16px;
            font-weight: 800;
        }

        .kelas-heading-badge {
            padding: 6px 10px;
            border-radius: 6px;
            background: #e3ecf8;
            color: #315f9e;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* SUMMARY */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 9px;
            margin-bottom: 15px;
        }

        .summary-item {
            padding: 10px 12px;
            border: 1px solid #e1e8f1;
            border-radius: 7px;
            background: #fbfcfe;
        }

        .summary-label {
            margin-bottom: 4px;
            color: #8290a3;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .summary-value {
            color: #243e64;
            font-size: 15px;
            font-weight: 800;
        }

        .summary-value.small {
            font-size: 11px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 12px;
        }

        th {
            padding: 8px 8px;
            border: 1px solid #d8e1ec;
            background: #eaf0f8;
            color: #24436d;
            font-size: 8px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        td {
            padding: 7px 8px;
            border: 1px solid #e1e7ef;
            color: #43536a;
            font-size: 9px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        tbody tr:nth-child(even) {
            background: #f8fafd;
        }

        .info-table th {
            width: 31%;
            background: #f1f5fa;
            color: #526780;
            text-transform: none;
            letter-spacing: 0;
        }

        .info-table td {
            color: #263d5c;
            font-weight: 600;
        }

        .num {
            width: 48px;
            text-align: center;
        }

        .date-col {
            width: 105px;
        }

        .poin-value {
            color: #b66d1e;
            font-weight: 800;
            text-align: center;
        }

        /* SISWA */
        .siswa-block {
            margin-bottom: 16px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .siswa-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 7px;
            padding: 8px 10px;
            border: 1px solid #e1e8f1;
            border-radius: 6px;
            background: #f6f8fc;
        }

        .siswa-name {
            color: #243e64;
            font-size: 10px;
            font-weight: 800;
        }

        .siswa-nis {
            margin-top: 2px;
            color: #8391a4;
            font-size: 8px;
        }

        .siswa-total {
            padding: 5px 9px;
            border-radius: 5px;
            background: #fff2e3;
            color: #b66d1e;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .empty-message {
            padding: 17px;
            border: 1px dashed #cbd7e6;
            border-radius: 7px;
            background: #f8fafd;
            color: #77869a;
            text-align: center;
            font-size: 9px;
        }

        /* FOOTER */
        .report-footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #dce4ee;
            color: #8390a1;
            font-size: 8px;
            text-align: center;
        }

        .signature-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .signature-box {
            width: 190px;
            color: #40536e;
            font-size: 9px;
            text-align: center;
        }

        .signature-role {
            margin-bottom: 55px;
        }

        .signature-name {
            padding-top: 5px;
            border-top: 1px solid #7b8ba0;
            color: #243e64;
            font-weight: 800;
        }

        /* PRINT */
        @media print {
            body {
                margin: 0;
                background: #fff;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .toolbar {
                display: none !important;
            }

            .report {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .kelas-block {
                page-break-before: always;
                break-before: page;
            }

            .kelas-block.first {
                page-break-before: auto;
                break-before: auto;
            }

            .siswa-block {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }

        @media screen and (max-width: 800px) {
            .report {
                width: 100%;
                margin: 0;
                padding: 25px 18px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <button onclick="window.print()">
            &#128438; Cetak / Simpan PDF
        </button>

        <button class="close-btn" onclick="window.close()">
            Tutup
        </button>
    </div>

    <main class="report">

        {{-- KOP LAPORAN --}}
        <header class="report-header">
            <div class="report-brand">
                Laporan Administrasi Sekolah
            </div>

            <h1>LAPORAN KEDISIPLINAN KELAS</h1>

            <div class="report-subtitle">
                Rekapitulasi Pelanggaran dan Pembinaan Siswa
            </div>

            <div class="report-period">
                PERIODE: {{ $periode->nama_periode }}
                &nbsp; | &nbsp;
                {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->translatedFormat('d F Y') }}
                -
                {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->translatedFormat('d F Y') }}
            </div>
        </header>

        @forelse ($rekap as $r)

            @php
                $barisKelas = $pelanggaran
                    ->get($r->kelas_id, collect())
                    ->groupBy('siswa_id');

                $totalPoinKelas = $barisKelas->sum(function ($baris) {
                    return $baris->sum('poin_diberikan');
                });

                $totalPelanggaranKelas = $barisKelas->sum(function ($baris) {
                    return $baris->count();
                });
            @endphp

            <section class="kelas-block {{ $loop->first ? 'first' : '' }}">

                {{-- IDENTITAS KELAS --}}
                <div class="kelas-heading">
                    <div>
                        <div class="kelas-heading-label">
                            Rekapitulasi Kelas
                        </div>

                        <h2>Kelas {{ $r->nama_kelas }}</h2>
                    </div>

                    <div class="kelas-heading-badge">
                        {{ $r->jumlah_siswa }} Siswa
                    </div>
                </div>

                {{-- RINGKASAN --}}
                <div class="section-title">
                    Ringkasan Kelas
                </div>

                <div class="summary-grid">

                    <div class="summary-item">
                        <div class="summary-label">Wali Kelas</div>
                        <div class="summary-value small">
                            {{ $waliKelas }}
                        </div>
                    </div>

                    <div class="summary-item">
                        <div class="summary-label">Jumlah Siswa</div>
                        <div class="summary-value">
                            {{ number_format($r->jumlah_siswa, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="summary-item">
                        <div class="summary-label">Siswa Melanggar</div>
                        <div class="summary-value">
                            {{ number_format($r->siswa_melanggar, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="summary-item">
                        <div class="summary-label">Total Pelanggaran</div>
                        <div class="summary-value">
                            {{ number_format($totalPelanggaranKelas, 0, ',', '.') }}
                        </div>
                    </div>

                </div>

                {{-- RINCIAN --}}
                <div class="section-title">
                    Rincian Pelanggaran Siswa
                </div>

                @if ($barisKelas->isEmpty())

                    <div class="empty-message">
                        Tidak terdapat catatan pelanggaran siswa pada periode ini.
                    </div>

                @else

                    @foreach ($barisKelas as $siswaId => $baris)

                        @php
                            $s = $baris->first();
                            $totalPoinSiswa = $baris->sum('poin_diberikan');
                        @endphp

                        <div class="siswa-block">

                            <div class="siswa-heading">
                                <div>
                                    <div class="siswa-name">
                                        {{ $s->nama_siswa }}
                                    </div>

                                    <div class="siswa-nis">
                                        NIS: {{ $s->nis }}
                                    </div>
                                </div>

                                <div class="siswa-total">
                                    {{ number_format($totalPoinSiswa, 0, ',', '.') }} Poin
                                </div>
                            </div>

                            <table>
                                <thead>
                                    <tr>
                                        <th class="date-col">Waktu Kejadian</th>
                                        <th>Pelanggaran</th>
                                        <th class="num">Poin</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($baris as $b)
                                        <tr>
                                            <td>
                                                {{ \Carbon\Carbon::parse($b->waktu_kejadian)->translatedFormat('d M Y') }}
                                                <br>
                                                {{ \Carbon\Carbon::parse($b->waktu_kejadian)->format('H:i') }}
                                            </td>

                                            <td>
                                                <strong>{{ $b->nama_pelanggaran }}</strong>
                                            </td>

                                            <td class="poin-value">
                                                {{ $b->poin_diberikan }}
                                            </td>

                                            <td>
                                                {{ $b->keterangan ?? '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>

                    @endforeach

                @endif

            </section>

        @empty

            <div class="empty-message" style="margin-top:25px;">
                Anda belum memiliki penugasan wali kelas yang aktif,
                atau belum tersedia data siswa untuk direkap.
            </div>

        @endforelse

        {{-- TANDA TANGAN --}}
        @if ($rekap->isNotEmpty())
            <div class="signature-area">
                <div class="signature-box">
                    <div class="signature-role">
                        Wali Kelas,
                        <br>
                        {{ $rekap->first()->nama_kelas }}
                    </div>

                    <div class="signature-name">
                        {{ $waliKelas }}
                    </div>
                </div>
            </div>
        @endif

        {{-- FOOTER --}}
        <footer class="report-footer">
            Dokumen ini dicetak oleh {{ $pencetak }}
            pada {{ now()->translatedFormat('d F Y, H:i') }}.
            <br>
            Laporan Rekapitulasi Kedisiplinan Siswa
        </footer>

    </main>

</body>
</html>
