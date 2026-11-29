@extends('layouts.app')

@php $edit = (bool) $penandatangan; @endphp

@section('title', $edit ? 'Ubah Penandatangan' : 'Tambah Penandatangan')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Penandatangan Surat' : 'Tambah Penandatangan Surat')
@section('subheading', 'Pejabat yang tanda tangannya tercetak di surat.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $penandatangan->nama_penandatangan : 'Penandatangan Baru' }}</h2>
        <a href="{{ route('admin.penandatangan-surat.index') }}" class="link-ikon"><x-ikon name="back" :size="16" /> Kembali</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="form-error" style="margin-bottom:12px;">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    {{-- PENJELASAN KONSEP --}}
    <div class="ttd-konsep">
        <strong>Cara kerjanya</strong>
        <ol>
            <li><b>Kepala Sekolah</b> ditetapkan dari <a href="{{ route('admin.guru.index') }}">Data Guru</a>. Hanya ada satu pada satu waktu.</li>
            <li>Satu data penandatangan adalah <b>satu masa jabatan</b>. Nama dan NIP otomatis mengikuti data guru.</li>
            <li>Surat menyimpan salinan nama dan NIP saat diterbitkan, jadi <b>surat lama tidak berubah</b> ketika pejabat berganti.</li>
        </ol>
    </div>

    {{-- ORANG YANG TERCETAK --}}
    <div class="ttd-orang">
        @if ($orang)
            <span class="ttd-avatar">{{ \Illuminate\Support\Str::of($orang->nama_guru)->substr(0, 1)->upper() }}</span>
            <div class="ttd-orang-teks">
                <small>{{ $edit ? 'Pejabat pada data ini' : 'Kepala Sekolah saat ini' }}</small>
                <strong>{{ $orang->nama_lengkap }}</strong>
                <span>{{ $jabatan }}{{ $orang->nip ? ' · NIP ' . $orang->nip : '' }}</span>
            </div>
            @if ($orang->tertaut ?? true)
                <span class="ttd-lencana ttd-ok"><x-ikon name="check" :size="14" /> Tertaut ke Data Guru</span>
            @else
                <span class="ttd-lencana ttd-peringatan"><x-ikon name="info" :size="14" /> Belum tertaut ke Data Guru</span>
            @endif
        @else
            <span class="ttd-avatar ttd-kosong"><x-ikon name="user" :size="22" /></span>
            <div class="ttd-orang-teks">
                <small>Kepala Sekolah saat ini</small>
                <strong>Belum ditetapkan</strong>
                <span>Pilih guru yang menjadi Kepala Sekolah di bawah ini.</span>
            </div>
        @endif
    </div>

    @if ($edit && $orang && ! ($orang->tertaut ?? true))
        <div class="form-hint" style="margin:-4px 0 14px;">
            Data ini tersimpan tanpa tautan ke Data Guru, jadi nama dan NIP memakai data yang tersimpan.
            Tautan akan dibuat otomatis kalau NIP-nya cocok dengan data guru saat disimpan.
        </div>
    @endif

    @if ($edit && $kepalaBeda)
        <div class="form-hint" style="margin:-4px 0 14px;">
            Kepala Sekolah di Data Guru sekarang <b>{{ $kepala->nama_lengkap }}</b>. Data ini adalah masa jabatan
            pejabat sebelumnya, jadi nama pada tanda tangan tidak ikut berubah.
        </div>
    @endif

    <details class="ttd-ganti" @if (! $kepala) open @endif>
        <summary class="link-ikon"><x-ikon name="refresh" :size="16" /> {{ $kepala ? 'Ganti Kepala Sekolah di Data Guru' : 'Tetapkan Kepala Sekolah' }}</summary>

        <form method="POST" class="form-card" autocomplete="off" action="{{ route('admin.penandatangan-surat.tetapkan') }}">
            @csrf
            <div class="form-hint" style="margin-bottom:14px;">
                Memilih guru lain akan menggantikan Kepala Sekolah yang sekarang. Setelah itu, tambahkan data penandatangan baru
                supaya masa jabatannya tercatat.
            </div>

            <div class="form-group">
                <label for="guru_id">Pilih guru</label>
                <select id="guru_id" name="guru_id" class="form-control" required>
                    <option value="">-- Pilih guru --</option>
                    @foreach ($guruList as $g)
                        <option value="{{ $g->id }}" @selected($kepala && (int) $kepala->id === (int) $g->id)>{{ $g->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-solid btn-ikon"><x-ikon name="check" :size="16" /> Tetapkan sebagai Kepala Sekolah</button>
            </div>
        </form>
    </details>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.penandatangan-surat.update', $penandatangan->id) : route('admin.penandatangan-surat.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <h3 style="margin-top:0;">Masa jabatan & tanda tangan</h3>

        @if ($edit && $jumlahSurat > 0)
            <div class="form-hint" style="margin-bottom:12px;">
                Penandatangan ini sudah dipakai {{ $jumlahSurat }} surat. Surat yang sudah dibuat tidak ikut berubah.
                Isi tanda tangannya terkunci, tetapi tanggal berakhir dan status masih bisa diubah.
            </div>
        @endif

        @if (! $orang)
            <div class="form-error" style="margin-bottom:12px;">Kepala Sekolah belum ditetapkan. Tetapkan dulu lewat bagian di atas.</div>
        @endif

        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" class="form-control" readonly disabled value="{{ $jabatan }}">
        </div>

        <div class="form-group">
            <label>Nama (otomatis dari data guru)</label>
            <input type="text" class="form-control" readonly disabled value="{{ $orang->nama_lengkap ?? '-' }}">
        </div>

        <div class="form-group">
            <label>NIP (otomatis dari data guru)</label>
            <input type="text" class="form-control" readonly disabled value="{{ $orang->nip ?? '-' }}">
        </div>

        <div class="form-group">
            <label for="pangkat_golongan">Pangkat/golongan (opsional)</label>
            <input type="text" id="pangkat_golongan" name="pangkat_golongan" maxlength="50" value="{{ old('pangkat_golongan', $penandatangan->pangkat_golongan ?? '') }}" class="form-control" placeholder="Contoh: Pembina Tk. I, IV/b">
            <div class="form-hint">
                Pangkat kepegawaian PNS. Isi hanya kalau Kepala Sekolah berstatus PNS, kosongkan kalau bukan.
                Letaknya di tanda tangan bisa dilihat di pratinjau di bawah.
            </div>
        </div>

        <div class="form-group">
            <label>Pratinjau tanda tangan</label>
            <div id="pratinjau" style="border:1px solid #ccc;border-radius:6px;padding:12px;background:#fff;color:#222;white-space:pre-line;max-width:320px;text-align:center;">-</div>
        </div>

        <div class="form-group">
            <label for="tanggal_mulai_berlaku">Mulai berlaku</label>
            <input type="date" id="tanggal_mulai_berlaku" name="tanggal_mulai_berlaku" value="{{ old('tanggal_mulai_berlaku', $penandatangan->tanggal_mulai_berlaku ?? today()->toDateString()) }}" class="form-control" required>
            <div class="form-hint">Kalau sudah ada penandatangan aktif sebelumnya, masa berlakunya otomatis diakhiri sehari sebelum tanggal ini.</div>
        </div>

        <div class="form-group">
            <label for="tanggal_selesai_berlaku">Berlaku sampai (opsional)</label>
            <input type="date" id="tanggal_selesai_berlaku" name="tanggal_selesai_berlaku" value="{{ old('tanggal_selesai_berlaku', $penandatangan->tanggal_selesai_berlaku ?? '') }}" class="form-control">
            <div class="form-hint">Kosongkan kalau masih menjabat.</div>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $penandatangan->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $penandatangan->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid" @disabled(! $orang)>{{ $edit ? 'Simpan Perubahan' : 'Tambah Penandatangan' }}</button>
            <a href="{{ route('admin.penandatangan-surat.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
    (function () {
        var orang = @json($orang ? ['nama' => $orang->nama_lengkap, 'nip' => $orang->nip] : null);
        var jabatan = @json($jabatan);
        var pangkat = document.getElementById('pangkat_golongan');
        var box = document.getElementById('pratinjau');

        function render() {
            if (!orang) { box.textContent = '-'; return; }
            var baris = [jabatan, '', '', orang.nama];
            if (pangkat.value.trim() !== '') { baris.push(pangkat.value.trim()); }
            if (orang.nip) { baris.push('NIP. ' + orang.nip); }
            box.textContent = baris.join('\n');
        }

        pangkat.addEventListener('input', render);
        render();
    })();
</script>
@endsection