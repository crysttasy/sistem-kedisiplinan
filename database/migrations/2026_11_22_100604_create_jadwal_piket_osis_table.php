
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_piket_osis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('periode_osis_id')
                ->constrained('periode_osis')
                ->restrictOnDelete();

            $table->date('tanggal_piket');
            $table->string('nama_hari', 15)->nullable();

            $table->text('keterangan')->nullable();
            $table->string('status', 20)->default('aktif');

            $table->timestamps();

            $table->unique(
                ['periode_osis_id', 'tanggal_piket'],
                'unique_jadwal_piket_osis'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_piket_osis');
    }
};
