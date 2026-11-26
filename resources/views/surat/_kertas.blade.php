
<div class="kertas">

    {{-- KOP SURAT --}}
    <div class="kop">
        <div class="kop-logo">
            @if (!empty($identitas->logo))
                <img
                    src="{{ asset('storage/' . $identitas->logo) }}"
                    alt="Logo Sekolah"
                >
            @endif
        </div>

        <div class="kop-identitas">
            <h2>{{ $identitas->nama_sekolah ?? 'Nama Sekolah' }}</h2>

            @if (!empty($identitas->alamat))
                <p>{{ $identitas->alamat }}</p>
            @endif

            @if (!empty($identitas->nomor_telepon) || !empty($identitas->email))
                <p>
                    @if (!empty($identitas->nomor_telepon))
                        Telp. {{ $identitas->nomor_telepon }}
                    @endif

                    @if (!empty($identitas->nomor_telepon) && !empty($identitas->email))
                        &nbsp;|&nbsp;
                    @endif

                    @if (!empty($identitas->email))
                        {{ $identitas->email }}
                    @endif
                </p>
            @endif
        </div>

        <div class="kop-logo-spacer"></div>
    </div>

    {{-- GARIS KOP --}}
    <div class="kop-garis">
        <div></div>
    </div>

    {{-- INFORMASI SURAT --}}
    <table class="kertas-meta">
        <tr>
            <td>Nomor</td>
            <td>:</td>
            <td>{{ $surat->nomor_surat }}</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>:</td>
            <td>{{ $surat->perihal }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    {{-- ISI SURAT --}}
    <div class="kertas-isi">{{ $surat->isi_surat }}</div>

    {{-- TANDA TANGAN --}}
    <div class="ttd">
        <div class="ttd-jabatan">
            {{ $surat->jabatan_penandatangan }}
        </div>

        <div class="ttd-ruang"></div>

        <div class="ttd-nama">
            {{ $surat->nama_penandatangan }}
        </div>

        @if ($surat->nip_penandatangan)
            <div class="ttd-nip">
                NIP. {{ $surat->nip_penandatangan }}
            </div>
        @endif
    </div>

</div>

<style>
    /* =====================================================
       KERTAS SURAT
    ===================================================== */

    .kertas {
        width: 100%;
        max-width: 800px;
        min-height: 950px;
        margin: 0 auto;
        padding: 55px 65px;
        box-sizing: border-box;

        background: #ffffff;
        color: #202b3c;

        font-family: "Times New Roman", serif;
        font-size: 12pt;
        line-height: 1.65;

        border: 1px solid #e5eaf1;
        box-shadow: 0 8px 35px rgba(20, 35, 60, .09);
    }

    /* =====================================================
       KOP SURAT
    ===================================================== */

    .kop {
        display: grid;
        grid-template-columns: 95px minmax(0, 1fr) 95px;
        align-items: center;
        width: 100%;
        min-height: 95px;
        padding-bottom: 15px;
        text-align: center;
        box-sizing: border-box;
    }

    .kop-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 95px;
    }

    .kop-logo img {
        display: block;
        width: 78px;
        height: 78px;
        object-fit: contain;
    }

    .kop-logo-spacer {
        width: 95px;
    }

    .kop-identitas {
        min-width: 0;
        text-align: center;
    }

    .kop-identitas h2 {
        margin: 0 0 5px;
        font-family: "Times New Roman", serif;
        font-size: 17pt;
        font-weight: 700;
        line-height: 1.3;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: #172b4d;
    }

    .kop-identitas p {
        margin: 2px 0;
        font-size: 10.5pt;
        line-height: 1.4;
        color: #344054;
    }

    /* =====================================================
       GARIS KOP
    ===================================================== */

    .kop-garis {
        width: 100%;
        border-top: 3px solid #172b4d;
        padding-top: 4px;
        margin-bottom: 30px;
        box-sizing: border-box;
    }

    .kop-garis div {
        border-top: 1px solid #172b4d;
    }

    /* =====================================================
       INFORMASI SURAT
    ===================================================== */

    .kertas-meta {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 32px;
        font-size: 11.5pt;
    }

    .kertas-meta td {
        padding: 2px 4px;
        vertical-align: top;
    }

    .kertas-meta td:first-child {
        width: 90px;
    }

    .kertas-meta td:nth-child(2) {
        width: 15px;
    }

    /* =====================================================
       ISI SURAT
    ===================================================== */

    .kertas-isi {
        min-height: 350px;
        margin-top: 10px;
        font-size: 12pt;
        line-height: 1.8;
        text-align: justify;
        white-space: pre-line;
        overflow-wrap: break-word;
    }

    /* =====================================================
       TANDA TANGAN
    ===================================================== */

    .ttd {
        width: 260px;
        margin: 45px 0 0 auto;
        text-align: left;
        font-size: 11.5pt;
        line-height: 1.5;

        page-break-inside: avoid;
        break-inside: avoid;
    }

    .ttd-jabatan {
        min-height: 28px;
    }

    .ttd-ruang {
        height: 85px;
    }

    .ttd-nama {
        font-weight: 700;
        text-decoration: underline;
    }

    .ttd-nip {
        margin-top: 2px;
        font-size: 10.5pt;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media screen and (max-width: 700px) {
        .kertas {
            min-height: auto;
            padding: 30px 20px;
            font-size: 11pt;
        }

        .kop {
            grid-template-columns: 65px minmax(0, 1fr) 0;
            min-height: 70px;
        }

        .kop-logo {
            width: 65px;
        }

        .kop-logo img {
            width: 55px;
            height: 55px;
        }

        .kop-logo-spacer {
            display: none;
        }

        .kop-identitas h2 {
            font-size: 12pt;
        }

        .kop-identitas p {
            font-size: 8pt;
        }

        .kertas-meta {
            font-size: 10.5pt;
        }

        .kertas-isi {
            font-size: 11pt;
        }

        .ttd {
            max-width: 100%;
        }
    }

    /* =====================================================
       PRINT / SIMPAN PDF
    ===================================================== */

    @media print {
        @page {
            size: A4 portrait;
            margin: 2cm;
        }

        .kertas {
            width: 100%;
            max-width: none;
            min-height: 0;
            margin: 0;
            padding: 0;

            border: none;
            box-shadow: none;

            background: #ffffff;
            color: #000000;
            font-size: 12pt;
        }

        .kop {
            grid-template-columns: 95px minmax(0, 1fr) 95px;
        }

        .kop-logo img {
            width: 78px;
            height: 78px;
        }

        .kop-logo-spacer {
            display: block;
        }

        .kop-identitas h2,
        .kop-identitas p {
            color: #000000;
        }

        .kop-garis {
            border-color: #000000;
        }

        .kop-garis div {
            border-color: #000000;
        }

        .kertas-isi,
        .ttd {
            color: #000000;
        }

        .kertas-isi {
            min-height: 0;
        }
    }
</style>
