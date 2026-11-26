<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\AnggotaOsisController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalPiketGuruController;
use App\Http\Controllers\Admin\JenisPelanggaranController;
use App\Http\Controllers\Admin\KategoriPelanggaranController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PenugasanWaliController;
use App\Http\Controllers\Admin\PeriodeOsisController;
use App\Http\Controllers\Admin\RefOsisController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\KonsekuensiController;
use App\Http\Controllers\Admin\PeriodePoinController;
use App\Http\Controllers\Admin\BobotPoinController;
use App\Http\Controllers\Admin\AturanKonsekuensiController;
use App\Http\Controllers\Admin\AngkatanController;
use App\Http\Controllers\Admin\IdentitasSekolahController;
use App\Http\Controllers\Admin\TemplateSuratController;
use App\Http\Controllers\Admin\RiwayatKonfigurasiController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\PenandatanganSuratController;
use App\Http\Controllers\Admin\JenisSuratController;
use Illuminate\Support\Facades\Route;


// Halaman Admin: akun, data master, aturan, dan konfigurasi
Route::middleware(['auth', 'role:Admin', \App\Http\Middleware\CatatPerubahanAdmin::class])
    ->prefix('admin')->name('admin.')->group(function () {
        // Akun dan role
        Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
        Route::get('/akun/buat', [AkunController::class, 'create'])->name('akun.create');
        Route::post('/akun', [AkunController::class, 'store'])->name('akun.store');
        Route::get('/akun/{user}/ubah', [AkunController::class, 'edit'])
            ->whereNumber('user')->name('akun.edit');
        Route::put('/akun/{user}', [AkunController::class, 'update'])
            ->whereNumber('user')->name('akun.update');
        Route::delete('/akun/{user}', [AkunController::class, 'destroy'])
            ->whereNumber('user')->name('akun.destroy');

        // Data guru
        Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
        Route::get('/guru/buat', [GuruController::class, 'create'])->name('guru.create');
        Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
        Route::get('/guru/{guru}/ubah', [GuruController::class, 'edit'])
            ->whereNumber('guru')->name('guru.edit');
        Route::put('/guru/{guru}', [GuruController::class, 'update'])
            ->whereNumber('guru')->name('guru.update');
        Route::delete('/guru/{guru}', [GuruController::class, 'destroy'])
            ->whereNumber('guru')->name('guru.destroy');

        // Data siswa
        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/buat', [SiswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/siswa/{siswa}/ubah', [SiswaController::class, 'edit'])
            ->whereNumber('siswa')->name('siswa.edit');
        Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])
            ->whereNumber('siswa')->name('siswa.update');
        Route::delete('/siswa/{siswa}', [SiswaController::class, 'destroy'])
            ->whereNumber('siswa')->name('siswa.destroy');

        // Data kelas
        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/buat', [KelasController::class, 'create'])->name('kelas.create');
        Route::post('/kelas', [KelasController::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{kelas}/ubah', [KelasController::class, 'edit'])
            ->whereNumber('kelas')->name('kelas.edit');
        Route::put('/kelas/{kelas}', [KelasController::class, 'update'])
            ->whereNumber('kelas')->name('kelas.update');
        Route::delete('/kelas/{kelas}', [KelasController::class, 'destroy'])
            ->whereNumber('kelas')->name('kelas.destroy');

        // Tahun ajaran
        Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
        Route::get('/tahun-ajaran/buat', [TahunAjaranController::class, 'create'])->name('tahun-ajaran.create');
        Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
        Route::get('/tahun-ajaran/{tahunAjaran}/ubah', [TahunAjaranController::class, 'edit'])
            ->whereNumber('tahunAjaran')->name('tahun-ajaran.edit');
        Route::put('/tahun-ajaran/{tahunAjaran}', [TahunAjaranController::class, 'update'])
            ->whereNumber('tahunAjaran')->name('tahun-ajaran.update');
        Route::delete('/tahun-ajaran/{tahunAjaran}', [TahunAjaranController::class, 'destroy'])
            ->whereNumber('tahunAjaran')->name('tahun-ajaran.destroy');

        // Penugasan wali kelas
        Route::get('/penugasan-wali', [PenugasanWaliController::class, 'index'])->name('penugasan-wali.index');
        Route::get('/penugasan-wali/buat', [PenugasanWaliController::class, 'create'])->name('penugasan-wali.create');
        Route::post('/penugasan-wali', [PenugasanWaliController::class, 'store'])->name('penugasan-wali.store');
        Route::get('/penugasan-wali/{penugasan}/ubah', [PenugasanWaliController::class, 'edit'])
            ->whereNumber('penugasan')->name('penugasan-wali.edit');
        Route::put('/penugasan-wali/{penugasan}', [PenugasanWaliController::class, 'update'])
            ->whereNumber('penugasan')->name('penugasan-wali.update');
        Route::delete('/penugasan-wali/{penugasan}', [PenugasanWaliController::class, 'destroy'])
            ->whereNumber('penugasan')->name('penugasan-wali.destroy');

        // Jadwal piket guru
        Route::get('/piket-guru', [JadwalPiketGuruController::class, 'index'])->name('piket-guru.index');
        Route::get('/piket-guru/buat', [JadwalPiketGuruController::class, 'create'])->name('piket-guru.create');
        Route::post('/piket-guru', [JadwalPiketGuruController::class, 'store'])->name('piket-guru.store');
        Route::get('/piket-guru/{jadwal}/ubah', [JadwalPiketGuruController::class, 'edit'])
            ->whereNumber('jadwal')->name('piket-guru.edit');
        Route::put('/piket-guru/{jadwal}', [JadwalPiketGuruController::class, 'update'])
            ->whereNumber('jadwal')->name('piket-guru.update');
        Route::delete('/piket-guru/{jadwal}', [JadwalPiketGuruController::class, 'destroy'])
            ->whereNumber('jadwal')->name('piket-guru.destroy');

        // Anggota OSIS (Struktur OSIS)
        Route::get('/anggota-osis', [AnggotaOsisController::class, 'index'])->name('anggota-osis.index');
        Route::get('/anggota-osis/buat', [AnggotaOsisController::class, 'create'])->name('anggota-osis.create');
        Route::post('/anggota-osis', [AnggotaOsisController::class, 'store'])->name('anggota-osis.store');
        Route::get('/anggota-osis/{anggota}/ubah', [AnggotaOsisController::class, 'edit'])
            ->whereNumber('anggota')->name('anggota-osis.edit');
        Route::put('/anggota-osis/{anggota}', [AnggotaOsisController::class, 'update'])
            ->whereNumber('anggota')->name('anggota-osis.update');
        Route::delete('/anggota-osis/{anggota}', [AnggotaOsisController::class, 'destroy'])
            ->whereNumber('anggota')->name('anggota-osis.destroy');

        // Periode OSIS
        Route::get('/periode-osis', [PeriodeOsisController::class, 'index'])->name('periode-osis.index');
        Route::get('/periode-osis/buat', [PeriodeOsisController::class, 'create'])->name('periode-osis.create');
        Route::post('/periode-osis', [PeriodeOsisController::class, 'store'])->name('periode-osis.store');
        Route::get('/periode-osis/{periode}/ubah', [PeriodeOsisController::class, 'edit'])
            ->whereNumber('periode')->name('periode-osis.edit');
        Route::put('/periode-osis/{periode}', [PeriodeOsisController::class, 'update'])
            ->whereNumber('periode')->name('periode-osis.update');
        Route::delete('/periode-osis/{periode}', [PeriodeOsisController::class, 'destroy'])
            ->whereNumber('periode')->name('periode-osis.destroy');

        // Alias tanpa parameter, dipakai menu sidebar
        Route::get('/osis/jabatan', [RefOsisController::class, 'index'])
            ->defaults('jenis', 'jabatan')->name('jabatan-osis.index');
        Route::get('/osis/seksi', [RefOsisController::class, 'index'])
            ->defaults('jenis', 'seksi')->name('seksi-osis.index');

        // Jabatan OSIS dan Seksi/Bidang OSIS (jenis: jabatan atau seksi)
        Route::get('/osis/{jenis}', [RefOsisController::class, 'index'])
            ->whereIn('jenis', ['jabatan', 'seksi'])->name('osis-ref.index');
        Route::get('/osis/{jenis}/buat', [RefOsisController::class, 'create'])
            ->whereIn('jenis', ['jabatan', 'seksi'])->name('osis-ref.create');
        Route::post('/osis/{jenis}', [RefOsisController::class, 'store'])
            ->whereIn('jenis', ['jabatan', 'seksi'])->name('osis-ref.store');
        Route::get('/osis/{jenis}/{id}/ubah', [RefOsisController::class, 'edit'])
            ->whereIn('jenis', ['jabatan', 'seksi'])->whereNumber('id')->name('osis-ref.edit');
        Route::put('/osis/{jenis}/{id}', [RefOsisController::class, 'update'])
            ->whereIn('jenis', ['jabatan', 'seksi'])->whereNumber('id')->name('osis-ref.update');
        Route::delete('/osis/{jenis}/{id}', [RefOsisController::class, 'destroy'])
            ->whereIn('jenis', ['jabatan', 'seksi'])->whereNumber('id')->name('osis-ref.destroy');

        // Kategori pelanggaran
        Route::get('/kategori-pelanggaran', [KategoriPelanggaranController::class, 'index'])->name('kategori-pelanggaran.index');
        Route::get('/kategori-pelanggaran/buat', [KategoriPelanggaranController::class, 'create'])->name('kategori-pelanggaran.create');
        Route::post('/kategori-pelanggaran', [KategoriPelanggaranController::class, 'store'])->name('kategori-pelanggaran.store');
        Route::get('/kategori-pelanggaran/{kategori}/ubah', [KategoriPelanggaranController::class, 'edit'])
            ->whereNumber('kategori')->name('kategori-pelanggaran.edit');
        Route::put('/kategori-pelanggaran/{kategori}', [KategoriPelanggaranController::class, 'update'])
            ->whereNumber('kategori')->name('kategori-pelanggaran.update');
        Route::delete('/kategori-pelanggaran/{kategori}', [KategoriPelanggaranController::class, 'destroy'])
            ->whereNumber('kategori')->name('kategori-pelanggaran.destroy');

        // Jenis pelanggaran
        Route::get('/jenis-pelanggaran', [JenisPelanggaranController::class, 'index'])->name('jenis-pelanggaran.index');
        Route::get('/jenis-pelanggaran/buat', [JenisPelanggaranController::class, 'create'])->name('jenis-pelanggaran.create');
        Route::post('/jenis-pelanggaran', [JenisPelanggaranController::class, 'store'])->name('jenis-pelanggaran.store');
        Route::get('/jenis-pelanggaran/{jenis}/ubah', [JenisPelanggaranController::class, 'edit'])
            ->whereNumber('jenis')->name('jenis-pelanggaran.edit');
        Route::put('/jenis-pelanggaran/{jenis}', [JenisPelanggaranController::class, 'update'])
            ->whereNumber('jenis')->name('jenis-pelanggaran.update');
        Route::delete('/jenis-pelanggaran/{jenis}', [JenisPelanggaranController::class, 'destroy'])
            ->whereNumber('jenis')->name('jenis-pelanggaran.destroy');

        // Master konsekuensi
        Route::get('/konsekuensi', [KonsekuensiController::class, 'index'])->name('konsekuensi.index');
        Route::get('/konsekuensi/buat', [KonsekuensiController::class, 'create'])->name('konsekuensi.create');
        Route::post('/konsekuensi', [KonsekuensiController::class, 'store'])->name('konsekuensi.store');
        Route::get('/konsekuensi/{konsekuensi}/ubah', [KonsekuensiController::class, 'edit'])
            ->whereNumber('konsekuensi')->name('konsekuensi.edit');
        Route::put('/konsekuensi/{konsekuensi}', [KonsekuensiController::class, 'update'])
            ->whereNumber('konsekuensi')->name('konsekuensi.update');
        Route::delete('/konsekuensi/{konsekuensi}', [KonsekuensiController::class, 'destroy'])
            ->whereNumber('konsekuensi')->name('konsekuensi.destroy');

        // Periode poin
        Route::get('/periode-poin', [PeriodePoinController::class, 'index'])->name('periode-poin.index');
        Route::get('/periode-poin/buat', [PeriodePoinController::class, 'create'])->name('periode-poin.create');
        Route::post('/periode-poin', [PeriodePoinController::class, 'store'])->name('periode-poin.store');
        Route::get('/periode-poin/{periode}/ubah', [PeriodePoinController::class, 'edit'])
            ->whereNumber('periode')->name('periode-poin.edit');
        Route::put('/periode-poin/{periode}', [PeriodePoinController::class, 'update'])
            ->whereNumber('periode')->name('periode-poin.update');
        Route::delete('/periode-poin/{periode}', [PeriodePoinController::class, 'destroy'])
            ->whereNumber('periode')->name('periode-poin.destroy');

        // Bobot poin (tanpa ubah: bobot baru = baris baru)
        Route::get('/bobot-poin', [BobotPoinController::class, 'index'])->name('bobot-poin.index');
        Route::get('/bobot-poin/buat', [BobotPoinController::class, 'create'])->name('bobot-poin.create');
        Route::post('/bobot-poin', [BobotPoinController::class, 'store'])->name('bobot-poin.store');
        Route::delete('/bobot-poin/{bobot}', [BobotPoinController::class, 'destroy'])
            ->whereNumber('bobot')->name('bobot-poin.destroy');

        // Aturan konsekuensi
        Route::get('/aturan-konsekuensi', [AturanKonsekuensiController::class, 'index'])->name('aturan-konsekuensi.index');
        Route::get('/aturan-konsekuensi/buat', [AturanKonsekuensiController::class, 'create'])->name('aturan-konsekuensi.create');
        Route::post('/aturan-konsekuensi', [AturanKonsekuensiController::class, 'store'])->name('aturan-konsekuensi.store');
        Route::get('/aturan-konsekuensi/{aturan}/ubah', [AturanKonsekuensiController::class, 'edit'])
            ->whereNumber('aturan')->name('aturan-konsekuensi.edit');
        Route::put('/aturan-konsekuensi/{aturan}', [AturanKonsekuensiController::class, 'update'])
            ->whereNumber('aturan')->name('aturan-konsekuensi.update');
        Route::delete('/aturan-konsekuensi/{aturan}', [AturanKonsekuensiController::class, 'destroy'])
            ->whereNumber('aturan')->name('aturan-konsekuensi.destroy');

        // Angkatan
        Route::get('/angkatan', [AngkatanController::class, 'index'])->name('angkatan.index');
        Route::get('/angkatan/buat', [AngkatanController::class, 'create'])->name('angkatan.create');
        Route::post('/angkatan', [AngkatanController::class, 'store'])->name('angkatan.store');
        Route::get('/angkatan/{angkatan}/ubah', [AngkatanController::class, 'edit'])
            ->whereNumber('angkatan')->name('angkatan.edit');
        Route::put('/angkatan/{angkatan}', [AngkatanController::class, 'update'])
            ->whereNumber('angkatan')->name('angkatan.update');
        Route::delete('/angkatan/{angkatan}', [AngkatanController::class, 'destroy'])
            ->whereNumber('angkatan')->name('angkatan.destroy');

        // Identitas sekolah (satu baris data)
        Route::get('/identitas-sekolah', [IdentitasSekolahController::class, 'edit'])->name('identitas-sekolah.edit');
        Route::put('/identitas-sekolah', [IdentitasSekolahController::class, 'update'])->name('identitas-sekolah.update');

        // Template surat
        Route::get('/template-surat', [TemplateSuratController::class, 'index'])->name('template-surat.index');
        Route::get('/template-surat/buat', [TemplateSuratController::class, 'create'])->name('template-surat.create');
        Route::post('/template-surat', [TemplateSuratController::class, 'store'])->name('template-surat.store');
        Route::get('/template-surat/{template}/ubah', [TemplateSuratController::class, 'edit'])
            ->whereNumber('template')->name('template-surat.edit');
        Route::put('/template-surat/{template}', [TemplateSuratController::class, 'update'])
            ->whereNumber('template')->name('template-surat.update');
        Route::delete('/template-surat/{template}', [TemplateSuratController::class, 'destroy'])
            ->whereNumber('template')->name('template-surat.destroy');

        // Riwayat konfigurasi (hanya baca)
        Route::get('/riwayat-konfigurasi/cetak', [RiwayatKonfigurasiController::class, 'cetak'])->name('riwayat-konfigurasi.cetak');
        Route::get('/riwayat-konfigurasi', [RiwayatKonfigurasiController::class, 'index'])->name('riwayat-konfigurasi.index');

        // Log aktivitas (hanya baca)
        Route::get('/log-aktivitas/cetak', [LogAktivitasController::class, 'cetak'])->name('log-aktivitas.cetak');
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log-aktivitas.index');

        // Penandatangan surat
        Route::post('/penandatangan-surat/kepala-sekolah', [PenandatanganSuratController::class, 'tetapkan'])->name('penandatangan-surat.tetapkan');
        Route::get('/penandatangan-surat', [PenandatanganSuratController::class, 'index'])->name('penandatangan-surat.index');
        Route::get('/penandatangan-surat/buat', [PenandatanganSuratController::class, 'create'])->name('penandatangan-surat.create');
        Route::post('/penandatangan-surat', [PenandatanganSuratController::class, 'store'])->name('penandatangan-surat.store');
        Route::get('/penandatangan-surat/{penandatangan}/ubah', [PenandatanganSuratController::class, 'edit'])
            ->whereNumber('penandatangan')->name('penandatangan-surat.edit');
        Route::put('/penandatangan-surat/{penandatangan}', [PenandatanganSuratController::class, 'update'])
            ->whereNumber('penandatangan')->name('penandatangan-surat.update');
        Route::delete('/penandatangan-surat/{penandatangan}', [PenandatanganSuratController::class, 'destroy'])
            ->whereNumber('penandatangan')->name('penandatangan-surat.destroy');
            

        // Jenis surat
        Route::get('/jenis-surat', [JenisSuratController::class, 'index'])->name('jenis-surat.index');
        Route::get('/jenis-surat/buat', [JenisSuratController::class, 'create'])->name('jenis-surat.create');
        Route::post('/jenis-surat', [JenisSuratController::class, 'store'])->name('jenis-surat.store');
        Route::get('/jenis-surat/{jenis}/ubah', [JenisSuratController::class, 'edit'])
            ->whereNumber('jenis')->name('jenis-surat.edit');
        Route::put('/jenis-surat/{jenis}', [JenisSuratController::class, 'update'])
            ->whereNumber('jenis')->name('jenis-surat.update');
        Route::delete('/jenis-surat/{jenis}', [JenisSuratController::class, 'destroy'])
            ->whereNumber('jenis')->name('jenis-surat.destroy');


    });