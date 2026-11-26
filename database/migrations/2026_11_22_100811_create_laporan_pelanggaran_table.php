
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_pelanggaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('peran_pelapor', 30);

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->restrictOnDelete();

            $table->foreignId('riwayat_kelas_siswa_id')
                ->constrained('riwayat_kelas_siswa')
                ->restrictOnDelete();

            $table->foreignId('jenis_pelanggaran_id')
                ->constrained('jenis_pelanggaran')
                ->restrictOnDelete();

            $table->dateTime('waktu_kejadian');
            $table->string('lokasi', 150)->nullable();
            $table->text('kronologi');

            $table->string('status', 30)
                ->default('menunggu_pemeriksaan');

            $table->dateTime('waktu_dilaporkan')->useCurrent();

            $table->dateTime('dibatalkan_at')->nullable();
            $table->text('alasan_pembatalan')->nullable();

            $table->timestamps();

            $table->index(['siswa_id', 'status']);
            $table->index('waktu_kejadian');
            $table->index(['user_id', 'peran_pelapor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_pelanggaran');
    }
};
