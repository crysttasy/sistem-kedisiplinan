@extends('layouts.app')

@section('title', 'Identitas Sekolah')
@section('role', 'Admin')
@section('heading', 'Identitas Sekolah')
@section('subheading', 'Data sekolah yang dipakai di surat dan dokumen sistem.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Data Sekolah</h2>
    </div>

    <form method="POST" class="form-card" autocomplete="off" enctype="multipart/form-data"
          action="{{ route('admin.identitas-sekolah.update') }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_sekolah">Nama sekolah</label>
            <input type="text" id="nama_sekolah" name="nama_sekolah" maxlength="150" value="{{ old('nama_sekolah', $sekolah->nama_sekolah ?? '') }}" class="form-control" required>
            @error('nama_sekolah') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="npsn">NPSN</label>
            <input type="text" id="npsn" name="npsn" maxlength="20" inputmode="numeric" value="{{ old('npsn', $sekolah->npsn ?? '') }}" class="form-control" required>
            @error('npsn') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="3" class="form-control" required>{{ old('alamat', $sekolah->alamat ?? '') }}</textarea>
            @error('alamat') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor telepon</label>
            <input type="text" id="nomor_telepon" name="nomor_telepon" maxlength="20" value="{{ old('nomor_telepon', $sekolah->nomor_telepon ?? '') }}" class="form-control" required>
            @error('nomor_telepon') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="100" value="{{ old('email', $sekolah->email ?? '') }}" class="form-control" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        @php
            $webAwal  = old('website', $sekolah->website ?? '');
            $skema    = old('website_skema', str_starts_with((string) $webAwal, 'http://') ? 'http://' : 'https://');
            $webTampil = preg_replace('#^https?://#i', '', (string) $webAwal);
        @endphp

        <div class="form-group">
            <label for="website">Website (opsional)</label>
            <div class="input-awalan">
                <span id="website-skema-label">{{ $skema }}</span>
                <input type="text" id="website" name="website" maxlength="150" value="{{ $webTampil }}"
                       class="form-control" placeholder="smpn67bandung.sch.id" inputmode="url" autocapitalize="off" spellcheck="false">
            </div>
            <input type="hidden" id="website_skema" name="website_skema" value="{{ $skema }}">

            <div class="cek-tautan" id="cek-tautan" role="status"><span class="titik"></span><span id="cek-teks"></span></div>
            <div class="form-hint">Boleh dikosongkan. Kalau diisi, alamat dicek dulu apakah benar-benar ada di internet, dan baru bisa disimpan setelah berwarna hijau.</div>
            @error('website') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="logo">Logo</label>
            @if ($logoUrl)
                <div style="margin-bottom:12px;">
                    <img src="{{ $logoUrl }}" alt="Logo sekolah" style="max-height:90px;max-width:200px;border-radius:12px;border:1px solid #DCE6F3;padding:8px;background:#fff;">
                </div>
            @endif
            <input type="file" id="logo" name="logo" accept=".png,.jpg,.jpeg,.webp" class="form-control"
                   data-judul="{{ $logoUrl ? 'Ganti logo sekolah' : 'Pilih logo sekolah' }}"
                   data-info="PNG, JPG, atau WEBP · maksimal 2 MB" @required(! $logoUrl)>
            @if (! $logoUrl && ! empty($sekolah->logo))
                <div class="form-error" style="margin-bottom:10px;">
                    Logo yang tersimpan sebelumnya tidak ditemukan atau bukan gambar yang valid di server. Silakan unggah ulang.
                </div>
            @endif
            <div class="form-hint">
                @if ($logoUrl) Pilih file baru hanya kalau ingin mengganti logo di atas. @else Logo tampil di kop surat dan dokumen cetak. @endif
            </div>
            @error('logo') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid btn-ikon"><x-ikon name="check" :size="18" /> Simpan</button>
        </div>
    </form>
</section>

<script>
(function () {
    var input = document.getElementById('website');
    var skemaIn = document.getElementById('website_skema');
    var skemaLabel = document.getElementById('website-skema-label');
    var kotak = document.getElementById('cek-tautan');
    var teks = document.getElementById('cek-teks');
    var form = input.closest('form');
    var awal = input.value.trim();
    var status = awal ? 'ok' : 'kosong';   // alamat yang sudah tersimpan dianggap lolos sampai diubah
    var timer = null, ctrl = null;

    function tampil(kelas, pesan) {
        kotak.className = 'cek-tautan tampil ' + kelas;
        teks.textContent = pesan;
    }

    function bersih() {
        var v = input.value.trim();
        var m = /^(https?):\/\//i.exec(v);
        if (m) {
            skemaIn.value = skemaLabel.textContent = m[1].toLowerCase() + '://';
            input.value = v = v.replace(/^https?:\/\//i, '');
        }
        return v.replace(/^\/+/, '');
    }

    function periksa() {
        var v = bersih();
        if (ctrl) ctrl.abort();

        if (!v) { status = 'kosong'; kotak.className = 'cek-tautan'; return; }
        if (v === awal) { status = 'ok'; tampil('ok', 'Alamat tersimpan sebelumnya.'); return; }

        status = 'sedang';
        tampil('sedang', 'Mengecek apakah alamat ini ada di internet...');
        ctrl = window.AbortController ? new AbortController() : null;

        fetch(@json(route('admin.identitas-sekolah.cek-website')) + '?url=' + encodeURIComponent(v) + '&skema=' + encodeURIComponent(skemaIn.value),
              { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, signal: ctrl ? ctrl.signal : undefined })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (bersih() !== v) return;
                if (d.ok) {
                    status = 'ok';
                    if (d.url) { skemaIn.value = skemaLabel.textContent = /^http:/i.test(d.url) ? 'http://' : 'https://'; }
                    tampil('ok', 'Alamat dapat diakses. Siap disimpan.');
                } else {
                    status = 'gagal';
                    tampil('gagal', d.pesan || 'Alamat tidak bisa diakses.');
                }
            })
            .catch(function (e) {
                if (e && e.name === 'AbortError') return;
                status = 'gagal';
                tampil('gagal', 'Pengecekan gagal. Coba lagi sebentar.');
            });
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        status = bersih() ? 'sedang' : 'kosong';
        if (status === 'sedang') tampil('sedang', 'Menunggu Anda selesai mengetik...');
        else kotak.className = 'cek-tautan';
        timer = setTimeout(periksa, 700);
    });

    if (awal) tampil('ok', 'Alamat tersimpan sebelumnya.');

    form.addEventListener('submit', function (e) {
        bersih();
        if (!input.value.trim() || status === 'ok') return;
        e.preventDefault();
        Dialog.pesan(status === 'sedang'
            ? 'Alamat website masih dicek. Tunggu sampai berwarna hijau, ya.'
            : 'Alamat website belum bisa diakses, jadi belum bisa disimpan. Perbaiki alamatnya atau kosongkan kolom website.',
            { tipe: 'gagal' });
    });
})();
</script>
@endsection