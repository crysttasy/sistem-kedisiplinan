
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bobot_poin', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jenis_pelanggaran_id')
                ->constrained('jenis_pelanggaran')
                ->restrictOnDelete();

            $table->unsignedInteger('nilai_poin');

            $table->date('tanggal_mulai_berlaku');
            $table->date('tanggal_selesai_berlaku')->nullable();

            $table->text('keterangan')->nullable();

            $table->foreignId('dibuat_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(
                ['jenis_pelanggaran_id', 'tanggal_mulai_berlaku'],
                'idx_bobot_jenis_mulai'
            );

            $table->index(
                ['jenis_pelanggaran_id', 'tanggal_selesai_berlaku'],
                'idx_bobot_jenis_selesai'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bobot_poin');
    }
};
