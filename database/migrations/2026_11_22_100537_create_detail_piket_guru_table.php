
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_piket_guru', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_piket_guru_id')
                ->constrained('jadwal_piket_guru')
                ->cascadeOnDelete();

            $table->foreignId('guru_id')
                ->constrained('guru')
                ->restrictOnDelete();

            $table->string('keterangan', 255)->nullable();

            $table->timestamps();

            $table->unique(
                ['jadwal_piket_guru_id', 'guru_id'],
                'unique_guru_dalam_jadwal'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_piket_guru');
    }
};
