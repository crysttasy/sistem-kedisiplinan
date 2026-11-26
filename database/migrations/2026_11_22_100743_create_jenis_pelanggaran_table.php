
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_pelanggaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_pelanggaran_id')
                ->constrained('kategori_pelanggaran')
                ->restrictOnDelete();

            $table->string('kode_pelanggaran', 30)->unique();
            $table->string('nama_pelanggaran', 150);
            $table->text('deskripsi')->nullable();

            $table->string('tingkat_pelanggaran', 30)->nullable();
            $table->string('status', 20)->default('aktif');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['kategori_pelanggaran_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_pelanggaran');
    }
};
