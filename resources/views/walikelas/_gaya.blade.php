{{-- Gaya bersama halaman Wali Kelas (dashboard, data siswa, detail siswa, riwayat pelanggaran). Awalan: wk- --}}
<style>
    /* ---------- umum ---------- */
    .wk-judul { display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:16px; }
    .wk-judul h2 { margin:0; color:#19365E; font-size:19px; font-weight:750; }
    .wk-judul p { margin:3px 0 0; color:#7A8AA0; font-size:13px; }
    .wk-lihat { display:inline-flex; align-items:center; gap:6px; color:#315FAD; font-size:13.5px; font-weight:700; text-decoration:none; }
    .wk-lihat:hover { color:#19365E; }

    .wk-kartu {
        background:#fff; border:1px solid #DDE7F5; border-radius:20px;
        box-shadow:0 2px 4px rgba(25,54,94,.04), 0 14px 36px rgba(25,54,94,.06);
    }
    .wk-kartu-isi { padding:22px 24px; }

    .wk-avatar {
        display:flex; align-items:center; justify-content:center; flex-shrink:0;
        width:44px; height:44px; border-radius:14px; color:#fff; font-size:17px; font-weight:750;
        background:linear-gradient(135deg,#315FAD,#5C8DE0);
    }
    .wk-avatar.a1 { background:linear-gradient(135deg,#1E8F7A,#5CC4AE); }
    .wk-avatar.a2 { background:linear-gradient(135deg,#7A5BD0,#A98BF0); }
    .wk-avatar.a3 { background:linear-gradient(135deg,#D9822B,#F2B15C); }
    .wk-avatar.besar { width:78px; height:78px; border-radius:24px; font-size:32px; }

    .wk-badge {
        display:inline-flex; align-items:center; gap:5px; padding:5px 11px; border-radius:999px;
        font-size:12px; font-weight:700; white-space:nowrap; border:1px solid transparent;
    }
    .wk-badge.aman    { background:#E7F6EF; color:#157A52; border-color:#BFE5D4; }
    .wk-badge.waspada { background:#FFF3DF; color:#B26A0B; border-color:#F6D9A4; }
    .wk-badge.info    { background:#E8EFFC; color:#2F58A0; border-color:#C9D9F2; }
    .wk-badge.netral  { background:#F1F4F9; color:#51627A; border-color:#DDE4EF; }

    .wk-poin {
        display:inline-flex; align-items:center; justify-content:center; min-width:46px; padding:5px 11px;
        border-radius:999px; background:#FFF0EE; color:#C0392B; font-size:13px; font-weight:750;
    }
    .wk-poin.nol { background:#EAF7F1; color:#157A52; }

    .wk-kosong { padding:46px 20px; text-align:center; color:#6B7F9B; }
    .wk-kosong .ikon-bulat {
        display:flex; align-items:center; justify-content:center; width:64px; height:64px; margin:0 auto 14px;
        border-radius:20px; background:#EAF1FC; color:#315FAD;
    }
    .wk-kosong h3 { margin:0 0 6px; color:#19365E; font-size:17px; }
    .wk-kosong p { margin:0 auto; max-width:420px; font-size:13.5px; line-height:1.65; }

    /* ---------- ringkasan kecil ---------- */
    .wk-ringkas { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:14px; margin-bottom:18px; }
    .wk-mini { display:flex; align-items:center; gap:14px; padding:16px 18px; }
    .wk-mini-ikon { display:flex; align-items:center; justify-content:center; flex-shrink:0; width:44px; height:44px; border-radius:14px; background:#EAF1FC; color:#315FAD; }
    .wk-mini-ikon.hijau  { background:#E7F6EF; color:#157A52; }
    .wk-mini-ikon.oranye { background:#FFF3DF; color:#B26A0B; }
    .wk-mini-ikon.merah  { background:#FFF0EE; color:#C0392B; }
    .wk-mini strong { display:block; color:#19365E; font-size:23px; line-height:1.1; font-weight:800; }
    .wk-mini span { color:#7A8AA0; font-size:12.5px; }

    /* ---------- bilah cari ---------- */
    .wk-cari .filter-bar { margin-bottom:18px; }
    .wk-cari .filter-bar .form-control {
        min-height:48px; border:1.5px solid #D5E0F0; border-radius:14px; background:#fff; padding:10px 16px;
    }
    .wk-cari .filter-bar .form-control:focus { border-color:#4778C5; box-shadow:0 0 0 4px rgba(71,120,197,.16); outline:none; }

    /* ---------- kartu siswa ---------- */
    .wk-grid-siswa { display:grid; grid-template-columns:repeat(auto-fill,minmax(290px,1fr)); gap:16px; }
    .wk-siswa { display:flex; flex-direction:column; gap:16px; padding:20px; text-decoration:none; color:inherit; transition:transform .15s ease, box-shadow .15s ease, border-color .15s ease; }
    .wk-siswa:hover { transform:translateY(-2px); border-color:#AFC3E4; box-shadow:0 4px 8px rgba(25,54,94,.05), 0 20px 44px rgba(25,54,94,.12); }
    .wk-siswa-atas { display:flex; align-items:center; gap:14px; }
    .wk-siswa-atas > div:last-child { min-width:0; }
    .wk-siswa h3 { margin:0; color:#19365E; font-size:15.5px; font-weight:750; line-height:1.3; }
    .wk-siswa small { display:block; margin-top:2px; color:#7A8AA0; font-size:12.5px; }
    .wk-siswa-angka { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
    .wk-siswa-angka > div { padding:11px 14px; border-radius:14px; background:#F5F9FF; border:1px solid #E3ECF8; }
    .wk-siswa-angka strong { display:block; color:#19365E; font-size:20px; font-weight:800; line-height:1.1; }
    .wk-siswa-angka span { color:#7A8AA0; font-size:12px; }
    .wk-siswa-bawah { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-top:auto; }
    .wk-buka { display:inline-flex; align-items:center; gap:6px; color:#315FAD; font-size:13px; font-weight:700; }

    /* ---------- daftar baris (dashboard) ---------- */
    .wk-dua { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-top:28px; }
    @media (max-width:900px) { .wk-dua { grid-template-columns:1fr; } }
    .wk-daftar { list-style:none; margin:0; padding:6px 0; }
    .wk-baris { display:flex; align-items:center; gap:14px; padding:14px 22px; border-bottom:1px solid #EEF2F9; text-decoration:none; color:inherit; transition:background .15s ease; }
    .wk-baris:last-child { border-bottom:0; }
    a.wk-baris:hover { background:#F5F9FF; }
    .wk-baris-isi { flex:1; min-width:0; }
    .wk-baris-isi strong { display:block; color:#19365E; font-size:14px; font-weight:700; line-height:1.35; }
    .wk-baris-isi small { display:block; margin-top:2px; color:#7A8AA0; font-size:12.5px; line-height:1.45; }
    .wk-baris-kanan { display:flex; flex-direction:column; align-items:flex-end; gap:5px; }

    .wk-tile-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:14px; }
    .wk-tile { display:flex; align-items:center; gap:14px; padding:18px 20px; text-decoration:none; color:inherit; transition:transform .15s ease, border-color .15s ease; }
    .wk-tile:hover { transform:translateY(-2px); border-color:#AFC3E4; }
    .wk-tile strong { display:block; color:#19365E; font-size:14.5px; }
    .wk-tile small { color:#7A8AA0; font-size:12.5px; }

    /* ---------- tabel pelanggaran ---------- */
    .wk-tabel { width:100%; border-collapse:collapse; }
    .wk-tabel th { padding:14px 18px; text-align:left; color:#6B7F9B; font-size:12px; font-weight:750; letter-spacing:.4px; text-transform:uppercase; background:#F5F9FF; border-bottom:1px solid #E3ECF8; white-space:nowrap; }
    .wk-tabel td { padding:15px 18px; border-bottom:1px solid #EEF2F9; vertical-align:middle; color:#19365E; font-size:14px; }
    .wk-tabel tr:last-child td { border-bottom:0; }
    .wk-tabel tbody tr:hover td { background:#FAFCFF; }
    .wk-sel-siswa { display:flex; align-items:center; gap:12px; }
    .wk-sel-siswa .wk-avatar { width:38px; height:38px; border-radius:12px; font-size:15px; }
    .wk-sel-siswa strong { display:block; font-weight:700; line-height:1.3; }
    .wk-sel-siswa small, .wk-tabel small { display:block; color:#7A8AA0; font-size:12.5px; }
    .wk-kode { display:inline-block; margin-right:6px; padding:2px 8px; border-radius:8px; background:#EAF1FC; color:#2F58A0; font-size:12px; font-weight:750; }
    .wk-btn-lihat {
        display:inline-flex; align-items:center; gap:6px; padding:8px 14px; border:1.5px solid #C9D9F2; border-radius:12px;
        background:#fff; color:#315FAD; font:inherit; font-size:13px; font-weight:700; cursor:pointer; text-decoration:none;
        transition:background .15s ease, border-color .15s ease;
    }
    .wk-btn-lihat:hover { background:#EDF4FF; border-color:#4778C5; }

    @media (max-width:760px) {
        .wk-tabel thead { display:none; }
        .wk-tabel, .wk-tabel tbody, .wk-tabel tr, .wk-tabel td { display:block; width:100%; }
        .wk-tabel tr { padding:14px 16px; border-bottom:1px solid #EEF2F9; }
        .wk-tabel td { padding:5px 0; border:0; }
        .wk-tabel td[data-label]::before { content:attr(data-label); display:block; margin-bottom:2px; color:#8A97AB; font-size:11px; font-weight:750; letter-spacing:.4px; text-transform:uppercase; }
        .wk-tabel td.wk-aksi { padding-top:10px; }
    }

    /* ---------- detail siswa ---------- */
    .wk-profil { display:flex; flex-wrap:wrap; align-items:center; gap:22px; padding:26px 28px; }
    .wk-profil-teks { flex:1 1 280px; min-width:0; }
    .wk-profil h2 { margin:0 0 8px; color:#19365E; font-size:23px; font-weight:800; line-height:1.25; }
    .wk-chips { display:flex; flex-wrap:wrap; gap:8px; }
    .wk-chip { display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border-radius:999px; background:#F1F5FC; border:1px solid #DDE7F5; color:#3C506C; font-size:12.5px; font-weight:650; }
    .wk-poin-besar { text-align:center; padding:14px 26px; border-radius:18px; background:linear-gradient(135deg,#F5F9FF,#E8F0FC); border:1px solid #D7E3F6; }
    .wk-poin-besar strong { display:block; color:#19365E; font-size:34px; font-weight:800; line-height:1; }
    .wk-poin-besar span { display:block; margin-top:6px; color:#6B7F9B; font-size:12px; font-weight:650; }

    .wk-info-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:18px 24px; }
    .wk-info-grid dt { margin:0 0 3px; color:#8A97AB; font-size:12px; font-weight:700; letter-spacing:.3px; text-transform:uppercase; }
    .wk-info-grid dd { margin:0; color:#19365E; font-size:14.5px; font-weight:650; line-height:1.5; word-break:break-word; }
    .wk-info-grid .lebar { grid-column:1 / -1; }

    .wk-periode-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:14px; }
    .wk-periode { padding:16px 18px; border-radius:16px; background:#F5F9FF; border:1px solid #E3ECF8; }
    .wk-periode.sekarang { background:#EAF1FC; border-color:#B8CDEF; }
    .wk-periode small { display:block; color:#6B7F9B; font-size:12px; font-weight:650; }
    .wk-periode strong { display:block; margin:6px 0 2px; color:#19365E; font-size:24px; font-weight:800; }
    .wk-periode span { color:#7A8AA0; font-size:12.5px; }

    .wk-bagian { margin-top:30px; }

    /* ---------- modal pratinjau ---------- */
    .wk-modal { position:fixed; inset:0; z-index:99990; display:flex; align-items:center; justify-content:center; padding:18px; }
    .wk-modal[hidden] { display:none; }
    .wk-modal-latar { position:absolute; inset:0; background:rgba(12,27,48,.58); backdrop-filter:blur(4px); }
    .wk-modal-kotak {
        position:relative; width:100%; max-width:560px; max-height:calc(100vh - 36px); overflow-y:auto;
        background:#fff; border-radius:22px; box-shadow:0 24px 60px rgba(15,35,65,.3); animation:wkMasuk .2s ease;
    }
    @keyframes wkMasuk { from { opacity:0; transform:translateY(10px) scale(.98); } to { opacity:1; transform:none; } }
    .wk-modal-kepala { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; padding:22px 24px 16px; border-bottom:1px solid #E6EDF8; background:linear-gradient(120deg,#F5F9FF,#EAF1FC); }
    .wk-modal-kepala small { display:block; color:#6B7F9B; font-size:12px; font-weight:700; letter-spacing:.4px; text-transform:uppercase; }
    .wk-modal-kepala h3 { margin:4px 0 0; color:#19365E; font-size:18px; font-weight:800; line-height:1.35; }
    .wk-modal-x { border:0; background:none; color:#718096; font-size:28px; line-height:1; cursor:pointer; }
    .wk-modal-isi { padding:20px 24px 6px; }
    .wk-modal-isi dl { display:grid; grid-template-columns:1fr 1fr; gap:16px 20px; margin:0; }
    .wk-modal-isi dt { margin:0 0 3px; color:#8A97AB; font-size:11.5px; font-weight:700; letter-spacing:.3px; text-transform:uppercase; }
    .wk-modal-isi dd { margin:0; color:#19365E; font-size:14px; font-weight:650; line-height:1.5; word-break:break-word; }
    .wk-modal-isi .lebar { grid-column:1 / -1; }
    .wk-modal-aksi { display:flex; justify-content:flex-end; gap:10px; padding:16px 24px 22px; }
    @media (max-width:520px) { .wk-modal-isi dl { grid-template-columns:1fr; } }
</style>