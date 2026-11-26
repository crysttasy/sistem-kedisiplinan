
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_pelanggaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laporan_pelanggaran_id')
                ->unique()
                ->constrained('laporan_pelanggaran')
                ->restrictOnDelete();

            $table->foreignId('pemeriksa_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('keputusan', 20);

            $table->text('catatan_pemeriksaan')->nullable();
            $table->text('alasan_penolakan')->nullable();

            $table->dateTime('waktu_pemeriksaan');

            $table->timestamps();

            $table->index(['pemeriksa_id', 'waktu_pemeriksaan']);
            $table->index('keputusan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_pelanggaran');
    }
};
