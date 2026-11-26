@extends('layouts.app')

@php
    $edit  = (bool) $row;
    $kolom = $cfg['kolom'];
@endphp

@section('title', ($edit ? 'Ubah ' : 'Tambah ') . $cfg['label'])
@section('role', 'Admin')
@section('heading', ($edit ? 'Ubah ' : 'Tambah ') . $cfg['label'])
@section('subheading', 'Urutan kecil tampil lebih dulu.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $row->$kolom : 'Data Baru' }}</h2>
        <a href="{{ route('admin.osis-ref.index', ['jenis' => $jenis]) }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.osis-ref.update', ['jenis' => $jenis, 'id' => $row->id]) : route('admin.osis-ref.store', ['jenis' => $jenis]) }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="{{ $kolom }}">Nama</label>
            <input type="text" id="{{ $kolom }}" name="{{ $kolom }}" value="{{ old($kolom, $row->$kolom ?? '') }}" class="form-control" required>
            @error($kolom) <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $row->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="urutan">Urutan</label>
            <input type="number" id="urutan" name="urutan" min="1" value="{{ old('urutan', $saran) }}" class="form-control" required>
            <div class="form-hint">
                @if ($edit)
                    Minimal 1 dan tidak boleh sama dengan data lain.
                @else
                    Terisi otomatis dengan nomor berikutnya. Bisa diubah, tapi tidak boleh sama dengan data lain.
                @endif
            </div>
            @error('urutan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $row->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $row->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah' }}</button>
            <a href="{{ route('admin.osis-ref.index', ['jenis' => $jenis]) }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection