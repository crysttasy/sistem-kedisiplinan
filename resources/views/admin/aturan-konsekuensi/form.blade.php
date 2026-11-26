@extends('layouts.app')

@php
    $edit = (bool) $aturan;
    $dipilih = array_map('intval', (array) old('konsekuensi_id', $terpilih));
    $utamaDipilih = (int) old('utama', $utamaId);
@endphp

@section('title', $edit ? 'Ubah Aturan Konsekuensi' : 'Tambah Aturan Konsekuensi')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Aturan Konsekuensi' : 'Tambah Aturan Konsekuensi')
@section('subheading', 'Rentang poin aturan aktif tidak boleh bertumpuk dalam satu periode.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $aturan->nama_aturan : 'Aturan Baru' }}</h2>
        <a href="{{ route('admin.aturan-konsekuensi.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.aturan-konsekuensi.update', $aturan->id) : route('admin.aturan-konsekuensi.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="periode_poin_id">Periode poin</label>
            <select id="periode_poin_id" name="periode_poin_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($periodeList as $p)
                    <option value="{{ $p->id }}" @selected((int) old('periode_poin_id', $aturan->periode_poin_id ?? 0) === (int) $p->id)>
                        {{ $p->nama_tahun_ajaran }} - {{ $p->nama_periode }}{{ $p->status !== 'aktif' ? ' (nonaktif)' : '' }}
                    </option>
                @endforeach
            </select>
            @error('periode_poin_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_aturan">Nama aturan</label>
            <input type="text" id="nama_aturan" name="nama_aturan" value="{{ old('nama_aturan', $aturan->nama_aturan ?? '') }}" class="form-control" placeholder="Contoh: Peringatan Tahap 1" required>
            @error('nama_aturan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="poin_minimum">Poin minimum</label>
            <input type="number" id="poin_minimum" name="poin_minimum" min="0" value="{{ old('poin_minimum', $aturan->poin_minimum ?? '') }}" class="form-control" required>
            @error('poin_minimum') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="poin_maksimum">Poin maksimum (opsional)</label>
            <input type="number" id="poin_maksimum" name="poin_maksimum" min="0" value="{{ old('poin_maksimum', $aturan->poin_maksimum ?? '') }}" class="form-control">
            <div class="form-hint">Kosongkan kalau aturan berlaku untuk poin minimum ke atas.</div>
            @error('poin_maksimum') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Konsekuensi</label>
            @if ($konsekuensiList->isEmpty())
                <div class="form-hint">Belum ada konsekuensi aktif. Tambahkan dulu di Master Konsekuensi.</div>
            @else
                <table class="data-table">
                    <thead><tr><th>Pilih</th><th>Konsekuensi</th><th>Utama</th></tr></thead>
                    <tbody>
                        @foreach ($konsekuensiList as $k)
                            <tr>
                                <td><input type="checkbox" name="konsekuensi_id[]" value="{{ $k->id }}" @checked(in_array((int) $k->id, $dipilih, true))></td>
                                <td>{{ $k->kode_konsekuensi }} - {{ $k->nama_konsekuensi }}{{ $k->status !== 'aktif' ? ' (nonaktif)' : '' }}</td>
                                <td><input type="radio" name="utama" value="{{ $k->id }}" @checked($utamaDipilih === (int) $k->id)></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="form-hint">Centang minimal satu. Konsekuensi utama bersifat opsional dan harus termasuk yang dicentang.</div>
            @endif
            @error('konsekuensi_id') <div class="form-error">{{ $message }}</div> @enderror
            @error('konsekuensi_id.*') <div class="form-error">{{ $message }}</div> @enderror
            @error('utama') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $aturan->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $aturan->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $aturan->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Aturan' }}</button>
            <a href="{{ route('admin.aturan-konsekuensi.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>
@endsection