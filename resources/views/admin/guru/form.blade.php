@extends('layouts.app')

@php $edit = (bool) $guru; @endphp

@section('title', $edit ? 'Ubah Guru' : 'Tambah Guru')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Data Guru' : 'Tambah Guru')
@section('subheading', 'Lengkapi data guru. Akun login dibuat nanti dari menu Akun dan Role.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? \App\Support\FormatNama::guru($guru) : 'Guru Baru' }}</h2>
        <a href="{{ route('admin.guru.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.guru.update', $guru->id) : route('admin.guru.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="nama_guru">Nama (tanpa gelar)</label>
            <input type="text" id="nama_guru" name="nama_guru" value="{{ old('nama_guru', $guru->nama_guru ?? '') }}" class="form-control" required>
            @error('nama_guru') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="gelar_depan">Gelar Sarjana</label>
            <input type="text" id="gelar_depan" name="gelar_depan" value="{{ old('gelar_depan', $guru->gelar_depan ?? '') }}" class="form-control" placeholder="Contoh: S.Tr.Kom." required>
            @error('gelar_depan') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="gelar_belakang">Gelar Magister (opsional)</label>
            <input type="text" id="gelar_belakang" name="gelar_belakang" value="{{ old('gelar_belakang', $guru->gelar_belakang ?? '') }}" class="form-control" placeholder="Contoh: M.Kom.">
            @error('gelar_belakang') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Pratinjau nama lengkap</label>
            <input type="text" id="pratinjau" class="form-control" disabled>
        </div>

        <div class="form-group">
            <label for="nip">NIP (opsional)</label>
            <input type="text" id="nip" name="nip" value="{{ old('nip', $guru->nip ?? '') }}" class="form-control">
            <div class="form-hint">Kalau dikosongkan, NIP tampil sebagai ---.</div>
            @error('nip') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="jenis_kelamin">Jenis kelamin</label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control">
                <option value="">-- Pilih --</option>
                @foreach (['Laki-laki', 'Perempuan'] as $jk)
                    <option value="{{ $jk }}" @selected(old('jenis_kelamin', $guru->jenis_kelamin ?? '') === $jk)>{{ $jk }}</option>
                @endforeach
            </select>
            @error('jenis_kelamin') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor telepon (opsional)</label>
            <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $guru->nomor_telepon ?? '') }}" class="form-control">
            @error('nomor_telepon') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $guru->email ?? '') }}" class="form-control" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat (opsional)</label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control">{{ old('alamat', $guru->alamat ?? '') }}</textarea>
            @error('alamat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $guru->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $guru->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            <div class="form-hint">Menonaktifkan guru tidak menonaktifkan akun loginnya. Akun diatur di Akun dan Role.</div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Guru' }}</button>
            <a href="{{ route('admin.guru.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
(function () {
    const depan = document.getElementById('gelar_depan');
    const nama = document.getElementById('nama_guru');
    const belakang = document.getElementById('gelar_belakang');
    const out = document.getElementById('pratinjau');

    function render() {
        let t = nama.value.trim();
        if (depan.value.trim()) t += ', ' + depan.value.trim();
        if (belakang.value.trim()) t += ', ' + belakang.value.trim();
        out.value = t;
    }

    [depan, nama, belakang].forEach(function (el) { el.addEventListener('input', render); });
    render();
})();
</script>
@endsection