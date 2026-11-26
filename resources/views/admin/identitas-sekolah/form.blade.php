@extends('layouts.app')

@section('title', 'Identitas Sekolah')
@section('role', 'Admin')
@section('heading', 'Identitas Sekolah')
@section('subheading', 'Data sekolah yang dipakai di surat dan dokumen sistem.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Data Sekolah</h2>
    </div>

    <form method="POST" class="form-card" autocomplete="off" enctype="multipart/form-data"
          action="{{ route('admin.identitas-sekolah.update') }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_sekolah">Nama sekolah</label>
            <input type="text" id="nama_sekolah" name="nama_sekolah" maxlength="150" value="{{ old('nama_sekolah', $sekolah->nama_sekolah ?? '') }}" class="form-control" required>
            @error('nama_sekolah') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="npsn">NPSN</label>
            <input type="text" id="npsn" name="npsn" maxlength="20" inputmode="numeric" value="{{ old('npsn', $sekolah->npsn ?? '') }}" class="form-control" required>
            @error('npsn') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control" required>{{ old('alamat', $sekolah->alamat ?? '') }}</textarea>
            @error('alamat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor telepon</label>
            <input type="text" id="nomor_telepon" name="nomor_telepon" maxlength="20" value="{{ old('nomor_telepon', $sekolah->nomor_telepon ?? '') }}" class="form-control" required>
            @error('nomor_telepon') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="{{ old('email', $sekolah->email ?? '') }}" class="form-control" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="website">Website (opsional)</label>
            <input type="text" id="website" name="website" maxlength="150" value="{{ old('website', $sekolah->website ?? '') }}" class="form-control" placeholder="https://...">
            @error('website') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="logo">Logo</label>
            @if ($logoUrl)
                <div style="margin-bottom:8px;">
                    <img src="{{ $logoUrl }}" alt="Logo sekolah" style="max-height:90px;max-width:200px;">
                </div>
            @endif
            <input type="file" id="logo" name="logo" accept=".png,.jpg,.jpeg,.webp" class="form-control" @required(! $logoUrl)>
            <div class="form-hint">
                PNG, JPG, atau WEBP, maksimal 2 MB.
                @if ($logoUrl) Pilih file baru hanya kalau ingin mengganti logo di atas. @endif
            </div>
            @error('logo') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">Simpan</button>
        </div>
    </form>
</section>
@endsection