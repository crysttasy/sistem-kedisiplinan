<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardKesiswaanController;
use App\Http\Controllers\DashboardPelaporController;
use App\Http\Controllers\DataPelanggaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PoinSiswaController;
use App\Http\Controllers\RekapitulasiController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\SuratWaliKelasController;
use App\Http\Controllers\TindakLanjutController;
use App\Http\Controllers\WaliKelasController;
use App\Http\Controllers\Admin\AkunController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

Route::middleware(['auth', 'role'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/admin', DashboardAdminController::class)
            ->middleware('role:Admin')->name('admin');

        Route::get('/kesiswaan', DashboardKesiswaanController::class)
            ->middleware('role:Guru Piket/Kesiswaan')->name('kesiswaan');

        Route::view('/wali-kelas', 'dashboards.wali-kelas')
            ->middleware('role:Wali Kelas')->name('wali-kelas');

        Route::get('/guru-mapel', DashboardPelaporController::class)
            ->middleware('role:Guru Mata Pelajaran')->name('guru-mapel');

        Route::get('/osis', DashboardPelaporController::class)
            ->middleware('role:OSIS')->name('osis');
    });

    // Bukti: boleh dibuka pemilik laporan dan Kesiswaan (dicek di controller)
    Route::get('/laporan/bukti/{bukti}', [LaporanController::class, 'bukti'])
        ->name('laporan.bukti');

    // Pelaporan: hanya OSIS dan Guru Mata Pelajaran
    // Rute dengan kata tetap (buat, cari-siswa, cari-jenis) harus di atas rute {laporan}
    Route::middleware('role:OSIS,Guru Mata Pelajaran')
        ->prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/buat', [LaporanController::class, 'create'])->name('create');
            Route::get('/cari-siswa', [LaporanController::class, 'cariSiswa'])->name('cariSiswa');
            Route::get('/cari-jenis', [LaporanController::class, 'cariJenis'])->name('cariJenis');
            Route::post('/', [LaporanController::class, 'store'])->name('store');
            Route::get('/{laporan}', [LaporanController::class, 'show'])
                ->whereNumber('laporan')->name('show');
            Route::post('/{laporan}/batalkan', [LaporanController::class, 'batalkan'])
                ->whereNumber('laporan')->name('batalkan');
        });

    // Kesiswaan: pemeriksaan, pelanggaran resmi, poin, konsekuensi, tindak lanjut, surat
    Route::middleware('role:Guru Piket/Kesiswaan')
        ->prefix('kesiswaan')->name('kesiswaan.')->group(function () {
            Route::get('/laporan', [PemeriksaanController::class, 'index'])->name('laporan.index');
            Route::get('/laporan/{laporan}', [PemeriksaanController::class, 'show'])->name('laporan.show');
            Route::post('/laporan/{laporan}/setujui', [PemeriksaanController::class, 'setujui'])->name('laporan.setujui');
            Route::post('/laporan/{laporan}/tolak', [PemeriksaanController::class, 'tolak'])->name('laporan.tolak');

            Route::get('/pelanggaran', [DataPelanggaranController::class, 'index'])->name('pelanggaran.index');

            Route::get('/poin', [PoinSiswaController::class, 'index'])->name('poin.index');
            Route::get('/poin/{siswa}/{periode}', [PoinSiswaController::class, 'show'])
                ->whereNumber(['siswa', 'periode'])->name('poin.show');
            Route::post('/poin/{siswa}/{periode}/konsekuensi', [PoinSiswaController::class, 'tetapkan'])
                ->whereNumber(['siswa', 'periode'])->name('poin.tetapkan');

            Route::get('/tindak-lanjut', [TindakLanjutController::class, 'index'])->name('tindaklanjut.index');
            Route::post('/tindak-lanjut/{tindakLanjut}/status', [TindakLanjutController::class, 'ubahStatus'])
                ->whereNumber('tindakLanjut')->name('tindaklanjut.status');

            Route::get('/rekapitulasi', [RekapitulasiController::class, 'index'])->name('rekap.index');
            Route::get('/rekapitulasi/cetak', [RekapitulasiController::class, 'cetak'])->name('rekap.cetak');
            Route::get('/rekapitulasi/{kelas}/{periode}', [RekapitulasiController::class, 'show'])
                ->whereNumber(['kelas', 'periode'])->name('rekap.show');

            Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');
            Route::get('/surat/buat', [SuratController::class, 'create'])->name('surat.create');
            Route::post('/surat', [SuratController::class, 'store'])->name('surat.store');
            Route::get('/surat/{surat}', [SuratController::class, 'show'])
                ->whereNumber('surat')->name('surat.show');
            Route::post('/surat/{surat}/terbitkan', [SuratController::class, 'terbitkan'])
                ->whereNumber('surat')->name('surat.terbitkan');
        });

    // Wali Kelas: siswa, pelanggaran, rekap, dan surat terbit untuk kelas perwaliannya
    Route::middleware('role:Wali Kelas')
        ->prefix('wali-kelas')->name('walikelas.')->group(function () {
            Route::get('/siswa', [WaliKelasController::class, 'siswa'])->name('siswa.index');
            Route::get('/pelanggaran', [WaliKelasController::class, 'pelanggaran'])->name('pelanggaran.index');
            Route::get('/rekap', [WaliKelasController::class, 'rekap'])->name('rekap.index');
            Route::get('/rekap/cetak', [WaliKelasController::class, 'cetak'])->name('rekap.cetak');

            Route::get('/surat', [SuratWaliKelasController::class, 'index'])->name('surat.index');
            Route::get('/surat/{surat}', [SuratWaliKelasController::class, 'show'])
                ->whereNumber('surat')->name('surat.show');
        });
});
require __DIR__.'/admin.php';
