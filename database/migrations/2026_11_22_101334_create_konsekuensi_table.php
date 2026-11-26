
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsekuensi', function (Blueprint $table) {
            $table->id();

            $table->string('kode_konsekuensi', 30)->unique();
            $table->string('nama_konsekuensi', 150);

            $table->text('deskripsi')->nullable();
            $table->string('tingkat', 30)->nullable();

            $table->string('status', 20)->default('aktif');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsekuensi');
    }
};
