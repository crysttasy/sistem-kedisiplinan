<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; margin: 24px; }
        .aksi { margin-bottom: 16px; padding: 10px; background: #f3f3f3; border-radius: 6px; }
        .aksi button { padding: 6px 14px; margin-right: 6px; cursor: pointer; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 12px; line-height: 1.4; }
        h2 { text-align: center; margin: 8px 0 4px; font-size: 16px; }
        .filter { text-align: center; margin: 0 0 12px; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #e9e9e9; }
        td { white-space: pre-wrap; word-break: break-word; }
        .foot { margin-top: 12px; color: #444; font-size: 11px; }
        @page { size: A4 landscape; margin: 12mm; }
        @media print {
            .aksi { display: none; }
            body { margin: 0; }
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

    <div class="kop">
        <strong>{{ $sekolah->nama_sekolah ?? 'Sekolah' }}</strong><br>
        {{ $sekolah->alamat ?? '' }}
    </div>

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

    <script>
        window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });
    </script>
</body>
</html>