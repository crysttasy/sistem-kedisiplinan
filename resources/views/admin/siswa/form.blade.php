@extends('layouts.app')

@php $edit = (bool) $siswa; @endphp

@section('title', $edit ? 'Ubah Siswa' : 'Tambah Siswa')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Data Siswa' : 'Tambah Siswa')
@section('subheading', 'Lengkapi data siswa. Akun login dibuat nanti dari menu Akun dan Role.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $siswa->nama_siswa : 'Siswa Baru' }}</h2>
        <a href="{{ route('admin.siswa.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.siswa.update', $siswa->id) : route('admin.siswa.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="nis">NIS</label>
            <input type="text" id="nis" name="nis" value="{{ old('nis', $siswa->nis ?? '') }}" class="form-control" required>
            @error('nis') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nisn">NISN (opsional)</label>
            <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $siswa->nisn ?? '') }}" class="form-control">
            @error('nisn') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_siswa">Nama siswa</label>
            <input type="text" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa', $siswa->nama_siswa ?? '') }}" class="form-control" required>
            @error('nama_siswa') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="jenis_kelamin">Jenis kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach (['Laki-laki', 'Perempuan'] as $jk)
                    <option value="{{ $jk }}" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') === $jk)>{{ $jk }}</option>
                @endforeach
            </select>
            @error('jenis_kelamin') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tempat_lahir">Tempat lahir</label>
            <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}" class="form-control" required>
            @error('tempat_lahir') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_lahir">Tanggal lahir</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ?? '') }}" class="form-control" required>
            @error('tanggal_lahir') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor telepon</label>
            <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $siswa->nomor_telepon ?? '') }}" class="form-control" required>
            @error('nomor_telepon') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control" required>{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
            @error('alamat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $siswa->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $siswa->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            <div class="form-hint">Menonaktifkan siswa tidak menonaktifkan akun loginnya. Akun diatur di Akun dan Role.</div>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Siswa' }}</button>
            <a href="{{ route('admin.siswa.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection