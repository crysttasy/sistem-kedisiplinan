@extends('layouts.app')

@php
    $edit = (bool) $user;
    $dipilih = array_map('intval', old('roles', $edit ? $user->roles->pluck('id')->all() : []));
@endphp

@section('title', $edit ? 'Ubah Akun' : 'Buat Akun')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Akun' : 'Buat Akun')
@section('subheading', 'Akun dibuat dari data guru atau anggota OSIS yang sudah terdata.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $user->name : 'Akun Baru' }}</h2>
        <a href="{{ route('admin.akun.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.akun.update', $user->id) : route('admin.akun.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        @error('aksi') <div class="form-error">{{ $message }}</div> @enderror

        @if (! $edit)
            <div class="form-group">
                <label for="sumber">Pilih dari data</label>
                <select id="sumber" name="sumber" class="form-control">
                    <option value="">-- Isi manual (tanpa tautan data) --</option>
                    @foreach ($kandidat as $k)
                        <option value="{{ $k['key'] }}" @selected(old('sumber') === $k['key'])>{{ $k['label'] }}</option>
                    @endforeach
                </select>
                <div class="form-hint">Hanya guru aktif dan anggota OSIS aktif yang belum punya akun. Nama, username, email, dan role terisi otomatis, dan masih bisa diubah.</div>
                @error('sumber') <div class="form-error">{{ $message }}</div> @enderror
            </div>
        @elseif ($tertaut)
            <div class="form-group">
                <label>Tertaut ke data</label>
                <input type="text" class="form-control" value="{{ $tertaut }}" disabled>
            </div>
        @endif

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $user->username ?? '') }}" class="form-control" required>
            @error('username') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email (opsional)</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control">
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password{{ $edit ? ' (kosongkan jika tidak diubah)' : '' }}</label>
            <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" {{ $edit ? '' : 'required' }}>
            <div class="form-hint">Minimal 8 karakter.</div>
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $user->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $user->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        @php
            $infoRole = [
                'Admin'                => ['shield',  'Mengelola seluruh data master dan pengaturan sistem.'],
                'OSIS'                 => ['award',   'Membuat laporan pelanggaran dari lingkungan sekolah.'],
                'Guru Mata Pelajaran'  => ['user',    'Membuat laporan pelanggaran yang terjadi di kelas.'],
                'Guru Piket/Kesiswaan' => ['gavel',   'Memantau laporan, poin siswa, tindak lanjut, dan surat.'],
                'Wali Kelas'           => ['class',   'Memantau siswa, pelanggaran, dan rekap kelasnya.'],
            ];
        @endphp

        <div class="form-group">
            <label>Role</label>
            <div class="pilih-grid">
                @foreach ($roleList as $r)
                    @php($ir = $infoRole[$r->nama_role] ?? ['user', 'Hak akses sesuai peran.'])
                    <label class="pilih-kartu">
                        <input type="checkbox" name="roles[]" value="{{ $r->id }}" data-role="{{ $r->id }}"
                               @checked(in_array((int) $r->id, $dipilih, true))>
                        <span class="pilih-kartu-isi">
                            <span class="pilih-kartu-ikon"><x-ikon :name="$ir[0]" :size="20" /></span>
                            <span class="pilih-kartu-teks"><strong>{{ $r->nama_role }}</strong><small>{{ $ir[1] }}</small></span>
                            <span class="pilih-kartu-centang"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4.5 4.5L19 7"/></svg></span>
                        </span>
                    </label>
                @endforeach
            </div>
            <div class="form-hint">Satu akun boleh punya lebih dari satu role.</div>

            @if ($edit && count($saranRole))
                <button type="button" id="terapkan-saran" class="btn-secondary btn-ikon" style="margin-top:12px;"><x-ikon name="refresh" :size="16" /> Terapkan saran role dari data</button>
                <div class="form-hint">Mencentang role yang sesuai dengan penugasan sekarang. Tidak ada role yang dicabut otomatis.</div>
            @endif

            @error('roles') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Buat Akun' }}</button>
            <a href="{{ route('admin.akun.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
(function () {
    const kandidat = @json($kandidat);
    const saran = @json($saranRole);
    const boxes = document.querySelectorAll('input[data-role]');

    const sumber = document.getElementById('sumber');
    if (sumber) {
        sumber.addEventListener('change', function () {
            const k = kandidat.find(function (x) { return x.key === sumber.value; });
            if (!k) { return; }
            document.getElementById('name').value = k.name;
            document.getElementById('username').value = k.username;
            document.getElementById('email').value = k.email || '';
            boxes.forEach(function (b) { b.checked = k.roles.indexOf(parseInt(b.dataset.role, 10)) !== -1; });
        });
    }

    const tombol = document.getElementById('terapkan-saran');
    if (tombol) {
        tombol.addEventListener('click', function () {
            boxes.forEach(function (b) {
                if (saran.indexOf(parseInt(b.dataset.role, 10)) !== -1) { b.checked = true; }
            });
        });
    }
})();
</script>
@endsection