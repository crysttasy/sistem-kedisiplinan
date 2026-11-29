<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Surat menyimpan salinan wali kelas siswa saat diterbitkan, seperti penandatangan,
     * supaya surat lama tidak berubah ketika wali kelas berganti.
     */
    public function up(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->string('nama_wali_kelas', 150)->nullable()->after('nip_penandatangan');
            $table->string('nip_wali_kelas', 50)->nullable()->after('nama_wali_kelas');
            $table->string('jabatan_wali_kelas', 100)->nullable()->after('nip_wali_kelas');
        });
    }

    public function down(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->dropColumn(['nama_wali_kelas', 'nip_wali_kelas', 'jabatan_wali_kelas']);
        });
    }
};
