@extends('layouts.app')

@php $edit = (bool) $angkatan; @endphp

@section('title', $edit ? 'Ubah Angkatan' : 'Tambah Angkatan')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Angkatan' : 'Tambah Angkatan')
@section('subheading', 'Nomor angkatan dan tahun masuk terisi saran sistem, bisa diubah.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? 'Angkatan ' . $angkatan->nomor_angkatan : 'Angkatan Baru' }}</h2>
        <a href="{{ route('admin.angkatan.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.angkatan.update', $angkatan->id) : route('admin.angkatan.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="nomor_angkatan">Angkatan ke</label>
            <input type="number" id="nomor_angkatan" name="nomor_angkatan" min="1" value="{{ old('nomor_angkatan', $saranNomor) }}" class="form-control" required>
            @unless ($edit) <div class="form-hint">Saran sistem: nomor terakhir + 1.</div> @endunless
            @error('nomor_angkatan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tahun_masuk">Tahun masuk</label>
            <input type="number" id="tahun_masuk" name="tahun_masuk" min="1990" max="2100" value="{{ old('tahun_masuk', $saranTahun) }}" class="form-control" required>
            @unless ($edit) <div class="form-hint">Saran sistem: tahun terakhir + 1.</div> @endunless
            @error('tahun_masuk') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $angkatan->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $angkatan->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Angkatan' }}</button>
            <a href="{{ route('admin.angkatan.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection