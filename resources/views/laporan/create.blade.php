@extends('layouts.app')

@section('title', 'Buat Laporan')
@section('role', $peran)
@section('heading', 'Buat Laporan')
@section('subheading', 'Laporkan dugaan pelanggaran. Laporan akan diperiksa oleh Kesiswaan.')

@section('content')
<section class="section">
    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data" class="form-card" autocomplete="off">
        @csrf

        <div class="form-group" style="position:relative">
            <label for="siswa_label">Siswa yang dilaporkan</label>
            <input type="text" id="siswa_label" name="siswa_label" value="{{ old('siswa_label') }}"
                   class="form-control" placeholder="Ketik nama atau NIS siswa..."
                   data-url="{{ route('laporan.cariSiswa') }}" data-target="riwayat_kelas_siswa_id" data-min="2">
            <input type="hidden" id="riwayat_kelas_siswa_id" name="riwayat_kelas_siswa_id" value="{{ old('riwayat_kelas_siswa_id') }}">
            <div class="saran" style="display:none"></div>
            <div class="form-hint">Ketik minimal 2 huruf, lalu pilih dari daftar yang muncul. Kelas ditampilkan agar tidak tertukar.</div>
            @error('riwayat_kelas_siswa_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" style="position:relative">
            <label for="jenis_label">Jenis dugaan pelanggaran</label>
            <input type="text" id="jenis_label" name="jenis_label" value="{{ old('jenis_label') }}"
                   class="form-control" placeholder="Ketik jenis pelanggaran..."
                   data-url="{{ route('laporan.cariJenis') }}" data-target="jenis_pelanggaran_id" data-min="1">
            <input type="hidden" id="jenis_pelanggaran_id" name="jenis_pelanggaran_id" value="{{ old('jenis_pelanggaran_id') }}">
            <div class="saran" style="display:none"></div>
            @error('jenis_pelanggaran_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Waktu kejadian</label>
            <input type="text" class="form-control" value="{{ now()->translatedFormat('d F Y, H:i') }}" disabled>
            <div class="form-hint">Terisi otomatis saat laporan dikirim dan tidak dapat diubah.</div>
        </div>

        <div class="form-group">
            <label for="lokasi">Lokasi</label>
            @if ($peran === 'OSIS')
                <input type="text" id="lokasi" class="form-control" value="Gerbang Masuk" disabled>
            @else
                <input type="text" id="lokasi" class="form-control" value="Kelas" disabled style="margin-bottom:8px">
                <input type="text" name="kelas_lokasi" value="{{ old('kelas_lokasi') }}" list="daftar-kelas"
                       maxlength="50" class="form-control" placeholder="Ketik kelas, contoh: VII A" required>
                <datalist id="daftar-kelas">
                    @foreach ($kelasList as $k)
                        <option value="{{ $k }}">
                    @endforeach
                </datalist>
                @error('kelas_lokasi') <div class="form-error">{{ $message }}</div> @enderror
            @endif
        </div>

        <div class="form-group">
            <label>Bukti foto (wajib)</label>
            <input type="file" id="kamera" accept="image/*" capture="environment" style="display:none">
            <input type="file" id="bukti" name="bukti[]" multiple style="display:none">
            <div>
                <button type="button" id="btn-foto" class="btn-secondary">Ambil Foto</button>
            </div>
            <div id="pratinjau" style="display:flex;flex-wrap:wrap;gap:8px;margin-top:8px"></div>
            <div class="form-hint">Wajib mengambil foto langsung dengan kamera. Maksimal 5 foto.</div>
            @error('bukti') <div class="form-error">{{ $message }}</div> @enderror
            @error('bukti.*') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">Kirim Laporan</button>
            <a href="{{ route('laporan.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</section>

<style>
    .saran { position:absolute; left:0; right:0; z-index:20; background:#fff; border:1px solid #ccc;
             border-radius:6px; max-height:240px; overflow-y:auto; box-shadow:0 4px 12px rgba(0,0,0,.12); }
    .saran div { padding:10px 12px; cursor:pointer; color:#111; border-bottom:1px solid #eee; }
    .saran div:hover { background:#f2f2f2; }
</style>

<script>
(function () {
    // ---- Saran otomatis (siswa & jenis pelanggaran): hanya muncul saat mengetik ----
    document.querySelectorAll('input[data-url]').forEach(function (input) {
        const hidden = document.getElementById(input.dataset.target);
        const box    = input.parentElement.querySelector('.saran');
        const min    = parseInt(input.dataset.min || '1', 10);
        let timer = null, ctrl = null;

        input.addEventListener('input', function () {
            hidden.value = '';               // ketikan baru = pilihan lama dibatalkan
            clearTimeout(timer);
            timer = setTimeout(cari, 250);
        });
        document.addEventListener('click', function (e) {
            if (!input.parentElement.contains(e.target)) box.style.display = 'none';
        });

        async function cari() {
            const q = input.value.trim();
            if (q.length < min) { box.style.display = 'none'; return; }
            if (ctrl) ctrl.abort();
            ctrl = new AbortController();
            try {
                const res = await fetch(input.dataset.url + '?q=' + encodeURIComponent(q),
                    { signal: ctrl.signal, headers: { 'Accept': 'application/json' } });
                if (!res.ok) { box.style.display = 'none'; return; }
                const data = await res.json();
                if (!Array.isArray(data)) { box.style.display = 'none'; return; }

                box.innerHTML = '';
                if (!data.length) {
                    const kosong = document.createElement('div');
                    kosong.textContent = 'Tidak ditemukan';
                    kosong.style.color = '#888';
                    box.appendChild(kosong);
                } else {
                    data.forEach(function (d) {
                        const row = document.createElement('div');
                        row.textContent = d.label;
                        row.addEventListener('click', function () {
                            input.value  = d.label;
                            hidden.value = d.id;
                            box.style.display = 'none';
                        });
                        box.appendChild(row);
                    });
                }
                box.style.display = 'block';
            } catch (e) { if (e.name !== 'AbortError') console.error(e); }
        }
    });

    // ---- Kamera: kumpulkan foto satu per satu ----
    const kamera = document.getElementById('kamera');
    const bukti  = document.getElementById('bukti');
    const btn    = document.getElementById('btn-foto');
    const prev   = document.getElementById('pratinjau');
    const dt     = new DataTransfer();
    const MAKS   = 5;

    btn.addEventListener('click', function () {
        if (dt.items.length >= MAKS) { alert('Maksimal ' + MAKS + ' foto.'); return; }
        kamera.click();
    });

    kamera.addEventListener('change', function () {
        Array.from(kamera.files).forEach(function (f) {
            if (dt.items.length < MAKS) dt.items.add(f);
        });
        kamera.value = '';
        bukti.files = dt.files;
        gambar();
    });

    function gambar() {
        prev.innerHTML = '';
        Array.from(dt.files).forEach(function (f, i) {
            const wrap = document.createElement('div');
            wrap.style.cssText = 'position:relative;width:90px;height:90px';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(f);
            img.style.cssText = 'width:90px;height:90px;object-fit:cover;border-radius:6px;border:1px solid #ccc';
            const x = document.createElement('button');
            x.type = 'button';
            x.textContent = '\u00d7';
            x.style.cssText = 'position:absolute;top:-6px;right:-6px;width:24px;height:24px;border-radius:50%;border:0;background:#c0392b;color:#fff;cursor:pointer';
            x.addEventListener('click', function () {
                dt.items.remove(i);
                bukti.files = dt.files;
                gambar();
            });
            wrap.appendChild(img);
            wrap.appendChild(x);
            prev.appendChild(wrap);
        });
    }

    // ---- Cek sebelum kirim ----
    document.querySelector('form.form-card').addEventListener('submit', function (e) {
        if (!document.getElementById('riwayat_kelas_siswa_id').value) {
            e.preventDefault(); alert('Pilih siswa dari daftar saran.'); return;
        }
        if (!document.getElementById('jenis_pelanggaran_id').value) {
            e.preventDefault(); alert('Pilih jenis pelanggaran dari daftar saran.'); return;
        }
        if (dt.files.length < 1) {
            e.preventDefault(); alert('Foto bukti wajib diambil.');
        }
    });
})();
</script>
@endsection