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
        <a href="{{ route('admin.penandatangan-surat.index') }}">&larr; Kembali</a>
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

    <form method="POST" class="form-card" autocomplete="off" style="margin-bottom:16px;"
          action="{{ route('admin.penandatangan-surat.tetapkan') }}">
        @csrf
        <h3 style="margin-top:0;">1. Siapa Kepala Sekolah?</h3>
        <div class="form-hint" style="margin-bottom:12px;">
            Dipilih dari data guru. Hanya ada satu Kepala Sekolah pada satu waktu. Memilih guru lain akan menggantikan yang sekarang.
        </div>

        <div class="form-group">
            <label>Kepala Sekolah saat ini</label>
            <input type="text" class="form-control" readonly disabled value="{{ $kepala->nama_lengkap ?? 'Belum ditetapkan' }}">
        </div>

        <div class="form-group">
            <label for="guru_id">{{ $kepala ? 'Ganti dengan guru lain' : 'Pilih guru' }}</label>
            <select id="guru_id" name="guru_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($guruList as $g)
                    <option value="{{ $g->id }}">{{ $g->nama_lengkap }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-secondary">Tetapkan sebagai Kepala Sekolah</button>
        </div>
    </form>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.penandatangan-surat.update', $penandatangan->id) : route('admin.penandatangan-surat.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <h3 style="margin-top:0;">2. Data tanda tangan</h3>

        @if ($edit && $jumlahSurat > 0)
            <div class="form-hint" style="margin-bottom:12px;">
                Penandatangan ini sudah dipakai {{ $jumlahSurat }} surat. Surat yang sudah dibuat tidak ikut berubah.
            </div>
        @endif

        @if (! $orang)
            <div class="form-error" style="margin-bottom:12px;">Kepala Sekolah belum ditetapkan. Lakukan langkah 1 di atas dulu.</div>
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