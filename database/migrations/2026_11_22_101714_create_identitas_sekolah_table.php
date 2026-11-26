
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('identitas_sekolah', function (Blueprint $table) {
            $table->id();

            $table->string('nama_sekolah', 150);
            $table->string('npsn', 20)->nullable()->unique();

            $table->text('alamat')->nullable();
            $table->string('nomor_telepon', 20)->nullable();
            $table->string('email', 100)->nullable();

            $table->string('website', 150)->nullable();
            $table->string('logo', 500)->nullable();

            $table->string('status', 20)->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('identitas_sekolah');
    }
};
