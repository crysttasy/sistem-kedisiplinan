
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_pelanggaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laporan_pelanggaran_id')
                ->constrained('laporan_pelanggaran')
                ->cascadeOnDelete();

            $table->string('nama_file', 255);
            $table->string('path_file', 500);
            $table->string('jenis_file', 50)->nullable();
            $table->unsignedBigInteger('ukuran_file')->nullable();

            $table->timestamps();

            $table->index('laporan_pelanggaran_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_pelanggaran');
    }
};
