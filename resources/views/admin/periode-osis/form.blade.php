@extends('layouts.app')

@php
    $edit = (bool) $periode;
    $tahunDipilih = (int) old('tahun_ajaran_id', $periode->tahun_ajaran_id ?? ($tahunList->firstWhere('is_aktif', true)->id ?? 0));
@endphp

@section('title', $edit ? 'Ubah Periode OSIS' : 'Tambah Periode OSIS')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Periode OSIS' : 'Tambah Periode OSIS')
@section('subheading', 'Nama periode harus unik di dalam satu tahun ajaran.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $periode->nama_periode : 'Periode Baru' }}</h2>
        <a href="{{ route('admin.periode-osis.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.periode-osis.update', $periode->id) : route('admin.periode-osis.store') }}">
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
            <input type="text" id="nama_periode" name="nama_periode" value="{{ old('nama_periode', $periode->nama_periode ?? '') }}" class="form-control" placeholder="Contoh: Periode 2026/2027" required>
            @error('nama_periode') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_mulai">Tanggal mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $periode->tanggal_mulai ?? '') }}" class="form-control" required>
            @error('tanggal_mulai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_selesai">Tanggal selesai</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $periode->tanggal_selesai ?? '') }}" class="form-control">
            <div class="form-hint">Terisi otomatis 12 bulan setelah tanggal mulai, tapi bisa diubah.</div>
            @error('tanggal_selesai') <div class="form-error">{{ $message }}</div> @enderror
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
            <a href="{{ route('admin.periode-osis.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
    // Tanggal selesai otomatis = tanggal mulai + 12 bulan (9 Juli 2026 -> 9 Juli 2027)
    (function () {
        var mulai = document.getElementById('tanggal_mulai');
        var selesai = document.getElementById('tanggal_selesai');
        var disentuh = selesai.value !== '';

        selesai.addEventListener('input', function () { disentuh = true; });

        mulai.addEventListener('change', function () {
            if (!mulai.value || disentuh) return;
            var p = mulai.value.split('-').map(Number);
            var d = new Date(Date.UTC(p[0] + 1, p[1] - 1, p[2]));
            if (d.getUTCMonth() !== p[1] - 1) {
                d = new Date(Date.UTC(p[0] + 1, p[1], 0));
            }
            selesai.value = d.toISOString().slice(0, 10);
        });
    })();
</script>
@endsection