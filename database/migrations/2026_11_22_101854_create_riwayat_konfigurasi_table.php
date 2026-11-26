
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_konfigurasi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('versi_konfigurasi_id')
                ->nullable()
                ->constrained('versi_konfigurasi')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('kode_konfigurasi', 100);
            $table->string('jenis_perubahan', 30);

            $table->longText('nilai_sebelumnya')->nullable();
            $table->longText('nilai_sesudahnya')->nullable();

            $table->text('keterangan')->nullable();

            $table->dateTime('waktu_perubahan')->useCurrent();

            $table->timestamps();

            $table->index(['kode_konfigurasi', 'waktu_perubahan']);
            $table->index('jenis_perubahan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_konfigurasi');
    }
};
