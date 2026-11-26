@extends('layouts.app')

@php $edit = (bool) $kelas; @endphp

@section('title', $edit ? 'Ubah Kelas' : 'Tambah Kelas')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Data Kelas' : 'Tambah Kelas')
@section('subheading', 'Lengkapi data kelas.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $kelas->nama_kelas : 'Kelas Baru' }}</h2>
        <a href="{{ route('admin.kelas.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.kelas.update', $kelas->id) : route('admin.kelas.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="nama_kelas">Nama kelas</label>
            <input type="text" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}" class="form-control" placeholder="Contoh: VII A" required>
            @error('nama_kelas') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tingkat">Tingkat</label>
            <select id="tingkat" name="tingkat" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($tingkatList as $t)
                    <option value="{{ $t }}" @selected(old('tingkat', $kelas->tingkat ?? '') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('tingkat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="angkatan_id">Angkatan</label>
            <select id="angkatan_id" name="angkatan_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($angkatanList as $a)
                    <option value="{{ $a->id }}" @selected((int) old('angkatan_id', $kelas->angkatan_id ?? 0) === (int) $a->id)>Angkatan {{ $a->nomor_angkatan }} (masuk {{ $a->tahun_masuk }})</option>
                @endforeach
            </select>
            @if ($angkatanList->isEmpty())
                <div class="form-hint">Belum ada angkatan. Tambahkan dulu di menu Angkatan.</div>
            @endif
            @error('angkatan_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="3" class="form-control">{{ old('keterangan', $kelas->keterangan ?? '') }}</textarea>
            @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $kelas->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $kelas->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Kelas' }}</button>
            <a href="{{ route('admin.kelas.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection