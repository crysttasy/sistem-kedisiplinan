
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_osis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tahun_ajaran_id')
                ->constrained('tahun_ajaran')
                ->restrictOnDelete();

            $table->string('nama_periode', 50);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();

            $table->string('status', 20)->default('aktif');
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['tahun_ajaran_id', 'nama_periode'],
                'unique_periode_osis'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_osis');
    }
};
