@extends('layouts.app')

@php $edit = (bool) $jenis; @endphp

@section('title', $edit ? 'Ubah Jenis Surat' : 'Tambah Jenis Surat')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Jenis Surat' : 'Tambah Jenis Surat')
@section('subheading', 'Kode jenis surat unik dan tidak bisa diubah setelah dibuat.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $jenis->nama_jenis_surat : 'Jenis Surat Baru' }}</h2>
        <a href="{{ route('admin.jenis-surat.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.jenis-surat.update', $jenis->id) : route('admin.jenis-surat.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="kode_surat">Kode surat</label>
            <input type="text" id="kode_surat" name="kode_surat" maxlength="30"
                   value="{{ old('kode_surat', $jenis->kode_surat ?? '') }}"
                   class="form-control" style="text-transform:uppercase;" placeholder="Contoh: PANGGIL_ORTU"
                   @if ($edit) readonly @else required @endif>
            <div class="form-hint">Huruf, angka, dan garis bawah saja. @if ($edit) Kode tidak bisa diubah. @endif</div>
            @error('kode_surat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_jenis_surat">Nama jenis surat</label>
            <input type="text" id="nama_jenis_surat" name="nama_jenis_surat" maxlength="150" value="{{ old('nama_jenis_surat', $jenis->nama_jenis_surat ?? '') }}" class="form-control" required>
            @error('nama_jenis_surat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $jenis->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $jenis->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $jenis->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @if ($edit && $jumlahTemplate > 0)
                <div class="form-hint">
                    Jenis ini punya {{ $jumlahTemplate }} template. Kalau dinonaktifkan, semua template di bawahnya tidak muncul lagi di form surat Kesiswaan.
                </div>
            @endif
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Jenis Surat' }}</button>
            <a href="{{ route('admin.jenis-surat.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection