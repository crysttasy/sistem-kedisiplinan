
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan_konsekuensi_detail', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aturan_konsekuensi_id')
                ->constrained('aturan_konsekuensi')
                ->cascadeOnDelete();

            $table->foreignId('konsekuensi_id')
                ->constrained('konsekuensi')
                ->restrictOnDelete();

            $table->boolean('is_utama')->default(false);
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['aturan_konsekuensi_id', 'konsekuensi_id'],
                'unique_aturan_konsekuensi_detail'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_konsekuensi_detail');
    }
};
