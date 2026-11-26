
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan_konsekuensi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('periode_poin_id')
                ->constrained('periode_poin')
                ->restrictOnDelete();

            $table->string('nama_aturan', 100);

            $table->unsignedInteger('poin_minimum');
            $table->unsignedInteger('poin_maksimum')->nullable();

            $table->text('deskripsi')->nullable();
            $table->string('status', 20)->default('aktif');

            $table->timestamps();

            $table->unique(
                ['periode_poin_id', 'nama_aturan'],
                'unique_nama_aturan_periode'
            );

            $table->index(
                ['periode_poin_id', 'poin_minimum', 'poin_maksimum'],
                'idx_aturan_konsekuensi_poin'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_konsekuensi');
    }
};
