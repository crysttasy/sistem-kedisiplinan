
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Laporan Rekapitulasi Kedisiplinan - {{ $periode->nama_periode }}
    </title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    <link rel="stylesheet" href="{{ asset('css/cetak.css') }}?v=1">
</head>

<body>

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <div class="toolbar-info">
            <strong>Pratinjau Laporan Kedisiplinan</strong>
            <span>{{ $periode->nama_periode }}</span>
        </div>

        <button type="button" onclick="window.print()">
            <x-ikon name="print" :size="16" /> Cetak / Simpan PDF
        </button>
    </div>

    <main class="document">

        {{-- KOP SEKOLAH --}}
        <div class="kop">

            <div class="kop-logo">
                @if (isset($identitas) && !empty($identitas->logo))
                    <img
                        src="{{ \App\Support\LogoSekolah::url($identitas->logo) }}"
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
