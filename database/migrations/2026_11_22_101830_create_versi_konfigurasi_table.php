
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('versi_konfigurasi', function (Blueprint $table) {
            $table->id();

            $table->string('nama_konfigurasi', 150);
            $table->string('kode_konfigurasi', 100);
            $table->unsignedInteger('nomor_versi')->default(1);

            $table->longText('nilai_konfigurasi')->nullable();
            $table->text('deskripsi')->nullable();

            $table->date('tanggal_mulai_berlaku');
            $table->date('tanggal_selesai_berlaku')->nullable();

            $table->string('status', 20)->default('aktif');

            $table->foreignId('dibuat_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['kode_konfigurasi', 'nomor_versi'],
                'unique_kode_nomor_versi'
            );

            $table->index(['kode_konfigurasi', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versi_konfigurasi');
    }
};
