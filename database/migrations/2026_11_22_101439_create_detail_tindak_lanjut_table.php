
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_tindak_lanjut', function (Blueprint $table) {
            $table->id();

            $table->foreignId('riwayat_pelanggaran_id')
                ->constrained('riwayat_pelanggaran')
                ->restrictOnDelete();

            $table->foreignId('konsekuensi_id')
                ->constrained('konsekuensi')
                ->restrictOnDelete();

            $table->foreignId('petugas_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('catatan')->nullable();

            $table->dateTime('tanggal_tindak_lanjut');
            $table->string('status', 30)->default('direncanakan');

            $table->dateTime('tanggal_penyelesaian')->nullable();
            $table->text('hasil_tindak_lanjut')->nullable();

            $table->timestamps();

            $table->unique(
                ['riwayat_pelanggaran_id', 'konsekuensi_id'],
                'unique_konsekuensi_per_pelanggaran'
            );

            $table->index(['riwayat_pelanggaran_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_tindak_lanjut');
    }
};
