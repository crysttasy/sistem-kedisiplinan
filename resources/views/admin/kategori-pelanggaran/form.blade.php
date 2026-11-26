@extends('layouts.app')

@php $edit = (bool) $kategori; @endphp

@section('title', $edit ? 'Ubah Kategori' : 'Tambah Kategori')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Kategori Pelanggaran' : 'Tambah Kategori Pelanggaran')
@section('subheading', 'Nama dan kode kategori harus unik.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $kategori->nama_kategori : 'Kategori Baru' }}</h2>
        <a href="{{ route('admin.kategori-pelanggaran.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.kategori-pelanggaran.update', $kategori->id) : route('admin.kategori-pelanggaran.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="nama_kategori">Nama kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" class="form-control" required>
            @error('nama_kategori') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="kode_kategori">Kode kategori</label>
            <input type="text" id="kode_kategori" name="kode_kategori" maxlength="10" value="{{ old('kode_kategori', $saranKode) }}" class="form-control" style="text-transform:uppercase;" required>
            <div class="form-hint">
                Rekomendasi sistem, bisa diubah. Kode ini jadi awalan kode jenis pelanggaran (contoh: A-01).
                @if ($edit) Kalau diganti, awalan kode semua jenis di kategori ini ikut berubah. @endif
            </div>
            @error('kode_kategori') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $kategori->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $kategori->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
            <a href="{{ route('admin.kategori-pelanggaran.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection