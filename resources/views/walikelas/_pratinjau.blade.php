{{-- Modal pratinjau satu pelanggaran. Tombol pemicu: <button data-wk-pratinjau data-detail="{json}"> --}}
<div class="wk-modal" id="wkModal" hidden>
    <div class="wk-modal-latar" data-wk-tutup></div>
    <div class="wk-modal-kotak" role="dialog" aria-modal="true" aria-labelledby="wkModalJudul">
        <div class="wk-modal-kepala">
            <div>
                <small>Pratinjau pelanggaran</small>
                <h3 id="wkModalJudul"></h3>
            </div>
            <button type="button" class="wk-modal-x" data-wk-tutup aria-label="Tutup">&times;</button>
        </div>

        <div class="wk-modal-isi">
            <dl>
                <div><dt>Siswa</dt><dd data-wk="siswa"></dd></div>
                <div><dt>Kelas</dt><dd data-wk="kelas"></dd></div>
                <div><dt>Waktu kejadian</dt><dd data-wk="waktu"></dd></div>
                <div><dt>Lokasi</dt><dd data-wk="lokasi"></dd></div>
                <div><dt>Kategori</dt><dd data-wk="kategori"></dd></div>
                <div><dt>Tingkat</dt><dd data-wk="tingkat"></dd></div>
                <div><dt>Poin</dt><dd data-wk="poin"></dd></div>
                <div><dt>Periode</dt><dd data-wk="periode"></dd></div>
                <div class="lebar"><dt>Dilaporkan oleh</dt><dd data-wk="pelapor"></dd></div>
                <div class="lebar"><dt>Keterangan</dt><dd data-wk="catatan"></dd></div>
            </dl>
        </div>

        <div class="wk-modal-aksi">
            <a href="#" class="wk-btn-lihat" id="wkModalProfil" hidden>Lihat profil siswa</a>
            <button type="button" class="btn-solid" data-wk-tutup>Tutup</button>
        </div>
    </div>
</div>

<script>
(function () {
    if (window.__wkPratinjau) return;
    window.__wkPratinjau = true;

    const modal  = document.getElementById('wkModal');
    const judul  = document.getElementById('wkModalJudul');
    const profil = document.getElementById('wkModalProfil');
    let fokusAwal = null;

    function buka(d) {
        judul.textContent = (d.kode ? d.kode + ' - ' : '') + d.nama;
        modal.querySelectorAll('[data-wk]').forEach(function (el) {
            const k = el.getAttribute('data-wk');
            el.textContent = k === 'poin' ? '+' + d[k] + ' poin' : (d[k] ?? '-');
        });
        if (d.profil) { profil.href = d.profil; profil.hidden = false; } else { profil.hidden = true; }
        fokusAwal = document.activeElement;
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function tutup() {
        modal.hidden = true;
        document.body.style.overflow = '';
        if (fokusAwal) fokusAwal.focus();
    }

    // Delegasi klik: tetap jalan walau isi daftar diganti oleh pencarian langsung
    document.addEventListener('click', function (e) {
        const tombol = e.target.closest('[data-wk-pratinjau]');
        if (tombol) {
            try { buka(JSON.parse(tombol.getAttribute('data-detail'))); } catch (err) { console.error(err); }
            return;
        }
        if (e.target.closest('[data-wk-tutup]')) tutup();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) tutup();
    });
})();
</script>