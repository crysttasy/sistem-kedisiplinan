@extends('layouts.app')

@php
    $edit = (bool) $penugasan;
    $tahunDipilih = (int) old('tahun_ajaran_id', $penugasan->tahun_ajaran_id ?? ($tahunList->firstWhere('is_aktif', true)->id ?? 0));
@endphp

@section('title', $edit ? 'Ubah Penugasan Wali Kelas' : 'Tambah Penugasan Wali Kelas')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Penugasan Wali Kelas' : 'Tambah Penugasan Wali Kelas')
@section('subheading', 'Satu kelas hanya punya satu wali per tahun ajaran.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? 'Ubah Penugasan' : 'Penugasan Baru' }}</h2>
        <a href="{{ route('admin.penugasan-wali.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.penugasan-wali.update', $penugasan->id) : route('admin.penugasan-wali.store') }}">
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
            <label for="kelas_id">Kelas</label>
            <select id="kelas_id" name="kelas_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($kelasList as $k)
                    <option value="{{ $k->id }}" @selected((int) old('kelas_id', $penugasan->kelas_id ?? 0) === (int) $k->id)>{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
            @error('kelas_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="guru_id">Wali kelas (guru)</label>
            <select id="guru_id" name="guru_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($guruList as $g)
                    <option value="{{ $g->id }}" @selected((int) old('guru_id', $penugasan->guru_id ?? 0) === (int) $g->id)>{{ \App\Support\FormatNama::guru($g) }}</option>
                @endforeach
            </select>
            @error('guru_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_mulai">Tanggal mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $penugasan->tanggal_mulai ?? '') }}" class="form-control" required>
            @error('tanggal_mulai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_selesai">Tanggal selesai</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $penugasan->tanggal_selesai ?? '') }}" class="form-control">
            <div class="form-hint">Terisi otomatis 12 bulan setelah tanggal mulai, tapi bisa diubah.</div>
            @error('tanggal_selesai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $penugasan->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="selesai" @selected(old('status', $penugasan->status ?? 'aktif') === 'selesai')>Selesai</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Penugasan' }}</button>
            <a href="{{ route('admin.penugasan-wali.index') }}" class="btn-secondary">Batal</a>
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
                d = new Date(Date.UTC(p[0] + 1, p[1], 0)); // 29 Februari -> akhir Februari
            }
            selesai.value = d.toISOString().slice(0, 10);
        });
    })();
</script>
@endsection