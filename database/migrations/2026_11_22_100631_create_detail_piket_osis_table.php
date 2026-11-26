
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_piket_osis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_piket_osis_id')
                ->constrained('jadwal_piket_osis')
                ->cascadeOnDelete();

            $table->foreignId('anggota_osis_id')
                ->constrained('anggota_osis')
                ->restrictOnDelete();

            $table->string('keterangan', 255)->nullable();

            $table->timestamps();

            $table->unique(
                ['jadwal_piket_osis_id', 'anggota_osis_id'],
                'unique_anggota_dalam_jadwal'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_piket_osis');
    }
};
