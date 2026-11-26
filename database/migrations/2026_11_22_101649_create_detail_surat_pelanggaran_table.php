
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_surat_pelanggaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('surat_id')
                ->constrained('surat')
                ->cascadeOnDelete();

            $table->foreignId('riwayat_pelanggaran_id')
                ->constrained('riwayat_pelanggaran')
                ->restrictOnDelete();

            $table->timestamps();

            $table->unique(
                ['surat_id', 'riwayat_pelanggaran_id'],
                'unique_surat_pelanggaran'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_surat_pelanggaran');
    }
};
