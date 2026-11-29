@extends('layouts.app')

@php
    $edit = (bool) $template;
    $sumber = $template ?? ($prefill ?? null);   // data yang mengisi form (template yang diubah, atau salinan "versi baru")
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
            Template ini sudah dipakai {{ $jumlahSurat }} surat, jadi isinya terkunci. Status dan tanggal berakhir masih bisa diubah. Butuh isi baru? Buat template baru dengan versi berikutnya.
        </div>
    @endif

    <form method="POST" class="form-card" autocomplete="off"
          action="{{ $edit ? route('admin.template-surat.update', $template->id) : route('admin.template-surat.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-group">
            <label for="jenis_surat_id">1. Jenis surat</label>
            <select id="jenis_surat_id" name="jenis_surat_id" class="form-control" required
                    data-buat="{{ $edit ? '0' : '1' }}"
                    data-versi-berikut="{{ json_encode($versiBerikut) }}"
                    data-versi-ada="{{ json_encode($versiAda) }}"
                    data-nama-jenis="{{ json_encode($namaJenis) }}">
                <option value="">-- Pilih --</option>
                @foreach ($jenisList as $j)
                    <option value="{{ $j->id }}" @selected((int) old('jenis_surat_id', $sumber->jenis_surat_id ?? 0) === (int) $j->id)>
                        {{ $j->nama_jenis_surat }}{{ $j->status !== 'aktif' ? ' (nonaktif)' : '' }}
                    </option>
                @endforeach
            </select>
            <div class="form-hint" id="versi-info" @if ($edit) hidden @endif></div>
            @error('jenis_surat_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nama_template">2. Nama template</label>
            <input type="text" id="nama_template" name="nama_template" maxlength="150" value="{{ old('nama_template', $sumber->nama_template ?? '') }}" class="form-control" placeholder="Contoh: Surat Panggilan Orang Tua" required>
            <div class="form-hint">Nama ini hanya untuk membedakan template di daftar, tidak tercetak di surat.</div>
            @error('nama_template') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="perihal">3. Perihal surat</label>
            <input type="text" id="perihal" name="perihal" maxlength="200" value="{{ old('perihal', $sumber->perihal ?? '') }}" class="form-control" placeholder="Contoh: Pemanggilan Orang Tua/Wali Siswa" required>
            <div class="form-hint">Tercetak di surat pada baris Perihal. Terisi otomatis dari nama jenis surat, silakan sesuaikan.</div>
            @error('perihal') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="isi_template">4. Isi surat</label>
            <div class="form-hint" style="margin-bottom:8px;">
                Belum tahu cara menulisnya? Mulai dari contoh, lalu ubah sesuai kebutuhan.
                <button type="button" class="btn-secondary btn-ikon" id="btn-contoh" style="padding:4px 12px;"><x-ikon name="file" :size="14" /> Pakai contoh surat</button>
            </div>

            <div class="form-hint" style="margin-bottom:8px;">
                Klik tombol di bawah untuk menyisipkan data otomatis di posisi kursor:
                <div style="margin-top:6px;">
                    @foreach ($penanda as $kode => $label)
                        <button type="button" class="btn-secondary" style="padding:4px 10px;margin:2px;" data-penanda="{{ $kode }}">+ {{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <textarea id="isi_template" name="isi_template" rows="18" class="form-control" required>{{ old('isi_template', $sumber->isi_template ?? '') }}</textarea>

            <div class="form-hint" style="margin-top:6px;">
                Tulisan seperti <code>@{{nama_siswa}}</code> akan diganti otomatis dengan data siswa saat surat dibuat. Jangan diketik ulang dengan tangan, pakai tombol di atas.
            </div>
            @error('isi_template') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="label-judul">5. Pratinjau surat lengkap</label>
            <div class="form-hint" style="margin-bottom:12px;">Berubah otomatis saat Anda mengetik. Pastikan kop, isi, dan tanda tangan sudah sesuai.</div>
            @include('admin.template-surat._pratinjau', [
                'identitas'         => $identitas,
                'penandatanganList' => $penandatanganList,
                'isi'               => old('isi_template', $sumber->isi_template ?? ''),
                'perihal'           => old('perihal', $sumber->perihal ?? ''),
            ])
        </div>

        <details style="margin-bottom:16px;" @if ($lanjutanTerbuka) open @endif>
            <summary style="cursor:pointer;font-weight:600;margin-bottom:8px;">Pengaturan lanjutan (sudah terisi, biasanya tidak perlu diubah)</summary>

            <div class="form-group">
                <label for="versi">Versi</label>
                <input type="text" id="versi" name="versi" maxlength="20" value="{{ old('versi', $sumber->versi ?? '1.0') }}" class="form-control" required>
                <div class="form-hint">Naik otomatis kalau jenis surat ini sudah punya template. Boleh diubah, tetapi tidak boleh sama dengan versi yang sudah ada.</div>
                @error('versi') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_mulai_berlaku">Mulai berlaku</label>
                <input type="date" id="tanggal_mulai_berlaku" name="tanggal_mulai_berlaku" value="{{ old('tanggal_mulai_berlaku', $sumber->tanggal_mulai_berlaku ?? today()->toDateString()) }}" class="form-control" required>
                @error('tanggal_mulai_berlaku') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_selesai_berlaku">Berlaku sampai (opsional)</label>
                <input type="date" id="tanggal_selesai_berlaku" name="tanggal_selesai_berlaku" value="{{ old('tanggal_selesai_berlaku', $sumber->tanggal_selesai_berlaku ?? '') }}" class="form-control">
                <div class="form-hint">Kosongkan kalau template berlaku tanpa batas waktu.</div>
                @error('tanggal_selesai_berlaku') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="aktif" @selected(old('status', $sumber->status ?? 'aktif') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $sumber->status ?? 'aktif') === 'nonaktif')>Nonaktif</option>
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
        var perihalInput = document.getElementById('perihal');

        var contohSurat =
            'Kepada Yth.\n' +
            'Bapak/Ibu Orang Tua/Wali dari\n' +
            '{{nama_siswa}}\n' +
            'Kelas {{kelas}} (NIS {{nis}})\n' +
            'di Tempat\n' +
            '\n' +
            'Dengan hormat,\n' +
            '\n' +
            'Untuk menjalin hubungan dan komunikasi yang baik antara orang tua/wali siswa dengan pihak {{nama_sekolah}}, serta sebagai wujud tanggung jawab bersama dalam mendidik putra/putri Bapak/Ibu, kami memberitahukan bahwa berdasarkan catatan kedisiplinan, putra/putri Bapak/Ibu tercatat melakukan pelanggaran tata tertib sebagai berikut:\n' +
            '\n' +
            '{{daftar_pelanggaran}}\n' +
            '\n' +
            'Sehubungan dengan hal tersebut, kami mengundang Bapak/Ibu untuk hadir ke sekolah pada:\n' +
            '\n' +
            'Hari/Tanggal : {{hari_panggilan}}, {{tanggal_panggilan}}\n' +
            'Pukul : {{jam_panggilan}} WIB\n' +
            'Tempat : {{tempat_panggilan}}\n' +
            '\n' +
            'Demikian surat pemberitahuan ini kami sampaikan agar dapat diketahui oleh orang tua/wali siswa. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.\n';

        function render() {
            if (window.perbaruiPratinjau) { window.perbaruiPratinjau(area.value, perihalInput.value); }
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
            function pakai() { area.value = contohSurat; render(); }

            if (area.value.trim() === '') { pakai(); return; }

            Dialog.konfirmasi('Isi surat saat ini akan diganti dengan contoh. Lanjutkan?', { judul: 'Ganti dengan contoh?', ok: 'Ya, ganti' })
                .then(function (ya) { if (ya) pakai(); });
        });

        // Versi naik otomatis dan perihal terisi dari jenis surat (hanya saat membuat template baru)
        var jenis = document.getElementById('jenis_surat_id');
        var versi = document.getElementById('versi');
        var info  = document.getElementById('versi-info');

        if (jenis && jenis.dataset.buat === '1') {
            var peta = JSON.parse(jenis.dataset.versiBerikut || '{}');
            var ada  = JSON.parse(jenis.dataset.versiAda || '{}');
            var nama = JSON.parse(jenis.dataset.namaJenis || '{}');
            var versiManual = false, perihalManual = perihalInput.value.trim() !== '';

            versi.addEventListener('input', function () { versiManual = true; });
            perihalInput.addEventListener('input', function () { perihalManual = true; });

            function terapkan(paksa) {
                var id = jenis.value;
                if (!id) { info.hidden = true; return; }

                var baru = peta[id] || '1.0';
                if (paksa || (!versiManual && (versi.value === '' || versi.value === '1.0'))) { versi.value = baru; }

                info.hidden = false;
                info.textContent = ada[id]
                    ? 'Jenis surat ini sudah punya template versi ' + ada[id] + '. Versi baru otomatis: ' + versi.value + '.'
                    : 'Belum ada template untuk jenis surat ini. Versi dimulai dari ' + versi.value + '.';

                if (!perihalManual && perihalInput.value.trim() === '' && nama[id]) {
                    perihalInput.value = nama[id].replace(/^surat\s+/i, '');
                    render();
                }
            }

            jenis.addEventListener('change', function () { terapkan(!versiManual); });
            terapkan(false);
        }

        area.addEventListener('input', render);
        perihalInput.addEventListener('input', render);
        render();
    })();
</script>
@endverbatim
@endsection