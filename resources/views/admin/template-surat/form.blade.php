@extends('layouts.app')

@php
    $edit = (bool) $template;
    $lanjutanTerbuka = $errors->hasAny(['versi', 'tanggal_mulai_berlaku', 'tanggal_selesai_berlaku', 'status']);
@endphp

@section('title', $edit ? 'Ubah Template Surat' : 'Tambah Template Surat')
@section('role', 'Admin')
@section('heading', $edit ? 'Ubah Template Surat' : 'Tambah Template Surat')
@section('subheading', 'Tulis isi surat. Data siswa dan sekolah diisi otomatis saat surat dibuat.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>{{ $edit ? $template->nama_template : 'Template Baru' }}</h2>
        <a href="{{ route('admin.template-surat.index') }}">&larr; Kembali</a>
    </div>

    @if ($edit && $jumlahSurat > 0)
        <div class="form-hint" style="margin-bottom:12px;">
            Template ini sudah dipakai {{ $jumlahSurat }} surat. Surat yang sudah dibuat tidak ikut berubah.
        </div>
    @endif

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.template-surat.update', $template->id) : route('admin.template-surat.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="jenis_surat_id">1. Jenis surat</label>
            <select id="jenis_surat_id" name="jenis_surat_id" class="form-control" required>
                <option value="">-- Pilih --</option>
                @foreach ($jenisList as $j)
                    <option value="{{ $j->id }}" @selected((int) old('jenis_surat_id', $template->jenis_surat_id ?? 0) === (int) $j->id)>
                        {{ $j->nama_jenis_surat }}{{ $j->status !== 'aktif' ? ' (nonaktif)' : '' }}
                    </option>
                @endforeach
            </select>
            @error('jenis_surat_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_template">2. Nama template</label>
            <input type="text" id="nama_template" name="nama_template" maxlength="150" value="{{ old('nama_template', $template->nama_template ?? '') }}" class="form-control" placeholder="Contoh: Surat Panggilan Orang Tua" required>
            <div class="form-hint">Nama ini hanya untuk membedakan template di daftar, tidak tercetak di surat.</div>
            @error('nama_template') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="perihal">3. Perihal surat (opsional)</label>
            <input type="text" id="perihal" name="perihal" maxlength="200" value="{{ old('perihal', $template->perihal ?? '') }}" class="form-control" placeholder="Contoh: Panggilan Orang Tua/Wali Siswa">
            @error('perihal') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="isi_template">4. Isi surat</label>
            <div class="form-hint" style="margin-bottom:8px;">
                Belum tahu cara menulisnya? Mulai dari contoh, lalu ubah sesuai kebutuhan.
                <button type="button" class="btn-secondary" id="btn-contoh" style="padding:4px 10px;">Pakai contoh surat</button>
            </div>

            <div class="form-hint" style="margin-bottom:8px;">
                Klik tombol di bawah untuk menyisipkan data otomatis di posisi kursor:
                <div style="margin-top:6px;">
                    @foreach ($penanda as $kode => $label)
                        <button type="button" class="btn-secondary" style="padding:4px 10px;margin:2px;" data-penanda="{{ $kode }}">+ {{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <div style="display:flex;gap:16px;flex-wrap:wrap;">
                <div style="flex:1 1 320px;min-width:0;">
                    <textarea id="isi_template" name="isi_template" rows="20" class="form-control" required>{{ old('isi_template', $template->isi_template ?? '') }}</textarea>
                </div>
                <div style="flex:1 1 320px;min-width:0;">
                    <div style="font-weight:600;margin-bottom:4px;">Pratinjau (data contoh)</div>
                    <div id="pratinjau" style="border:1px solid #ccc;border-radius:6px;padding:12px;min-height:200px;white-space:pre-wrap;background:#fff;color:#222;"></div>
                </div>
            </div>

            <div class="form-hint" style="margin-top:6px;">
                Tulisan seperti <code>@{{nama_siswa}}</code> akan diganti otomatis dengan data siswa saat surat dibuat. Jangan diketik ulang dengan tangan, pakai tombol di atas.
            </div>
            @error('isi_template') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <details style="margin-bottom:16px;" @if ($lanjutanTerbuka) open @endif>
            <summary style="cursor:pointer;font-weight:600;margin-bottom:8px;">Pengaturan lanjutan (sudah terisi, biasanya tidak perlu diubah)</summary>

            <div class="form-group">
                <label for="versi">Versi</label>
                <input type="text" id="versi" name="versi" maxlength="20" value="{{ old('versi', $template->versi ?? '1.0') }}" class="form-control" required>
                <div class="form-hint">Naikkan nomor versi (misalnya 1.1 atau 2.0) kalau isi surat berubah besar.</div>
                @error('versi') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_mulai_berlaku">Mulai berlaku</label>
                <input type="date" id="tanggal_mulai_berlaku" name="tanggal_mulai_berlaku" value="{{ old('tanggal_mulai_berlaku', $template->tanggal_mulai_berlaku ?? today()->toDateString()) }}" class="form-control" required>
                @error('tanggal_mulai_berlaku') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_selesai_berlaku">Berlaku sampai (opsional)</label>
                <input type="date" id="tanggal_selesai_berlaku" name="tanggal_selesai_berlaku" value="{{ old('tanggal_selesai_berlaku', $template->tanggal_selesai_berlaku ?? '') }}" class="form-control">
                <div class="form-hint">Kosongkan kalau template berlaku tanpa batas waktu.</div>
                @error('tanggal_selesai_berlaku') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="aktif" @selected(old('status', $template->status ?? 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $template->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
                </select>
                @error('status') <div class="form-error">{{ $message }}</div> @enderror
            </div>
        </details>

        <div class="form-actions">
            <button type="submit" class="btn-solid">{{ $edit ? 'Simpan Perubahan' : 'Tambah Template' }}</button>
            <a href="{{ route('admin.template-surat.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

@verbatim
<script>
    (function () {
        var area = document.getElementById('isi_template');
        var pratinjau = document.getElementById('pratinjau');

        var contohData = {
            '{{nama_siswa}}': 'Ahmad Fauzi',
            '{{nis}}': '2024001',
            '{{kelas}}': 'VIII-A',
            '{{nama_sekolah}}': 'Nama Sekolah Anda',
            '{{tanggal_surat}}': '26 November 2026',
            '{{daftar_pelanggaran}}': '1. Terlambat masuk sekolah (10 November 2026)\n2. Tidak memakai seragam lengkap (12 November 2026)'
        };

        var contohSurat =
            'Yth. Bapak/Ibu Orang Tua/Wali dari {{nama_siswa}}\n\n' +
            'Dengan hormat,\n\n' +
            'Berdasarkan catatan kedisiplinan di {{nama_sekolah}}, kami memberitahukan bahwa siswa berikut:\n\n' +
            'Nama  : {{nama_siswa}}\n' +
            'NIS   : {{nis}}\n' +
            'Kelas : {{kelas}}\n\n' +
            'tercatat melakukan pelanggaran sebagai berikut:\n' +
            '{{daftar_pelanggaran}}\n\n' +
            'Sehubungan dengan hal tersebut, kami mohon Bapak/Ibu berkenan hadir ke sekolah untuk berdiskusi mengenai pembinaan putra/putri Bapak/Ibu.\n\n' +
            'Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.\n\n' +
            '{{tanggal_surat}}';

        function render() {
            var teks = area.value;
            Object.keys(contohData).forEach(function (k) {
                teks = teks.split(k).join(contohData[k]);
            });
            pratinjau.textContent = teks || 'Pratinjau surat akan tampil di sini.';
        }

        document.querySelectorAll('[data-penanda]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var teks = btn.getAttribute('data-penanda');
                var awal = area.selectionStart, akhir = area.selectionEnd;
                area.value = area.value.slice(0, awal) + teks + area.value.slice(akhir);
                area.focus();
                area.selectionStart = area.selectionEnd = awal + teks.length;
                render();
            });
        });

        document.getElementById('btn-contoh').addEventListener('click', function () {
            if (area.value.trim() !== '' && !confirm('Isi surat saat ini akan diganti dengan contoh. Lanjutkan?')) {
                return;
            }
            area.value = contohSurat;
            render();
        });

        area.addEventListener('input', render);
        render();
    })();
</script>
@endverbatim
@endsection