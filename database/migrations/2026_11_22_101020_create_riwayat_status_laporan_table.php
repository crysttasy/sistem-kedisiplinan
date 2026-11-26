
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_status_laporan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laporan_pelanggaran_id')
                ->constrained('laporan_pelanggaran')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('status_sebelumnya', 30)->nullable();
            $table->string('status_baru', 30);

            $table->text('keterangan')->nullable();
            $table->dateTime('waktu_perubahan');

            $table->timestamps();

            $table->index(
                ['laporan_pelanggaran_id', 'waktu_perubahan'],
                'idx_riwayat_status_laporan_waktu'
            );

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_status_laporan');
    }
};
