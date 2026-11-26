
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_poin', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tahun_ajaran_id')
                ->constrained('tahun_ajaran')
                ->restrictOnDelete();

            $table->string('nama_periode', 100);

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->string('status', 20)->default('aktif');
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['tahun_ajaran_id', 'nama_periode'],
                'unique_periode_poin_tahun_ajaran'
            );

            $table->index(['tanggal_mulai', 'tanggal_selesai']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_poin');
    }
};
