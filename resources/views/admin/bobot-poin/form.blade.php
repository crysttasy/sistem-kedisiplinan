@extends('layouts.app')

@section('title', 'Tambah Bobot Poin')
@section('role', 'Admin')
@section('heading', 'Tambah Bobot Poin')
@section('subheading', 'Bobot lama yang masih terbuka otomatis berakhir sehari sebelum tanggal mulai bobot baru.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Bobot Baru</h2>
        <a href="{{ route('admin.bobot-poin.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off" action="{{ route('admin.bobot-poin.store') }}">
        @csrf

        <div class="form-group">
            <label for="jenis_pelanggaran_id">Jenis pelanggaran</label>
            <select id="jenis_pelanggaran_id" name="jenis_pelanggaran_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($jenisList as $j)
                    <option value="{{ $j->id }}" @selected((int) old('jenis_pelanggaran_id', $jenisAwal) === (int) $j->id)>{{ $j->kode_pelanggaran }} - {{ $j->nama_pelanggaran }}</option>
                @endforeach
            </select>
            @error('jenis_pelanggaran_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nilai_poin">Nilai poin</label>
            <input type="number" id="nilai_poin" name="nilai_poin" min="1" value="{{ old('nilai_poin') }}" class="form-control" required>
            @error('nilai_poin') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_mulai_berlaku">Berlaku mulai</label>
            <input type="date" id="tanggal_mulai_berlaku" name="tanggal_mulai_berlaku" value="{{ old('tanggal_mulai_berlaku', today()->toDateString()) }}" class="form-control" required>
            @error('tanggal_mulai_berlaku') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_selesai_berlaku">Berlaku sampai (opsional)</label>
            <input type="date" id="tanggal_selesai_berlaku" name="tanggal_selesai_berlaku" value="{{ old('tanggal_selesai_berlaku') }}" class="form-control">
            <div class="form-hint">Kosongkan kalau bobot ini berlaku seterusnya.</div>
            @error('tanggal_selesai_berlaku') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="3" class="form-control">{{ old('keterangan') }}</textarea>
            @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">Tambah Bobot</button>
            <a href="{{ route('admin.bobot-poin.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection