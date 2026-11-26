@extends('layouts.app')

@php
    $edit = (bool) $periode;
    $tahunDipilih = (int) old('tahun_ajaran_id', $periode->tahun_ajaran_id ?? ($tahunList->firstWhere('is_aktif', true)->id ?? 0));
    $rentangDipilih = (int) old('rentang', $rentangLama ?? 0);
@endphp

@section('title', $edit ? 'Ubah Periode Poin' : 'Tambah Periode Poin')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Periode Poin' : 'Tambah Periode Poin')
@section('subheading', 'Tanggal selesai terisi otomatis dari tanggal mulai dan rentang.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $periode->nama_periode : 'Periode Baru' }}</h2>
        <a href="{{ route('admin.periode-poin.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.periode-poin.update', $periode->id) : route('admin.periode-poin.store') }}">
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
            <label for="nama_periode">Nama periode</label>
            <input type="text" id="nama_periode" name="nama_periode" value="{{ old('nama_periode', $periode->nama_periode ?? '') }}" class="form-control" placeholder="Contoh: Semester Ganjil" required>
            @error('nama_periode') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="rentang">Rentang</label>
            <select id="rentang" name="rentang" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($rentangList as $r)
                    <option value="{{ $r }}" @selected($rentangDipilih === $r)>{{ $r }} bulan</option>
                @endforeach
            </select>
            @error('rentang') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_mulai">Tanggal mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $periode->tanggal_mulai ?? '') }}" class="form-control" required>
            @error('tanggal_mulai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_selesai">Tanggal selesai</label>
            <input type="date" id="tanggal_selesai" value="{{ old('tanggal_selesai', $periode->tanggal_selesai ?? '') }}" class="form-control" readonly tabindex="-1">
            <div class="form-hint">Otomatis: tanggal mulai + rentang. Tidak bisa diketik manual.</div>
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan (opsional)</label>
            <textarea id="keterangan" name="keterangan" rows="3" class="form-control">{{ old('keterangan', $periode->keterangan ?? '') }}</textarea>
            @error('keterangan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $periode->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $periode->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Periode' }}</button>
            <a href="{{ route('admin.periode-poin.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
    // Tanggal selesai = tanggal mulai + rentang bulan (9 Juli 2026 + 6 bulan -> 9 Januari 2027)
    (function () {
        var mulai = document.getElementById('tanggal_mulai');
        var rentang = document.getElementById('rentang');
        var selesai = document.getElementById('tanggal_selesai');

        function hitung() {
            if (!mulai.value || !rentang.value) { selesai.value = ''; return; }
            var p = mulai.value.split('-').map(Number);
            var n = parseInt(rentang.value, 10);
            var target = p[1] - 1 + n;
            var d = new Date(Date.UTC(p[0], target, p[2]));
            // Kalau harinya tidak ada di bulan tujuan (misal 31), pakai akhir bulan itu
            if (d.getUTCMonth() !== ((target % 12) + 12) % 12) {
                d = new Date(Date.UTC(p[0], target + 1, 0));
            }
            selesai.value = d.toISOString().slice(0, 10);
        }

        mulai.addEventListener('change', hitung);
        rentang.addEventListener('change', hitung);
        hitung();
    })();
</script>
@endsection