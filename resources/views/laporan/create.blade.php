@extends('layouts.app')

@section('title', 'Form Laporan')
@section('role', $peran)
@section('heading', 'Form Laporan Pelanggaran')
@section('subheading', 'Isi data di bawah, ambil foto bukti, lalu kirim. Poin siswa langsung tercatat.')

@section('content')
<section class="section lap-wrap">

    {{-- KARTU PEMBUKA: siapa pelapor & di mana --}}
    <div class="lap-intro">
        <div class="lap-intro-ikon"><x-ikon name="file" :size="26" /></div>
        <div class="lap-intro-teks">
            <h2>Laporkan dugaan pelanggaran</h2>
            <p>Cukup empat langkah: pilih siswa, pilih pelanggaran, cek lokasi, lalu ambil foto bukti.</p>
        </div>
        <div class="lap-chips">
            <span class="lap-chip"><x-ikon name="user" :size="15" /> {{ auth()->user()->name }}</span>
            <span class="lap-chip lap-chip-soft"><x-ikon name="shield" :size="15" /> {{ $peran }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data"
          class="form-card lap-form" autocomplete="off" id="formLaporan" novalidate>
        @csrf

        {{-- LANGKAH 1: SISWA --}}
        <div class="lap-step">
            <span class="lap-no">1</span>
            <div>
                <h3>Siswa yang dilaporkan</h3>
                <p>Cari berdasarkan nama atau NIS.</p>
            </div>
        </div>

        <div class="form-group lap-cari" style="position:relative">
            <label for="siswa_label" class="wajib">Nama atau NIS siswa</label>
            <div class="lap-input-ikon">
                <x-ikon name="search" :size="18" />
                <input type="text" id="siswa_label" name="siswa_label" value="{{ old('siswa_label') }}"
                       class="form-control" placeholder="Ketik nama atau NIS siswa..."
                       data-url="{{ route('laporan.cariSiswa') }}" data-target="riwayat_kelas_siswa_id" data-min="2"
                       role="combobox" aria-autocomplete="list" aria-expanded="false">
                <span class="lap-ok" aria-hidden="true"><x-ikon name="check" :size="20" /></span>
            </div>
            <input type="hidden" id="riwayat_kelas_siswa_id" name="riwayat_kelas_siswa_id" value="{{ old('riwayat_kelas_siswa_id') }}">
            <div class="saran" style="display:none" role="listbox"></div>
            <div class="form-hint">Ketik minimal 2 huruf, lalu pilih dari daftar. Kelas ikut ditampilkan agar tidak tertukar.</div>
            <div class="form-error" data-error-klien="riwayat_kelas_siswa_id" hidden></div>
            @error('riwayat_kelas_siswa_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        {{-- LANGKAH 2: PELANGGARAN --}}
        <div class="lap-step">
            <span class="lap-no">2</span>
            <div>
                <h3>Jenis pelanggaran</h3>
                <p>Cari dengan kode atau nama pelanggaran.</p>
            </div>
        </div>

        <div class="form-group lap-cari" style="position:relative">
            <label for="jenis_label" class="wajib">Jenis dugaan pelanggaran</label>
            <div class="lap-input-ikon">
                <x-ikon name="gavel" :size="18" />
                <input type="text" id="jenis_label" name="jenis_label" value="{{ old('jenis_label') }}"
                       class="form-control" placeholder="Ketik kode atau nama pelanggaran..."
                       data-url="{{ route('laporan.cariJenis') }}" data-target="jenis_pelanggaran_id" data-min="1"
                       role="combobox" aria-autocomplete="list" aria-expanded="false">
                <span class="lap-ok" aria-hidden="true"><x-ikon name="check" :size="20" /></span>
            </div>
            <input type="hidden" id="jenis_pelanggaran_id" name="jenis_pelanggaran_id" value="{{ old('jenis_pelanggaran_id') }}">
            <div class="saran" style="display:none" role="listbox"></div>
            <div class="form-error" data-error-klien="jenis_pelanggaran_id" hidden></div>
            @error('jenis_pelanggaran_id') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        {{-- LANGKAH 3: WAKTU & LOKASI --}}
        <div class="lap-step">
            <span class="lap-no">3</span>
            <div>
                <h3>Waktu dan lokasi</h3>
                <p>Terisi otomatis dan tidak dapat diubah{{ $peran === 'Guru Mata Pelajaran' ? ', kecuali kelas.' : '.' }}</p>
            </div>
        </div>

        <div class="lap-grid">
            <div class="form-group">
                <label for="waktu">Waktu kejadian</label>
                <div class="lap-input-ikon">
                    <x-ikon name="clock" :size="18" />
                    <input type="text" id="waktu" class="form-control" value="{{ now()->translatedFormat('d F Y, H:i') }}" disabled>
                </div>
                <div class="form-hint">Memakai waktu saat laporan dikirim.</div>
            </div>

            <div class="form-group">
                @if ($peran === 'OSIS')
                    <label for="lokasi">Lokasi</label>
                    <div class="lap-input-ikon">
                        <x-ikon name="school" :size="18" />
                        <input type="text" id="lokasi" class="form-control" value="Gerbang Masuk" disabled>
                    </div>
                    <div class="form-hint">Lokasi pelaporan OSIS.</div>
                @else
                    <label for="kelas_lokasi" class="wajib">Kelas tempat kejadian</label>
                    <div class="lap-awalan">
                        <span>Kelas</span>
                        <input type="text" id="kelas_lokasi" name="kelas_lokasi" value="{{ old('kelas_lokasi') }}"
                               list="daftar-kelas" maxlength="50" class="form-control"
                               placeholder="Contoh: VII A" required>
                    </div>
                    <datalist id="daftar-kelas">
                        @foreach ($kelasList as $k)
                            <option value="{{ $k }}">
                        @endforeach
                    </datalist>
                    <div class="form-hint">Ketik atau pilih kelas dari daftar.</div>
                    <div class="form-error" data-error-klien="kelas_lokasi" hidden></div>
                    @error('kelas_lokasi') <div class="form-error">{{ $message }}</div> @enderror
                @endif
            </div>
        </div>

        {{-- LANGKAH 4: BUKTI FOTO --}}
        <div class="lap-step">
            <span class="lap-no">4</span>
            <div>
                <h3>Bukti foto</h3>
                <p>Wajib. Foto diambil langsung dari kamera.</p>
            </div>
        </div>

        <div class="form-group">
            {{-- Cadangan bila kamera langsung tidak tersedia (izin ditolak / bukan HTTPS) --}}
            <input type="file" id="kamera" accept="image/*" capture="environment" style="display:none">
            <input type="file" id="bukti" name="bukti[]" multiple style="display:none">

            <button type="button" id="btn-foto" class="lap-ambil">
                <span class="lap-ambil-ikon"><x-ikon name="camera" :size="26" /></span>
                <span class="lap-ambil-teks">
                    <strong>Ambil Foto Bukti</strong>
                    <small>JPG atau PNG, maksimal 5 foto</small>
                </span>
                <span class="lap-hitung" id="hitungFoto">0 / 5</span>
            </button>

            <div id="pratinjau" class="pratinjau-foto"></div>

            <div class="form-error" data-error-klien="bukti" hidden></div>
            @error('bukti') <div class="form-error">{{ $message }}</div> @enderror
            @error('bukti.*') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid btn-ikon" id="btnKirim">
                <x-ikon name="send" :size="18" /> <span>Kirim Laporan</span>
            </button>
        </div>
    </form>
</section>

{{-- MODAL KAMERA --}}
<div class="kamera-modal" id="kameraModal" hidden>
    <div class="kamera-backdrop" data-kamera-tutup></div>
    <div class="kamera-dialog" role="dialog" aria-modal="true" aria-label="Ambil foto bukti">
        <div class="kamera-header">
            <strong>Ambil Foto Bukti</strong>
            <button type="button" class="kamera-x" data-kamera-tutup aria-label="Tutup">&times;</button>
        </div>
        <div class="kamera-layar">
            <video id="kameraVideo" autoplay playsinline muted></video>
            <div class="kamera-status" id="kameraStatus">Menyalakan kamera...</div>
        </div>
        <div class="kamera-aksi">
            <button type="button" class="btn-secondary" data-kamera-tutup>Selesai</button>
            <button type="button" class="btn-solid btn-ikon" id="kameraJepret" disabled>
                <x-ikon name="camera" :size="18" /> Ambil Foto
            </button>
        </div>
    </div>
</div>

<style>
    .lap-wrap { max-width: 860px; }

    /* ---------- kartu pembuka ---------- */
    .lap-intro {
        display: flex; flex-wrap: wrap; align-items: center; gap: 16px;
        margin-bottom: 18px; padding: 20px 24px;
        border: 1px solid #D7E3F6; border-radius: 20px;
        background: linear-gradient(120deg, #F5F9FF, #EAF1FC);
    }
    .lap-intro-ikon {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 54px; height: 54px; border-radius: 16px;
        background: linear-gradient(135deg, #315FAD, #5C8DE0); color: #fff;
        box-shadow: 0 8px 18px rgba(49, 95, 173, .28);
    }
    .lap-intro-teks { flex: 1 1 260px; min-width: 0; }
    .lap-intro-teks h2 { margin: 0 0 4px; color: #19365E; font-size: 18px; font-weight: 750; }
    .lap-intro-teks p { margin: 0; color: #5B6E88; font-size: 13.5px; line-height: 1.6; }
    .lap-chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .lap-chip {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 13px; border-radius: 999px;
        background: #fff; border: 1px solid #D5E0F0; color: #19365E;
        font-size: 12.5px; font-weight: 650;
    }
    .lap-chip-soft { background: #E6EEFB; border-color: #C9D9F2; color: #315FAD; }

    /* ---------- judul langkah ---------- */
    .lap-form .lap-step {
        display: flex; align-items: center; gap: 14px;
        margin: 6px 0 16px; padding-top: 4px;
    }
    .lap-form .lap-step:not(:first-of-type) {
        margin-top: 34px; padding-top: 28px; border-top: 1px dashed #DCE6F5;
    }
    .lap-no {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 32px; height: 32px; border-radius: 50%;
        background: #315FAD; color: #fff; font-size: 14px; font-weight: 750;
        box-shadow: 0 0 0 5px rgba(49, 95, 173, .12);
    }
    .lap-step h3 { margin: 0; color: #19365E; font-size: 15.5px; font-weight: 750; }
    .lap-step p { margin: 2px 0 0; color: #7A8AA0; font-size: 12.5px; }

    /* ---------- input berikon ---------- */
    .lap-input-ikon { position: relative; }
    .lap-input-ikon > .ikon:first-child {
        position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
        color: #7C93B8; pointer-events: none;
    }
    .lap-input-ikon .form-control { padding-left: 46px; }
    .lap-cari .lap-input-ikon .form-control { padding-right: 46px; }
    .lap-ok {
        position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
        display: none; color: #1E9E6A;
    }
    .lap-cari.terpilih .lap-ok { display: inline-flex; }
    .lap-cari.terpilih .form-control { border-color: #7CCBA6; background-color: #F3FBF7; }

    .lap-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 22px; }
    @media (max-width: 640px) { .lap-grid { grid-template-columns: 1fr; } }

    .lap-awalan { display: flex; align-items: stretch; }
    .lap-awalan > span {
        display: flex; align-items: center; padding: 0 16px;
        border: 1.5px solid #D5E0F0; border-right: 0; border-radius: 14px 0 0 14px;
        background: #EAF1FC; color: #315FAD; font-size: 13.5px; font-weight: 700;
    }
    .lap-awalan .form-control { border-radius: 0 14px 14px 0 !important; }

    /* ---------- daftar saran ---------- */
    .saran {
        position: absolute; left: 0; right: 0; z-index: 30; margin-top: 6px;
        max-height: 260px; overflow-y: auto;
        background: #fff; border: 1px solid #D5E0F0; border-radius: 14px;
        box-shadow: 0 16px 36px rgba(25, 54, 94, .16);
    }
    .saran div {
        padding: 12px 16px; cursor: pointer; color: #19365E; font-size: 14px; line-height: 1.45;
        border-bottom: 1px solid #EEF2F9;
    }
    .saran div:last-child { border-bottom: 0; }
    .saran div:hover, .saran div.aktif { background: #EDF3FD; }
    .saran div.kosong { color: #8A97AB; cursor: default; }
    .saran div.kosong:hover { background: transparent; }

    /* ---------- tombol ambil foto ---------- */
    .lap-ambil {
        display: flex; align-items: center; gap: 16px; width: 100%;
        padding: 18px 20px; border: 2px dashed #A9C0E6; border-radius: 18px;
        background: #F5F9FF; color: #19365E; font: inherit; text-align: left; cursor: pointer;
        transition: border-color .15s ease, background .15s ease, transform .15s ease;
    }
    .lap-ambil:hover { border-color: #4778C5; background: #EDF4FF; }
    .lap-ambil:active { transform: scale(.995); }
    .lap-ambil:disabled { opacity: .55; cursor: not-allowed; transform: none; }
    .lap-ambil-ikon {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 52px; height: 52px; border-radius: 15px; background: #315FAD; color: #fff;
    }
    .lap-ambil-teks { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 2px; }
    .lap-ambil-teks strong { font-size: 15px; font-weight: 750; }
    .lap-ambil-teks small { color: #6B7F9B; font-size: 12.5px; }
    .lap-hitung {
        padding: 6px 12px; border-radius: 999px; background: #fff; border: 1px solid #C9D9F2;
        color: #315FAD; font-size: 12.5px; font-weight: 750; white-space: nowrap;
    }

    .pratinjau-foto { display: grid; grid-template-columns: repeat(auto-fill, minmax(104px, 1fr)); gap: 12px; margin-top: 14px; }
    .pratinjau-foto:empty { display: none; }
    .foto-item { position: relative; aspect-ratio: 1; }
    .foto-item img {
        width: 100%; height: 100%; object-fit: cover; display: block;
        border-radius: 14px; border: 1px solid #D5E0F0; box-shadow: 0 4px 10px rgba(25, 54, 94, .08);
    }
    .foto-item button {
        position: absolute; top: -8px; right: -8px; width: 26px; height: 26px;
        border: 2px solid #fff; border-radius: 50%; background: #D6483B; color: #fff;
        font-size: 16px; line-height: 1; cursor: pointer; box-shadow: 0 3px 8px rgba(0, 0, 0, .2);
    }
    .foto-item button:hover { background: #B83A2F; }

    .btn-ikon { display: inline-flex; align-items: center; gap: 8px; }
    .lap-form .form-actions .btn-solid { min-width: 190px; justify-content: center; }
    .lap-form .form-actions .btn-solid:disabled { opacity: .7; cursor: wait; }
    @media (max-width: 640px) { .lap-form .form-actions .btn-solid { width: 100%; } }

    .form-error[hidden] { display: none; }

    /* ---------- modal kamera ---------- */
    .kamera-modal { position: fixed; inset: 0; z-index: 99998; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .kamera-modal[hidden] { display: none; }
    .kamera-backdrop { position: absolute; inset: 0; background: rgba(12, 27, 48, .65); backdrop-filter: blur(3px); }
    .kamera-dialog {
        position: relative; width: 100%; max-width: 640px; background: #fff; border-radius: 20px; overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 35, 65, .3);
    }
    .kamera-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; border-bottom: 1px solid #E5EBF3; color: #19365E; }
    .kamera-x { border: 0; background: none; font-size: 26px; line-height: 1; cursor: pointer; color: #718096; }
    .kamera-layar { position: relative; background: #0C1B30; aspect-ratio: 4 / 3; }
    .kamera-layar video { width: 100%; height: 100%; object-fit: cover; display: block; }
    .kamera-status { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; padding: 20px; color: #fff; text-align: center; font-size: 14px; }
    .kamera-status[hidden] { display: none; }
    .kamera-aksi { display: flex; justify-content: flex-end; gap: 10px; padding: 14px 18px; }
</style>

<script>
(function () {
    const form = document.getElementById('formLaporan');

    // ---- tampil / sembunyikan pesan error dari browser ----
    function errorKlien(nama, pesan) {
        const el = form.querySelector('[data-error-klien="' + nama + '"]');
        if (!el) return;
        if (pesan) { el.textContent = pesan; el.hidden = false; }
        else       { el.textContent = '';    el.hidden = true; }
    }

    // ---- Saran otomatis (siswa & jenis pelanggaran): hanya muncul saat mengetik ----
    document.querySelectorAll('input[data-url]').forEach(function (input) {
        const hidden = document.getElementById(input.dataset.target);
        const group  = input.closest('.lap-cari');
        const box    = group.querySelector('.saran');
        const min    = parseInt(input.dataset.min || '1', 10);
        let timer = null, ctrl = null, idx = -1;

        function tandai() { group.classList.toggle('terpilih', hidden.value !== ''); }
        function tutup()  { box.style.display = 'none'; input.setAttribute('aria-expanded', 'false'); idx = -1; }
        tandai();

        input.addEventListener('input', function () {
            hidden.value = '';               // ketikan baru = pilihan lama dibatalkan
            tandai();
            clearTimeout(timer);
            timer = setTimeout(cari, 250);
        });

        // Navigasi papan ketik: panah atas/bawah, Enter memilih, Esc menutup
        input.addEventListener('keydown', function (e) {
            const rows = Array.from(box.querySelectorAll('div[data-id]'));
            if (e.key === 'Enter') {
                e.preventDefault();               // Enter tidak boleh mengirim form
                if (idx >= 0 && rows[idx]) rows[idx].click();
                return;
            }
            if (!rows.length || box.style.display === 'none') return;
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                idx = e.key === 'ArrowDown' ? (idx + 1) % rows.length : (idx - 1 + rows.length) % rows.length;
                rows.forEach(function (r, i) { r.classList.toggle('aktif', i === idx); });
                rows[idx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Escape') {
                tutup();
            }
        });

        document.addEventListener('click', function (e) {
            if (!group.contains(e.target)) tutup();
        });

        async function cari() {
            const q = input.value.trim();
            if (q.length < min) { tutup(); return; }
            if (ctrl) ctrl.abort();
            ctrl = new AbortController();
            try {
                const res = await fetch(input.dataset.url + '?q=' + encodeURIComponent(q),
                    { signal: ctrl.signal, headers: { 'Accept': 'application/json' } });
                if (!res.ok) { tutup(); return; }
                const data = await res.json();
                if (!Array.isArray(data)) { tutup(); return; }

                box.innerHTML = '';
                idx = -1;
                if (!data.length) {
                    const kosong = document.createElement('div');
                    kosong.className = 'kosong';
                    kosong.textContent = 'Tidak ditemukan';
                    box.appendChild(kosong);
                } else {
                    data.forEach(function (d) {
                        const row = document.createElement('div');
                        row.dataset.id = d.id;
                        row.setAttribute('role', 'option');
                        row.textContent = d.label;
                        row.addEventListener('click', function () {
                            input.value  = d.label;
                            hidden.value = d.id;
                            tandai();
                            errorKlien(input.dataset.target, '');
                            tutup();
                        });
                        box.appendChild(row);
                    });
                }
                box.style.display = 'block';
                input.setAttribute('aria-expanded', 'true');
            } catch (e) { if (e.name !== 'AbortError') console.error(e); }
        }
    });

    // ---- Kamera: langsung buka kamera (webcam laptop / kamera HP), kumpulkan foto satu per satu ----
    const kamera = document.getElementById('kamera');   // cadangan: pemilih file dengan capture
    const bukti  = document.getElementById('bukti');
    const btn    = document.getElementById('btn-foto');
    const prev   = document.getElementById('pratinjau');
    const hitung = document.getElementById('hitungFoto');
    const modal  = document.getElementById('kameraModal');
    const video  = document.getElementById('kameraVideo');
    const status = document.getElementById('kameraStatus');
    const jepret = document.getElementById('kameraJepret');
    const dt     = new DataTransfer();
    const MAKS   = 5;
    let stream   = null;
    let urls     = [];

    function tambahFile(f) {
        if (dt.items.length >= MAKS) return;
        dt.items.add(f);
        bukti.files = dt.files;
        errorKlien('bukti', '');
        gambar();
    }

    function matikanKamera() {
        if (stream) { stream.getTracks().forEach(function (t) { t.stop(); }); stream = null; }
        video.srcObject = null;
        modal.hidden = true;
        document.body.style.overflow = '';
    }

    function pakaiPemilihFile() {
        // Cadangan: dipakai bila kamera langsung tidak bisa dibuka.
        kamera.click();
    }

    async function bukaKamera() {
        if (dt.items.length >= MAKS) { errorKlien('bukti', 'Maksimal ' + MAKS + ' foto.'); return; }

        // getUserMedia hanya tersedia di HTTPS atau localhost.
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            pakaiPemilihFile();
            return;
        }

        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        status.hidden = false;
        status.textContent = 'Menyalakan kamera...';
        jepret.disabled = true;

        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' }, width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false
            });
            video.srcObject = stream;
            await video.play();
            status.hidden = true;
            jepret.disabled = false;
        } catch (e) {
            matikanKamera();
            if (e && (e.name === 'NotAllowedError' || e.name === 'SecurityError')) {
                alert('Izin kamera ditolak. Izinkan kamera pada browser, atau pilih foto lewat jendela berikut.');
            }
            pakaiPemilihFile();
        }
    }

    btn.addEventListener('click', bukaKamera);

    jepret.addEventListener('click', function () {
        if (!video.videoWidth) return;
        const canvas = document.createElement('canvas');
        canvas.width  = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        canvas.toBlob(function (blob) {
            if (!blob) return;
            const nama = 'bukti-' + Date.now() + '.jpg';
            tambahFile(new File([blob], nama, { type: 'image/jpeg' }));
            if (dt.items.length >= MAKS) matikanKamera();
        }, 'image/jpeg', 0.85);
    });

    modal.querySelectorAll('[data-kamera-tutup]').forEach(function (el) {
        el.addEventListener('click', matikanKamera);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) matikanKamera();
    });
    window.addEventListener('pagehide', matikanKamera);

    // Cadangan: foto dari pemilih file (HP tanpa HTTPS, atau izin kamera ditolak)
    kamera.addEventListener('change', function () {
        Array.from(kamera.files).forEach(function (f) { tambahFile(f); });
        kamera.value = '';
    });

    function gambar() {
        urls.forEach(function (u) { URL.revokeObjectURL(u); });
        urls = [];
        prev.innerHTML = '';

        Array.from(dt.files).forEach(function (f, i) {
            const wrap = document.createElement('div');
            wrap.className = 'foto-item';

            const img = document.createElement('img');
            const u = URL.createObjectURL(f);
            urls.push(u);
            img.src = u;
            img.alt = 'Foto bukti ' + (i + 1);

            const x = document.createElement('button');
            x.type = 'button';
            x.textContent = '\u00d7';
            x.setAttribute('aria-label', 'Hapus foto ' + (i + 1));
            x.addEventListener('click', function () {
                dt.items.remove(i);
                bukti.files = dt.files;
                gambar();
            });

            wrap.appendChild(img);
            wrap.appendChild(x);
            prev.appendChild(wrap);
        });

        hitung.textContent = dt.files.length + ' / ' + MAKS;
        btn.disabled = dt.files.length >= MAKS;
    }
    gambar();

    // ---- Cek sebelum kirim ----
    form.addEventListener('submit', function (e) {
        let pertama = null;
        function salah(nama, pesan) {
            errorKlien(nama, pesan);
            if (!pertama) pertama = form.querySelector('[data-error-klien="' + nama + '"]');
        }

        errorKlien('riwayat_kelas_siswa_id', '');
        errorKlien('jenis_pelanggaran_id', '');
        errorKlien('kelas_lokasi', '');
        errorKlien('bukti', '');

        if (!document.getElementById('riwayat_kelas_siswa_id').value) {
            salah('riwayat_kelas_siswa_id', 'Ketik nama siswa, lalu pilih dari daftar saran.');
        }
        if (!document.getElementById('jenis_pelanggaran_id').value) {
            salah('jenis_pelanggaran_id', 'Ketik jenis pelanggaran, lalu pilih dari daftar saran.');
        }
        const kelas = document.getElementById('kelas_lokasi');
        if (kelas && !kelas.value.trim()) {
            salah('kelas_lokasi', 'Ketik kelas tempat kejadian.');
        }
        if (dt.files.length < 1) {
            salah('bukti', 'Foto bukti wajib diambil.');
        }

        if (pertama) {
            e.preventDefault();
            pertama.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // Cegah kirim dobel
        const kirim = document.getElementById('btnKirim');
        kirim.disabled = true;
        kirim.querySelector('span').textContent = 'Mengirim...';
    });

    // Tombol "kembali" di browser: pulihkan tombol kirim
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            const kirim = document.getElementById('btnKirim');
            kirim.disabled = false;
            kirim.querySelector('span').textContent = 'Kirim Laporan';
        }
    });
})();
</script>
@endsection