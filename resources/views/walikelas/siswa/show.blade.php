@extends('layouts.app')

@section('title', $profil->nama_siswa)
@section('role', 'Wali Kelas')
@section('heading', 'Profil Siswa')
@section('subheading', 'Biodata, poin, riwayat pelanggaran, dan surat siswa kelas Anda.')

@section('content')
@include('walikelas._gaya')

<section class="section">
    <div class="wk-judul">
        <div></div>
        <a href="{{ route('walikelas.siswa.index') }}" class="link-ikon"><x-ikon name="back" :size="16" /> Kembali ke Data Siswa</a>
    </div>

    {{-- KARTU PROFIL --}}
    <div class="wk-kartu wk-profil">
        <div class="wk-avatar besar a{{ $profil->id % 4 }}">{{ mb_strtoupper(mb_substr($profil->nama_siswa, 0, 1)) }}</div>

        <div class="wk-profil-teks">
            <h2>{{ $profil->nama_siswa }}</h2>
            <div class="wk-chips">
                <span class="wk-chip"><x-ikon name="class" :size="15" /> {{ $profil->nama_kelas }}</span>
                <span class="wk-chip"><x-ikon name="user" :size="15" /> NIS {{ $profil->nis }}</span>
                <span class="wk-badge {{ $statusKelas }}">{{ $statusTeks }}</span>
            </div>
        </div>

        <div class="wk-poin-besar">
            <strong>{{ $poinBerjalan }}</strong>
            <span>Poin {{ $periode ? $periode->nama_periode : 'periode berjalan' }}</span>
        </div>
    </div>

    {{-- BIODATA --}}
    <div class="wk-bagian">
        <div class="wk-judul"><h2>Biodata</h2></div>
        <div class="wk-kartu wk-kartu-isi">
            <dl class="wk-info-grid">
                <div><dt>Nama lengkap</dt><dd>{{ $profil->nama_siswa }}</dd></div>
                <div><dt>NIS</dt><dd>{{ $profil->nis }}</dd></div>
                <div><dt>NISN</dt><dd>{{ $profil->nisn ?: '-' }}</dd></div>
                <div><dt>Jenis kelamin</dt><dd>{{ $profil->jenis_kelamin ?: '-' }}</dd></div>
                <div><dt>Tempat, tanggal lahir</dt>
                    <dd>{{ $profil->tempat_lahir ?: '-' }}{{ $profil->tanggal_lahir ? ', ' . \Carbon\Carbon::parse($profil->tanggal_lahir)->translatedFormat('d F Y') : '' }}</dd></div>
                <div><dt>Nomor telepon</dt><dd>{{ $profil->nomor_telepon ?: '-' }}</dd></div>
                <div class="lebar"><dt>Alamat</dt><dd>{{ $profil->alamat ?: '-' }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- POIN PER PERIODE --}}
    <div class="wk-bagian">
        <div class="wk-judul">
            <div><h2>Poin per Periode</h2><p>Akumulasi poin pelanggaran di tiap periode.</p></div>
        </div>
        @if ($perPeriode->isEmpty())
            <div class="wk-kartu wk-kosong">
                <div class="ikon-bulat"><x-ikon name="check" :size="30" /></div>
                <h3>Belum Ada Poin</h3>
                <p>Siswa ini belum memiliki catatan pelanggaran.</p>
            </div>
        @else
            <div class="wk-periode-grid">
                @foreach ($perPeriode as $pp)
                    <div class="wk-periode {{ $periode && $periode->id == $pp->id ? 'sekarang' : '' }}">
                        <small>{{ $pp->nama_periode }}{{ $periode && $periode->id == $pp->id ? ' · berjalan' : '' }}</small>
                        <strong>{{ (int) $pp->total_poin }} poin</strong>
                        <span>{{ $pp->jumlah }} pelanggaran</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- RIWAYAT PELANGGARAN --}}
    <div class="wk-bagian">
        <div class="wk-judul">
            <div><h2>Riwayat Pelanggaran</h2><p>{{ $riwayat->count() }} catatan. Klik Pratinjau untuk melihat rinciannya.</p></div>
        </div>
        <div class="wk-kartu" style="overflow:hidden">
            @if ($riwayat->isEmpty())
                <div class="wk-kosong">
                    <div class="ikon-bulat"><x-ikon name="history" :size="30" /></div>
                    <h3>Belum Ada Pelanggaran</h3>
                    <p>Catatan pelanggaran siswa ini akan tampil di sini.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table class="wk-tabel">
                        <thead>
                            <tr><th>Waktu</th><th>Pelanggaran</th><th>Periode</th><th>Poin</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayat as $r)
                                <tr>
                                    <td data-label="Waktu">{{ \Carbon\Carbon::parse($r->waktu_kejadian)->translatedFormat('d M Y') }}
                                        <small>{{ \Carbon\Carbon::parse($r->waktu_kejadian)->format('H:i') }}</small></td>
                                    <td data-label="Pelanggaran"><span class="wk-kode">{{ $r->kode_pelanggaran }}</span>{{ $r->nama_pelanggaran }}
                                        @if ($r->nama_kategori) <small>{{ $r->nama_kategori }}</small> @endif</td>
                                    <td data-label="Periode">{{ $r->nama_periode }}</td>
                                    <td data-label="Poin"><span class="wk-poin">+{{ $r->poin_diberikan }}</span></td>
                                    <td class="wk-aksi">
                                        <button type="button" class="wk-btn-lihat" data-wk-pratinjau
                                                data-detail="{{ json_encode([
                                                    'siswa'    => $r->nama_siswa,
                                                    'kelas'    => $r->nama_kelas,
                                                    'kode'     => $r->kode_pelanggaran,
                                                    'nama'     => $r->nama_pelanggaran,
                                                    'kategori' => $r->nama_kategori ?: '-',
                                                    'tingkat'  => $r->tingkat_pelanggaran ?: '-',
                                                    'poin'     => $r->poin_diberikan,
                                                    'waktu'    => \Carbon\Carbon::parse($r->waktu_kejadian)->translatedFormat('d F Y, H:i'),
                                                    'lokasi'   => $r->lokasi ?: '-',
                                                    'pelapor'  => ($r->nama_pelapor ?: '-') . ($r->peran_pelapor ? ' (' . $r->peran_pelapor . ')' : ''),
                                                    'periode'  => $r->nama_periode,
                                                    'catatan'  => $r->keterangan ?: '-',
                                                ], JSON_UNESCAPED_UNICODE) }}">
                                            <x-ikon name="eye" :size="15" /> Pratinjau
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- SURAT --}}
    <div class="wk-bagian">
        <div class="wk-judul">
            <div><h2>Surat Resmi</h2><p>Surat yang sudah diterbitkan Kesiswaan untuk siswa ini.</p></div>
        </div>
        <div class="wk-kartu">
            @if ($surat->isEmpty())
                <div class="wk-kosong">
                    <div class="ikon-bulat"><x-ikon name="mail" :size="30" /></div>
                    <h3>Belum Ada Surat</h3>
                    <p>Belum ada surat yang diterbitkan untuk siswa ini.</p>
                </div>
            @else
                <ul class="wk-daftar">
                    @foreach ($surat as $su)
                        <li>
                            <a href="{{ route('walikelas.surat.show', $su->id) }}" class="wk-baris">
                                <div class="wk-avatar a1"><x-ikon name="mail" :size="20" /></div>
                                <div class="wk-baris-isi">
                                    <strong>{{ $su->perihal }}</strong>
                                    <small>{{ $su->nomor_surat }}</small>
                                </div>
                                <small>{{ \Carbon\Carbon::parse($su->tanggal_surat)->translatedFormat('d M Y') }}</small>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</section>

@include('walikelas._pratinjau')
@endsection