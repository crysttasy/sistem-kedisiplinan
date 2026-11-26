@extends('layouts.app')

@php $edit = (bool) $jenis; @endphp

@section('title', $edit ? 'Ubah Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran')
@section('subheading', 'Kode terisi otomatis setelah memilih kategori, dan tetap bisa diubah.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $jenis->nama_pelanggaran : 'Jenis Baru' }}</h2>
        <a href="{{ route('admin.jenis-pelanggaran.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.jenis-pelanggaran.update', $jenis->id) : route('admin.jenis-pelanggaran.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="kategori_pelanggaran_id">Kategori</label>
            <select id="kategori_pelanggaran_id" name="kategori_pelanggaran_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($kategoriList as $k)
                    <option value="{{ $k->id }}" @selected((int) old('kategori_pelanggaran_id', $jenis->kategori_pelanggaran_id ?? 0) === (int) $k->id)>
                        {{ $k->kode_kategori ? $k->kode_kategori . ' - ' : '' }}{{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_pelanggaran_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="kode_pelanggaran">Kode</label>
            <input type="text" id="kode_pelanggaran" name="kode_pelanggaran" maxlength="30"
                   value="{{ old('kode_pelanggaran', $jenis->kode_pelanggaran ?? '') }}"
                   class="form-control" style="text-transform:uppercase;" placeholder="Pilih kategori dulu" required>
            <div class="form-hint">Rekomendasi sistem: kode kategori + nomor urut berikutnya (contoh: A-01). Bisa diubah, tetapi harus unik.</div>
            @error('kode_pelanggaran') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_pelanggaran">Nama pelanggaran</label>
            <input type="text" id="nama_pelanggaran" name="nama_pelanggaran" value="{{ old('nama_pelanggaran', $jenis->nama_pelanggaran ?? '') }}" class="form-control" required>
            @error('nama_pelanggaran') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tingkat_pelanggaran">Tingkat</label>
            <select id="tingkat_pelanggaran" name="tingkat_pelanggaran" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($tingkatList as $t)
                    <option value="{{ $t }}" @selected(old('tingkat_pelanggaran', $jenis->tingkat_pelanggaran ?? '') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('tingkat_pelanggaran') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $jenis->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $jenis->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $jenis->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Jenis' }}</button>
            <a href="{{ route('admin.jenis-pelanggaran.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
    (function () {
        var saran = @json($saranKode);
        var awal = @json($edit ? ['kategori' => (string) $jenis->kategori_pelanggaran_id, 'kode' => $jenis->kode_pelanggaran] : null);
        var kategori = document.getElementById('kategori_pelanggaran_id');
        var kode = document.getElementById('kode_pelanggaran');

        function isiKode() {
            var id = kategori.value;
            if (!id) { return; }
            if (awal && id === awal.kategori) {
                kode.value = awal.kode;
            } else {
                kode.value = saran[id] || '';
            }
        }

        kategori.addEventListener('change', isiKode);

        // Form Tambah: isi otomatis kalau kategori sudah terpilih tapi kode masih kosong.
        if (!awal && kategori.value && !kode.value) { isiKode(); }
    })();
</script>
@endsection