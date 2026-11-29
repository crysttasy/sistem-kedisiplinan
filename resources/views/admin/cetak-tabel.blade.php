<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #E9EEF6; color: #1E2B40; font-family: "Plus Jakarta Sans", "Segoe UI", system-ui, Arial, sans-serif; font-size: 11px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .aksi { position: sticky; top: 0; z-index: 5; display: flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 12px 24px; background: #14305C; color: #fff; box-shadow: 0 6px 20px rgba(12,27,48,.25); }
        .aksi button { padding: 9px 18px; border: 0; border-radius: 10px; background: #fff; color: #14305C; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
        .aksi span { font-size: 12px; opacity: .75; }
        .halaman { max-width: 1040px; margin: 24px auto 50px; padding: 14mm 12mm 12mm; border-radius: 8px; background: #fff; box-shadow: 0 16px 50px rgba(20,35,60,.18); position: relative; overflow: hidden; }
        .halaman::before { content: ""; position: absolute; inset: 0 0 auto 0; height: 7px; background: linear-gradient(90deg, #14305C, #2F5DAA 60%, #66B5D6); }
        .kop { padding-bottom: 8px; text-align: center; line-height: 1.5; color: #6B7C93; }
        .kop strong { display: block; color: #14305C; font-size: 17px; letter-spacing: .5px; text-transform: uppercase; }
        .kop-garis { height: 4px; margin: 4px 0 14px; border-radius: 4px; background: linear-gradient(90deg, #14305C, #2F5DAA 55%, #66B5D6); }
        h2 { margin: 6px 0 4px; color: #14305C; font-size: 19px; text-align: center; }
        .filter { margin: 0 0 14px; color: #6B7C93; text-align: center; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { padding: 8px 9px; background: #14305C; color: #fff; font-size: 10px; letter-spacing: .5px; text-align: left; text-transform: uppercase; }
        th:first-child { border-top-left-radius: 8px; } th:last-child { border-top-right-radius: 8px; }
        td { padding: 7px 9px; border-bottom: 1px solid #E5ECF7; vertical-align: top; white-space: pre-wrap; word-break: break-word; }
        tbody tr:nth-child(even) td { background: #F7FAFE; }
        .foot { margin-top: 14px; padding-top: 8px; border-top: 2px solid #D7E2F3; color: #6B7C93; font-size: 10px; text-align: center; }
        @page { size: A4 landscape; margin: 10mm; }
        @media print {
            body { background: #fff; }
            .aksi { display: none; }
            .halaman { max-width: none; margin: 0; padding: 4mm 0 0; border-radius: 0; box-shadow: none; }
            thead { display: table-header-group; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="aksi">
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        <button type="button" onclick="window.close()">Tutup</button>
        <span>Di jendela cetak, pilih tujuan "Simpan sebagai PDF" untuk mendapatkan file PDF.</span>
    </div>

    <div class="halaman">
    <div class="kop">
        <strong>{{ $sekolah->nama_sekolah ?? 'Sekolah' }}</strong>
        {{ $sekolah->alamat ?? '' }}
    </div>
    <div class="kop-garis"></div>

    <h2>{{ $judul }}</h2>
    @if ($filter)
        <p class="filter">Filter: {{ $filter }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width:32px;">No</th>
                @foreach ($kolom as $k)
                    <th>{{ $k }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($baris as $i => $b)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    @foreach ($b as $sel)
                        <td>{{ $sel }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($kolom) + 1 }}">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="foot">
        Dicetak oleh {{ $pencetak }} pada {{ $dicetak }}.
        @if ($catatan) {{ $catatan }} @endif
    </p>
    </div>

    <script>
        window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });
    </script>
</body>
</html>