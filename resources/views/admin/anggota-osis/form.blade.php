@extends('layouts.app')

@php $edit = (bool) $anggota; @endphp

@section('title', $edit ? 'Ubah Anggota OSIS' : 'Tambah Anggota OSIS')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Anggota OSIS' : 'Tambah Anggota OSIS')
@section('subheading', 'Satu siswa hanya bisa terdaftar sekali per periode.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? 'Ubah Anggota' : 'Anggota Baru' }}</h2>
        <a href="{{ route('admin.anggota-osis.index') }}">&larr; Kembali</a>
    </div>

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.anggota-osis.update', $anggota->id) : route('admin.anggota-osis.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        @php
            $periodeDipilih = (int) old('periode_osis_id', $anggota->periode_osis_id ?? ($periodeList->firstWhere('status', 'aktif')->id ?? 0));
        @endphp

        <div class="form-group">
            <label for="periode_osis_id">Periode OSIS</label>
            <select id="periode_osis_id" name="periode_osis_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($periodeList as $p)
                    <option value="{{ $p->id }}" @selected($periodeDipilih === (int) $p->id)>{{ $p->nama_periode }}{{ $p->status === 'aktif' ? ' (aktif)' : '' }}</option>
                @endforeach
            </select>
            @error('periode_osis_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="siswa_id">Siswa</label>
            <select id="siswa_id" name="siswa_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($siswaList as $s)
                    <option value="{{ $s->id }}" @selected((int) old('siswa_id', $anggota->siswa_id ?? 0) === (int) $s->id)>{{ $s->nama_siswa }} ({{ $s->nis }})</option>
                @endforeach
            </select>
            @error('siswa_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="jabatan_osis_id">Jabatan (opsional)</label>
            <select id="jabatan_osis_id" name="jabatan_osis_id" class="form-control">
                <option value="" data-inti="0">-- Tanpa jabatan --</option>
                @foreach ($jabatanList as $j)
                    <option value="{{ $j->id }}" data-inti="{{ $j->inti ? 1 : 0 }}" @selected((int) old('jabatan_osis_id', $anggota->jabatan_osis_id ?? 0) === (int) $j->id)>{{ $j->nama_jabatan }}</option>
                @endforeach
            </select>
            @error('jabatan_osis_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="seksi_bidang_osis_id">Seksi/Bidang</label>
            <select id="seksi_bidang_osis_id" name="seksi_bidang_osis_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($seksiList as $b)
                    <option value="{{ $b->id }}" @selected((int) old('seksi_bidang_osis_id', $anggota->seksi_bidang_osis_id ?? 0) === (int) $b->id)>{{ $b->nama_bidang }}</option>
                @endforeach
            </select>
            <div class="form-hint" id="seksi_hint" style="display:none;">Otomatis: Inti (untuk Ketua OSIS, Wakil Ketua OSIS, Sekretaris, dan Bendahara).</div>
            @error('seksi_bidang_osis_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_mulai">Tanggal mulai</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $anggota->tanggal_mulai ?? '') }}" class="form-control" required>
            @error('tanggal_mulai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="tanggal_selesai">Tanggal selesai</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', $anggota->tanggal_selesai ?? '') }}" class="form-control">
            <div class="form-hint">Terisi otomatis 12 bulan setelah tanggal mulai, tapi bisa diubah.</div>
            @error('tanggal_selesai') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" class="form-control">
                <option value="aktif" @selected(old('status', $anggota->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $anggota->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
            </select>
            @error('status') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Anggota' }}</button>
            <a href="{{ route('admin.anggota-osis.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<script>
    // Jabatan inti -> seksi/bidang dikunci jadi Inti (diisi server)
    (function () {
        var jabatan = document.getElementById('jabatan_osis_id');
        var seksi = document.getElementById('seksi_bidang_osis_id');
        var hint = document.getElementById('seksi_hint');

        function atur() {
            var opt = jabatan.options[jabatan.selectedIndex];
            var inti = opt && opt.getAttribute('data-inti') === '1';
            seksi.disabled = inti;
            seksi.required = !inti;
            if (inti) { seksi.value = ''; }
            hint.style.display = inti ? 'block' : 'none';
        }

        jabatan.addEventListener('change', atur);
        atur();
    })();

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