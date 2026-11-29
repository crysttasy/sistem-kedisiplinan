{{-- Pratinjau surat lengkap: kop, nomor, isi, dan tanda tangan. Perlu: $identitas, $penandatanganList, $isi, $perihal --}}
@php
    $penPertama = $penandatanganList->first();
    $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][now()->month];
    $suratContoh = (object) [
        'nomor_surat'           => '001/KESISWAAN/' . $romawi . '/' . now()->year,
        'perihal'               => $perihal ?: '(perihal belum diisi)',
        'tanggal_surat'         => now()->toDateString(),
        'isi_surat'             => '',
        'jabatan_penandatangan' => $penPertama->jabatan ?? 'Kepala Sekolah',
        'nama_penandatangan'    => $penPertama->nama_penandatangan ?? '(Nama penandatangan)',
        'nip_penandatangan'     => $penPertama->nip ?? null,
        'pangkat_penandatangan' => $penPertama->pangkat_golongan ?? null,
        'nama_wali_kelas'       => '(Nama Wali Kelas)',
        'nip_wali_kelas'        => null,
        'jabatan_wali_kelas'    => 'Wali Kelas VIII A',
    ];
@endphp

<div class="pratinjau-surat" id="pratinjau-surat">
    <div class="pratinjau-bar">
        <div>
            <strong>Pratinjau surat lengkap</strong>
            <span>Tampilan seperti surat yang akan tercetak. Data siswa memakai contoh.</span>
            <span class="pratinjau-wali">Tanda tangan kanan otomatis wali kelas siswa (dari menu Penugasan Wali Kelas). Bila kelasnya belum punya wali kelas, diganti nama petugas Kesiswaan yang membuat surat.</span>
        </div>
        @if ($penandatanganList->isNotEmpty())
            <label class="pratinjau-pilih">
                <span>Penandatangan</span>
                <select id="pratinjau-ttd" class="form-control">
                    @foreach ($penandatanganList as $p)
                        <option value="{{ $p->id }}"
                                data-jabatan="{{ $p->jabatan }}" data-nama="{{ $p->nama_penandatangan }}" data-nip="{{ $p->nip }}" data-pangkat="{{ $p->pangkat_golongan }}">
                            {{ $p->nama_penandatangan }} - {{ $p->jabatan }}
                        </option>
                    @endforeach
                </select>
            </label>
        @else
            <span class="pratinjau-catatan">Belum ada penandatangan aktif, jadi tanda tangan memakai contoh.</span>
        @endif
    </div>

    <div class="pratinjau-kertas">
        @include('surat._kertas', ['identitas' => $identitas, 'surat' => $suratContoh])
    </div>
</div>

<style>
    .pratinjau-surat { border: 1px solid #DCE6F3; border-radius: 20px; background: linear-gradient(180deg, #EEF3FB, #E6EDF8); overflow: hidden; }
    .pratinjau-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding: 16px 20px; background: #fff; border-bottom: 1px solid #DCE6F3; }
    .pratinjau-bar strong { display: block; color: #19365E; }
    .pratinjau-bar span { color: #7A8AA0; font-size: 12.5px; }
    .pratinjau-pilih { display: flex; flex-direction: column; gap: 4px; min-width: 260px; margin: 0 !important; }
    .pratinjau-pilih > span { font-weight: 700; color: #19365E; font-size: 12px; }
    .pratinjau-pilih .form-control { min-height: 42px !important; }
    .pratinjau-kertas { padding: 26px 14px 32px; overflow-x: auto; }
    .pratinjau-kertas .kertas { box-shadow: 0 14px 40px rgba(20, 35, 60, .16); }
    .pratinjau-catatan { color: #9A5B13 !important; }
    .pratinjau-wali { display: block; margin-top: 4px; max-width: 560px; }
</style>

<script>
(function () {
    var akar = document.getElementById('pratinjau-surat');
    var data = {
        '@{{nama_siswa}}': 'Ahmad Fauzi',
        '@{{nis}}': '2026001',
        '@{{kelas}}': 'VIII A',
        '@{{nama_sekolah}}': @json($identitas->nama_sekolah ?? 'Nama Sekolah'),
        '@{{tanggal_surat}}': @json(now()->translatedFormat('d F Y')),
        '@{{hari_panggilan}}': 'Senin',
        '@{{tanggal_panggilan}}': @json(now()->addWeekdays(3)->translatedFormat('d F Y')),
        '@{{jam_panggilan}}': '09.00',
        '@{{tempat_panggilan}}': 'Ruang Kesiswaan',
        '@{{daftar_pelanggaran}}': '1. Terlambat masuk sekolah (10 November 2026)\n2. Tidak memakai seragam lengkap (12 November 2026)'
    };

    function bagian(n) { return akar.querySelector('[data-bagian="' + n + '"]'); }

    window.perbaruiPratinjau = function (isi, perihal) {
        var t = isi || '';
        Object.keys(data).forEach(function (k) { t = t.split(k).join(data[k]); });
        bagian('isi').textContent = t.trim() ? t : 'Isi surat akan tampil di sini setelah Anda menulisnya.';
        if (perihal !== undefined) { bagian('perihal').textContent = perihal.trim() ? perihal : '(perihal belum diisi)'; }
    };

    window.dataContohSurat = data;

    var pilih = document.getElementById('pratinjau-ttd');
    function terapkanTtd() {
        if (!pilih) return;
        var o = pilih.options[pilih.selectedIndex];
        bagian('jabatan').textContent = (o.dataset.jabatan || '') + ',';
        var pg = bagian('pangkat'); pg.textContent = o.dataset.pangkat || ''; pg.hidden = !o.dataset.pangkat;
        bagian('nama').textContent = o.dataset.nama || '';
        var nip = bagian('nip');
        nip.textContent = 'NIP. ' + (o.dataset.nip || '');
        nip.hidden = !o.dataset.nip;
    }
    if (pilih) { pilih.addEventListener('change', terapkanTtd); terapkanTtd(); }

    window.perbaruiPratinjau(@json($isi ?? ''), @json($perihal ?? ''));
})();
</script>
