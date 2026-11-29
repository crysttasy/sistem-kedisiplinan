/* =========================================================
   UI global: dialog konfirmasi & pesan yang cantik,
   pengganti alert(), pemilih file bergaya dropzone,
   dan tanda wajib isi. Dipakai semua halaman lewat layout.
   ========================================================= */
(function () {
    'use strict';

    var IKON = {
        hapus: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>',
        tanya: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7"/><path d="M12 17h.01"/></svg>',
        info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg>',
        gagal: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/></svg>',
        file: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m0 0-4 4m4-4 4 4"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>'
    };

    function el(tag, cls, html) {
        var e = document.createElement(tag);
        if (cls) e.className = cls;
        if (html != null) e.innerHTML = html;
        return e;
    }

    function esc(t) {
        return String(t).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    /* ------------------------------------------------------- dialog */
    var aktif = null;

    function tutup(hasil) {
        if (!aktif) return;
        var a = aktif; aktif = null;
        a.root.classList.add('ui-keluar');
        document.removeEventListener('keydown', a.key, true);
        setTimeout(function () {
            if (a.root.parentNode) a.root.parentNode.removeChild(a.root);
            document.body.classList.remove('ui-kunci');
            if (a.balik && a.balik.focus) { try { a.balik.focus(); } catch (e) {} }
            a.selesai(hasil);
        }, 160);
    }

    function buka(o) {
        if (aktif) tutup(false);

        var root = el('div', 'ui-dialog-latar');
        var kartu = el('div', 'ui-dialog ui-' + o.tipe);
        kartu.setAttribute('role', 'alertdialog');
        kartu.setAttribute('aria-modal', 'true');

        kartu.appendChild(el('div', 'ui-dialog-ikon', '<span>' + IKON[o.ikon] + '</span>'));
        kartu.appendChild(el('h3', 'ui-dialog-judul', esc(o.judul)));
        kartu.appendChild(el('p', 'ui-dialog-isi', esc(o.isi)));

        var aksi = el('div', 'ui-dialog-aksi');
        var batal = null;
        if (o.batal) {
            batal = el('button', 'ui-btn ui-btn-batal', esc(o.batal));
            batal.type = 'button';
            batal.addEventListener('click', function () { tutup(false); });
            aksi.appendChild(batal);
        }
        var ok = el('button', 'ui-btn ui-btn-ok' + (o.tipe === 'bahaya' ? ' ui-btn-bahaya' : ''), esc(o.ok));
        ok.type = 'button';
        ok.addEventListener('click', function () { tutup(true); });
        aksi.appendChild(ok);
        kartu.appendChild(aksi);

        root.appendChild(kartu);
        root.addEventListener('mousedown', function (e) { if (e.target === root && o.batal) tutup(false); });

        var onKey = function (e) {
            if (e.key === 'Escape') { e.preventDefault(); tutup(false); }
            if (e.key === 'Tab') {
                var f = kartu.querySelectorAll('button');
                if (!f.length) return;
                var awal = f[0], akhir = f[f.length - 1];
                if (e.shiftKey && document.activeElement === awal) { e.preventDefault(); akhir.focus(); }
                else if (!e.shiftKey && document.activeElement === akhir) { e.preventDefault(); awal.focus(); }
            }
        };
        document.addEventListener('keydown', onKey, true);

        var balik = document.activeElement;
        document.body.appendChild(root);
        document.body.classList.add('ui-kunci');
        (batal || ok).focus();

        return new Promise(function (selesai) {
            aktif = { root: root, key: onKey, balik: balik, selesai: selesai };
        });
    }

    var Dialog = {
        konfirmasi: function (pesan, opsi) {
            opsi = opsi || {};
            var hapus = /^\s*(hapus|buang|batalkan|koreksi)/i.test(pesan);
            return buka({
                tipe: opsi.bahaya === undefined ? (hapus ? 'bahaya' : 'tanya') : (opsi.bahaya ? 'bahaya' : 'tanya'),
                ikon: hapus ? 'hapus' : 'tanya',
                judul: opsi.judul || (hapus ? 'Yakin mau dihapus?' : 'Tunggu sebentar ya'),
                isi: pesan + (hapus ? '' : ''),
                ok: opsi.ok || (hapus ? 'Ya, lanjutkan' : 'Ya, lanjut'),
                batal: opsi.batal || 'Batal dulu'
            });
        },
        pesan: function (teks, opsi) {
            opsi = opsi || {};
            var gagal = opsi.tipe === 'gagal';
            return buka({
                tipe: gagal ? 'bahaya' : 'info',
                ikon: gagal ? 'gagal' : 'info',
                judul: opsi.judul || (gagal ? 'Ups, ada yang kurang' : 'Info untukmu'),
                isi: teks,
                ok: opsi.ok || 'Oke, mengerti',
                batal: null
            });
        }
    };
    window.Dialog = Dialog;

    // alert() bawaan browser diganti dialog cantik (tidak memblokir, sehingga kode lama tetap jalan).
    window.alert = function (teks) { Dialog.pesan(String(teks)); };

    /* ------------------------------------------------------- konfirmasi otomatis untuk form lama */
    function ambilPesan(attr) {
        var m = /confirm\(\s*(['"])([\s\S]*?)\1\s*\)/.exec(attr || '');
        return m ? m[2].replace(/\\'/g, "'").replace(/\\"/g, '"') : null;
    }

    function siapkanKonfirmasi() {
        document.querySelectorAll('form[onsubmit*="confirm("]').forEach(function (f) {
            var p = ambilPesan(f.getAttribute('onsubmit'));
            if (p) { f.dataset.konfirmasi = p; f.removeAttribute('onsubmit'); }
        });
        document.querySelectorAll('[onclick*="confirm("]').forEach(function (b) {
            var p = ambilPesan(b.getAttribute('onclick'));
            if (p) { b.dataset.konfirmasi = p; b.removeAttribute('onclick'); }
        });
    }

    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f || !f.dataset || !f.dataset.konfirmasi || f.dataset.sudahKonfirmasi) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        var pengirim = e.submitter || null;
        Dialog.konfirmasi(f.dataset.konfirmasi).then(function (ya) {
            if (!ya) return;
            f.dataset.sudahKonfirmasi = '1';
            if (f.requestSubmit) { f.requestSubmit(pengirim || undefined); } else { f.submit(); }
        });
    }, true);

    document.addEventListener('click', function (e) {
        var b = e.target.closest ? e.target.closest('[data-konfirmasi]') : null;
        if (!b || b.tagName === 'FORM' || b.dataset.sudahKonfirmasi) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        Dialog.konfirmasi(b.dataset.konfirmasi).then(function (ya) {
            if (!ya) return;
            b.dataset.sudahKonfirmasi = '1';
            b.click();
        });
    }, true);

    /* ------------------------------------------------------- pemilih file bergaya dropzone */
    function ukuran(b) {
        if (b < 1024) return b + ' B';
        if (b < 1048576) return (b / 1024).toFixed(0) + ' KB';
        return (b / 1048576).toFixed(1) + ' MB';
    }

    function percantikFile(input) {
        if (input.dataset.native !== undefined || input.dataset.berkas) return;
        var gaya = window.getComputedStyle(input);
        if (gaya.display === 'none' || input.hidden) return;
        input.dataset.berkas = '1';

        var kotak = el('div', 'berkas');
        var judul = input.dataset.judul || 'Pilih file atau tarik ke sini';
        kotak.innerHTML =
            '<div class="berkas-ikon">' + IKON.file + '</div>' +
            '<div class="berkas-teks"><strong class="berkas-judul">' + esc(judul) + '</strong>' +
            '<span class="berkas-info">' + esc(input.dataset.info || 'Klik di sini untuk memilih dari perangkat') + '</span></div>' +
            '<img class="berkas-pratinjau" alt="" hidden>' +
            '<button type="button" class="berkas-hapus" aria-label="Hapus pilihan" hidden>&times;</button>';

        input.parentNode.insertBefore(kotak, input);
        kotak.appendChild(input);
        input.classList.add('berkas-input');

        var j = kotak.querySelector('.berkas-judul');
        var inf = kotak.querySelector('.berkas-info');
        var img = kotak.querySelector('.berkas-pratinjau');
        var x = kotak.querySelector('.berkas-hapus');
        var infoAwal = inf.textContent, judulAwal = j.textContent, urlLama = null;

        function reset() {
            input.value = '';
            kotak.classList.remove('berkas-terisi');
            j.textContent = judulAwal; inf.textContent = infoAwal;
            img.hidden = true; x.hidden = true;
            if (urlLama) { URL.revokeObjectURL(urlLama); urlLama = null; }
        }

        input.addEventListener('change', function () {
            var fl = input.files && input.files[0];
            if (!fl) { reset(); return; }
            kotak.classList.add('berkas-terisi');
            j.textContent = fl.name;
            inf.textContent = ukuran(fl.size) + ' · siap diunggah';
            x.hidden = false;
            if (urlLama) URL.revokeObjectURL(urlLama);
            if (/^image\//.test(fl.type)) { urlLama = URL.createObjectURL(fl); img.src = urlLama; img.hidden = false; }
            else { img.hidden = true; }
        });
        x.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); reset(); });

        ['dragenter', 'dragover'].forEach(function (n) {
            kotak.addEventListener(n, function () { kotak.classList.add('berkas-tarik'); });
        });
        ['dragleave', 'drop'].forEach(function (n) {
            kotak.addEventListener(n, function () { kotak.classList.remove('berkas-tarik'); });
        });
    }

    /* ------------------------------------------------------- tanda wajib isi */
    function tandaiWajib() {
        document.querySelectorAll('.form-card .form-group').forEach(function (g) {
            if (g.querySelector('[required]')) {
                var l = g.querySelector(':scope > label, :scope > .label-judul');
                if (l) l.classList.add('wajib');
            }
        });
    }

    /* ------------------------------------------------------- data terkunci (sudah dipakai riwayat) */
    function terapkanKunci() {
        var k = window.KUNCI;
        if (!k) return;

        var form = null;
        document.querySelectorAll('form').forEach(function (f) {
            var m = f.querySelector('input[name="_method"]');
            if (!form && m && /^put$/i.test(m.value)) form = f;
        });
        if (!form) return;

        var banner = el('div', 'kunci-banner',
            '<span class="kunci-ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>' +
            '<div><strong>Isi data ini terkunci</strong><p>' + esc(k.pesan) + '</p>' +
            (k.catatan ? '<p class="kunci-catatan">' + esc(k.catatan) + '</p>' : '') + '</div>');
        form.parentNode.insertBefore(banner, form);

        k.kolom.forEach(function (nama) {
            var input = form.querySelector('[name="' + nama + '"]');
            if (!input) return;

            if (input.tagName === 'SELECT' || input.type === 'checkbox' || input.type === 'radio') {
                // Disabled tidak ikut terkirim, jadi nilainya dititipkan lewat input tersembunyi.
                var h = document.createElement('input');
                h.type = 'hidden'; h.name = input.name;
                h.value = input.type === 'checkbox' || input.type === 'radio' ? (input.checked ? input.value : '') : input.value;
                if (h.value !== '' || input.tagName === 'SELECT') form.appendChild(h);
                input.disabled = true;
            } else {
                input.readOnly = true;
            }
            input.classList.add('terkunci');
            input.title = 'Terkunci karena data sudah dipakai';
        });

        var contoh = document.getElementById('btn-contoh');
        if (contoh && k.kolom.indexOf('isi_template') !== -1) contoh.disabled = true;
    }

    function mulai() {
        terapkanKunci();
        siapkanKonfirmasi();
        document.querySelectorAll('input[type="file"]').forEach(percantikFile);
        tandaiWajib();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai);
    else mulai();
})();
