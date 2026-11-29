
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Kedisiplinan Kelas - {{ $periode->nama_periode }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <link rel="stylesheet" href="{{ asset('css/cetak.css') }}?v=1">
</head>

<body>

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <button onclick="window.print()">
            <x-ikon name="print" :size="16" /> Cetak / Simpan PDF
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
