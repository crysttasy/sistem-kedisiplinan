@extends('layouts.app')

@php $edit = (bool) $konsekuensi; @endphp

@section('title', $edit ? 'Ubah Konsekuensi' : 'Tambah Konsekuensi')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Konsekuensi' : 'Tambah Konsekuensi')
@section('subheading', 'Kode dibuat otomatis oleh sistem.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $konsekuensi->nama_konsekuensi : 'Konsekuensi Baru' }}</h2>
        <a href="{{ route('admin.konsekuensi.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.konsekuensi.update', $konsekuensi->id) : route('admin.konsekuensi.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="kode_tampil">Kode</label>
            <input type="text" id="kode_tampil" value="{{ $kodeBaru }}" class="form-control" readonly disabled>
            <div class="form-hint">Terisi otomatis dan tidak bisa diubah.</div>
        </div>

        <div class="form-group">
            <label for="nama_konsekuensi">Nama konsekuensi</label>
            <input type="text" id="nama_konsekuensi" name="nama_konsekuensi" maxlength="150" value="{{ old('nama_konsekuensi', $konsekuensi->nama_konsekuensi ?? '') }}" class="form-control" required>
            @error('nama_konsekuensi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tingkat">Tingkat (opsional)</label>
            <select id="tingkat" name="tingkat" class="form-control">
                <option value="">-- Tanpa tingkat --</option>
                @foreach ($tingkatList as $t)
                    <option value="{{ $t }}" @selected(old('tingkat', $konsekuensi->tingkat ?? '') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('tingkat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $konsekuensi->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $konsekuensi->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $konsekuensi->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Konsekuensi' }}</button>
            <a href="{{ route('admin.konsekuensi.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection