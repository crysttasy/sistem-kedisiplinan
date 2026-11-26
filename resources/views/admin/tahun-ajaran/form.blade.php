@extends('layouts.app')

@php $edit = (bool) $tahun; @endphp

@section('title', $edit ? 'Ubah Tahun Ajaran' : 'Tambah Tahun Ajaran')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Tahun Ajaran' : 'Tambah Tahun Ajaran')
@section('subheading', 'Hanya satu tahun ajaran yang bisa aktif. Mengaktifkan yang baru menonaktifkan yang lama.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $tahun->nama_tahun_ajaran : 'Tahun Ajaran Baru' }}</h2>
        <a href="{{ route('admin.tahun-ajaran.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.tahun-ajaran.update', $tahun->id) : route('admin.tahun-ajaran.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="nama_tahun_ajaran">Nama tahun ajaran</label>
            <input type="text" id="nama_tahun_ajaran" name="nama_tahun_ajaran" value="{{ old('nama_tahun_ajaran', $tahun->nama_tahun_ajaran ?? '') }}" class="form-control" placeholder="Contoh: 2026/2027" maxlength="20" required>
            @error('nama_tahun_ajaran') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_mulai">Tanggal mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $tahun->tanggal_mulai ?? '') }}" class="form-control" required>
            @error('tanggal_mulai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_selesai">Tanggal selesai</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $tahun->tanggal_selesai ?? '') }}" class="form-control" required>
            <div class="form-hint">Terisi otomatis 12 bulan setelah tanggal mulai (dikurangi sehari), tapi bisa diubah.</div>
            @error('tanggal_selesai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="3" class="form-control">{{ old('keterangan', $tahun->keterangan ?? '') }}</textarea>
            @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $tahun->is_aktif ?? false))>
                Jadikan tahun ajaran aktif
            </label>
            @error('is_aktif') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Tahun Ajaran' }}</button>
            <a href="{{ route('admin.tahun-ajaran.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
    // Tanggal selesai otomatis = tanggal mulai + 12 bulan - 1 hari (9 Juli 2026 -> 8 Juli 2027)
    (function () {
        var mulai = document.getElementById('tanggal_mulai');
        var selesai = document.getElementById('tanggal_selesai');
        var disentuh = selesai.value !== '';

        selesai.addEventListener('input', function () { disentuh = true; });

        mulai.addEventListener('change', function () {
            if (!mulai.value || disentuh) return;
            var p = mulai.value.split('-').map(Number);
            var d = new Date(Date.UTC(p[0] + 1, p[1] - 1, p[2] - 1));
            selesai.value = d.toISOString().slice(0, 10);
        });
    })();
</script>
@endsection