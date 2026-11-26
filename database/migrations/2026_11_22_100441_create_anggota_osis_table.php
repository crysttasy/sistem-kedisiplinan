
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota_osis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->restrictOnDelete();

            $table->foreignId('periode_osis_id')
                ->constrained('periode_osis')
                ->restrictOnDelete();

            $table->foreignId('jabatan_osis_id')
                ->nullable()
                ->constrained('jabatan_osis')
                ->restrictOnDelete();

            $table->foreignId('seksi_bidang_osis_id')
                ->nullable()
                ->constrained('seksi_bidang_osis')
                ->restrictOnDelete();

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            $table->string('status', 20)->default('aktif');

            $table->timestamps();

            $table->unique(
                ['siswa_id', 'periode_osis_id'],
                'unique_anggota_periode_osis'
            );

            $table->index(['periode_osis_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_osis');
    }
};
