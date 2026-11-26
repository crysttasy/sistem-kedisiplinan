
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pelanggaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laporan_pelanggaran_id')
                ->unique()
                ->constrained('laporan_pelanggaran')
                ->restrictOnDelete();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->restrictOnDelete();

            $table->foreignId('jenis_pelanggaran_id')
                ->constrained('jenis_pelanggaran')
                ->restrictOnDelete();

            $table->foreignId('bobot_poin_id')
                ->constrained('bobot_poin')
                ->restrictOnDelete();

            $table->foreignId('periode_poin_id')
                ->constrained('periode_poin')
                ->restrictOnDelete();

            $table->unsignedInteger('poin_diberikan');

            $table->dateTime('waktu_kejadian');
            $table->dateTime('waktu_disetujui');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->index(['siswa_id', 'waktu_kejadian']);
            $table->index(['siswa_id', 'periode_poin_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pelanggaran');
    }
};
