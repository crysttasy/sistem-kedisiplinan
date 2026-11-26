<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('angkatan', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_angkatan')->unique();
            $table->unsignedSmallInteger('tahun_masuk')->unique();
            $table->string('status', 20)->default('aktif');
            $table->timestamps();
        });

        Schema::table('kelas', function (Blueprint $table) {
            $table->foreignId('angkatan_id')
                ->nullable()
                ->after('tingkat')
                ->constrained('angkatan')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('angkatan_id');
        });

        Schema::dropIfExists('angkatan');
    }
};