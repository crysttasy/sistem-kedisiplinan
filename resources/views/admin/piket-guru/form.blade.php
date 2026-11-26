@extends('layouts.app')

@php
    $edit = (bool) $jadwal;
    $tahunDipilih = (int) old('tahun_ajaran_id', $jadwal->tahun_ajaran_id ?? ($tahunList->firstWhere('is_aktif', true)->id ?? 0));
    $guruDipilih = array_map('intval', old('guru_ids', $terpilih));
@endphp

@section('title', $edit ? 'Ubah Jadwal Piket' : 'Tambah Jadwal Piket')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Jadwal Piket' : 'Tambah Jadwal Piket')
@section('subheading', 'Satu tanggal hanya punya satu jadwal per tahun ajaran.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? 'Ubah Jadwal' : 'Jadwal Baru' }}</h2>
        <a href="{{ route('admin.piket-guru.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.piket-guru.update', $jadwal->id) : route('admin.piket-guru.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="tahun_ajaran_id">Tahun ajaran</label>
            <select id="tahun_ajaran_id" name="tahun_ajaran_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($tahunList as $t)
                    <option value="{{ $t->id }}" @selected($tahunDipilih === (int) $t->id)>{{ $t->nama_tahun_ajaran }}{{ $t->is_aktif ? ' (aktif)' : '' }}</option>
                @endforeach
            </select>
            @error('tahun_ajaran_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_piket">Tanggal piket</label>
            <input type="date" id="tanggal_piket" name="tanggal_piket" value="{{ old('tanggal_piket', $jadwal->tanggal_piket ?? '') }}" class="form-control" required>
            <div class="form-hint">Nama hari terisi otomatis dari tanggal.</div>
            @error('tanggal_piket') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Guru piket</label>
            @foreach ($guruList as $g)
                <label style="display:block;font-weight:normal;">
                    <input type="checkbox" name="guru_ids[]" value="{{ $g->id }}" @checked(in_array((int) $g->id, $guruDipilih, true))>
                    {{ \App\Support\FormatNama::guru($g) }}
                </label>
            @endforeach
            @error('guru_ids') <div class="form-error">{{ $message }}</div> @enderror
            @error('guru_ids.*') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="3" class="form-control">{{ old('keterangan', $jadwal->keterangan ?? '') }}</textarea>
            @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $jadwal->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $jadwal->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            <div class="form-hint">Guru di jadwal aktif mendapat saran role Guru Piket/Kesiswaan di menu Akun dan Role.</div>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Jadwal' }}</button>
            <a href="{{ route('admin.piket-guru.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection