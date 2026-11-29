@php
    $tgl = \Carbon\Carbon::parse($surat->tanggal_surat);
    $logoUrl = \App\Support\LogoSekolah::url($identitas->logo ?? null);

    // Kota untuk baris "Kota, tanggal": dari akhir alamat, atau kata terakhir nama sekolah.
    $kota = '';
    if (! empty($identitas->alamat)) {
        $seg = trim(\Illuminate\Support\Str::afterLast($identitas->alamat, ','));
        $seg = trim(preg_replace('/\b(kota|kab\.?|kabupaten)\b\.?/i', '', preg_replace('/\d+/', '', $seg)));
        if ($seg !== '' && mb_strlen($seg) <= 30 && $seg !== trim($identitas->alamat)) {
            $kota = $seg;
        }
    }
    if ($kota === '' && ! empty($identitas->nama_sekolah)) {
        $kata  = preg_split('/\s+/', trim($identitas->nama_sekolah));
        $akhir = end($kata);
        if (! is_numeric($akhir) && mb_strlen($akhir) > 3 && ! in_array(mb_strtolower($akhir), ['negeri', 'swasta'], true)) {
            $kota = $akhir;
        }
    }

    // Pangkat penandatangan (tidak disimpan di tabel surat, jadi dibaca dari data penandatangan).
    $pangkat = $surat->pangkat_penandatangan
        ?? (! empty($surat->penandatangan_surat_id)
            ? \Illuminate\Support\Facades\DB::table('penandatangan_surat')->where('id', $surat->penandatangan_surat_id)->value('pangkat_golongan')
            : null);

    // Penandatangan kedua: petugas Kesiswaan yang membuat surat.
    $pembuat = null;
    if (isset($surat->nama_pembuat)) {
        $pembuat = (object) ['nama' => $surat->nama_pembuat, 'nip' => $surat->nip_pembuat ?? null];
    } elseif (! empty($surat->dibuat_oleh)) {
        $g = \Illuminate\Support\Facades\DB::table('guru')->where('user_id', $surat->dibuat_oleh)->whereNull('deleted_at')
            ->first(['nama_guru', 'gelar_depan', 'gelar_belakang', 'nip']);
        if ($g) {
            $pembuat = (object) [
                'nama' => trim(trim(($g->gelar_depan ?? '') . ' ' . $g->nama_guru) . ($g->gelar_belakang ? ', ' . $g->gelar_belakang : '')),
                'nip'  => $g->nip,
            ];
        } elseif ($nama = \Illuminate\Support\Facades\DB::table('users')->where('id', $surat->dibuat_oleh)->value('name')) {
            $pembuat = (object) ['nama' => $nama, 'nip' => null];
        }
    }

    // Tanda tangan kanan: wali kelas siswa (salinan saat surat dibuat, atau dicari dari penugasan),
    // cadangan: petugas Kesiswaan yang membuat surat.
    $kanan = null;
    if (! empty($surat->nama_wali_kelas)) {
        $kanan = (object) ['jabatan' => $surat->jabatan_wali_kelas ?: 'Wali Kelas', 'nama' => $surat->nama_wali_kelas, 'nip' => $surat->nip_wali_kelas ?? null];
    } elseif (! empty($surat->siswa_id) && ($w = \App\Support\WaliKelasSurat::untukSiswa((int) $surat->siswa_id))) {
        $kanan = (object) $w;
    } elseif ($pembuat) {
        $kanan = (object) ['jabatan' => 'Kesiswaan', 'nama' => $pembuat->nama, 'nip' => $pembuat->nip];
    }
@endphp

<div class="kertas srt">

    {{-- KOP SURAT --}}
    <div class="srt-kop">
        <div class="srt-logo">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo Sekolah">
            @endif
        </div>

        <div class="srt-identitas">
            <h2>{{ $identitas->nama_sekolah ?? 'Nama Sekolah' }}</h2>

            @if (! empty($identitas->npsn))
                <p class="srt-kecil">NPSN: {{ $identitas->npsn }}</p>
            @endif

            @if (! empty($identitas->alamat))
                <p>{{ $identitas->alamat }}</p>
            @endif

            @php
                $kontak = array_filter([
                    ! empty($identitas->nomor_telepon) ? 'Telp. ' . $identitas->nomor_telepon : null,
                    ! empty($identitas->email) ? 'Email: ' . $identitas->email : null,
                    ! empty($identitas->website) ? preg_replace('#^https?://#i', '', $identitas->website) : null,
                ]);
            @endphp
            @if ($kontak)
                <p class="srt-kecil">{{ implode('  |  ', $kontak) }}</p>
            @endif
        </div>
    </div>

    <div class="srt-garis"></div>

    {{-- INFORMASI SURAT --}}
    <table class="srt-meta">
        <tr><td>Nomor</td><td>:</td><td data-bagian="nomor">{{ $surat->nomor_surat }}</td></tr>
        <tr><td>Lampiran</td><td>:</td><td>-</td></tr>
        <tr><td>Perihal</td><td>:</td><td class="srt-tebal" data-bagian="perihal">{{ $surat->perihal }}</td></tr>
    </table>

    {{-- ISI SURAT --}}
    <div class="srt-isi" data-bagian="isi">{{ $surat->isi_surat }}</div>

    {{-- TEMPAT, TANGGAL, DAN TANDA TANGAN --}}
    <div class="srt-ttd-wadah">
        <div class="srt-tempat" data-bagian="tempat-tanggal">{{ $kota !== '' ? $kota . ', ' : '' }}{{ $tgl->translatedFormat('d F Y') }}</div>

        <div class="srt-ttd-baris">
            <div class="srt-ttd">
                <div>Mengetahui,</div>
                <div class="srt-ttd-jabatan" data-bagian="jabatan">{{ $surat->jabatan_penandatangan }},</div>
                <div class="srt-ttd-ruang"></div>
                <div class="srt-ttd-nama" data-bagian="nama">{{ $surat->nama_penandatangan }}</div>
                <div class="srt-ttd-kecil" data-bagian="pangkat" @if (! $pangkat) hidden @endif>{{ $pangkat }}</div>
                <div class="srt-ttd-kecil" data-bagian="nip" @if (! $surat->nip_penandatangan) hidden @endif>NIP. {{ $surat->nip_penandatangan }}</div>
            </div>

            @if ($kanan)
                <div class="srt-ttd">
                    <div>&nbsp;</div>
                    <div class="srt-ttd-jabatan" data-bagian="jabatan-kanan">{{ $kanan->jabatan }},</div>
                    <div class="srt-ttd-ruang"></div>
                    <div class="srt-ttd-nama" data-bagian="pembuat">{{ $kanan->nama }}</div>
                    @if (! empty($kanan->nip))
                        <div class="srt-ttd-kecil">NIP. {{ $kanan->nip }}</div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .kertas.srt {
        width: 100%;
        max-width: 800px;
        min-height: 950px;
        margin: 0 auto;
        padding: 48px 62px 56px;
        box-sizing: border-box;
        background: #fff;
        color: #1b2433;
        font-family: "Times New Roman", Times, serif;
        font-size: 12pt;
        line-height: 1.6;
        border: 1px solid #e5eaf1;
        box-shadow: 0 8px 35px rgba(20, 35, 60, .09);
    }

    /* kop */
    .srt-kop { display: flex; align-items: center; gap: 18px; }
    .srt-logo { flex: 0 0 92px; display: flex; align-items: center; justify-content: center; }
    .srt-logo img { display: block; width: 88px; height: 88px; object-fit: contain; }
    .srt-identitas { flex: 1; min-width: 0; text-align: center; padding-right: 92px; }
    .srt-logo:empty + .srt-identitas { padding-right: 0; }
    .srt-identitas h2 {
        margin: 0 0 3px; padding: 0; border: 0;
        font-family: Arial, Helvetica, sans-serif; font-size: 19pt; font-weight: 800;
        line-height: 1.2; letter-spacing: .3px; text-transform: uppercase; color: #14305c;
    }
    .srt-identitas p { margin: 1px 0; font-family: Arial, Helvetica, sans-serif; font-size: 9.5pt; line-height: 1.4; color: #25303f; }
    .srt-identitas p.srt-kecil { font-size: 8.5pt; color: #4a5568; }

    /* garis ganda */
    .srt-garis { height: 0; margin: 12px 0 26px; border-top: 3px solid #14305c; border-bottom: 1px solid #14305c; padding-top: 2px; }

    /* meta */
    .srt-meta { width: 100%; margin-bottom: 22px; border-collapse: collapse; font-size: 11.5pt; }
    .srt-meta td { padding: 1px 4px; vertical-align: top; border: 0; }
    .srt-meta td:first-child { width: 86px; }
    .srt-meta td:nth-child(2) { width: 14px; }
    .srt-tebal { font-weight: 700; }

    /* isi */
    .srt-isi { min-height: 300px; font-size: 12pt; line-height: 1.7; text-align: justify; white-space: pre-wrap; overflow-wrap: break-word; }

    /* tanda tangan */
    .srt-ttd-wadah { margin-top: 26px; page-break-inside: avoid; break-inside: avoid; }
    .srt-tempat { text-align: right; margin-bottom: 14px; }
    .srt-ttd-baris { display: flex; justify-content: space-between; gap: 24px; }
    .srt-ttd { flex: 0 1 46%; font-size: 11.5pt; line-height: 1.5; text-align: left; }
    .srt-ttd:only-child { margin-left: auto; }
    .srt-ttd-ruang { height: 78px; }
    .srt-ttd-nama { font-weight: 700; text-decoration: underline; }
    .srt-ttd-kecil { font-size: 10.5pt; }

    @media screen and (max-width: 700px) {
        .kertas.srt { min-height: auto; padding: 28px 18px; font-size: 11pt; }
        .srt-logo { flex-basis: 60px; } .srt-logo img { width: 56px; height: 56px; }
        .srt-identitas { padding-right: 0; } .srt-identitas h2 { font-size: 12.5pt; }
        .srt-ttd-baris { flex-direction: column; }
    }

    @media print {
        @page { size: A4 portrait; margin: 1.8cm 2cm; }
        .kertas.srt { max-width: none; min-height: 0; margin: 0; padding: 0; border: 0; box-shadow: none; color: #000; }
        .srt-isi { min-height: 0; }
        .srt-identitas h2, .srt-identitas p { color: #000; }
        .srt-garis { border-color: #000; }
    }
    @media print { .kertas.srt { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
</style>
