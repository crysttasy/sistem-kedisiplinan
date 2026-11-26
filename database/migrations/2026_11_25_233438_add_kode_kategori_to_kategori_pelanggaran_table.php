<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kategori_pelanggaran', function (Blueprint $table) {
            $table->string('kode_kategori', 10)->nullable()->unique()->after('nama_kategori');
        });

        // Kategori yang sudah ada diberi kode A, B, C, ... sesuai urutan id.
        $i = 0;
        foreach (DB::table('kategori_pelanggaran')->whereNull('deleted_at')->orderBy('id')->pluck('id') as $id) {
            DB::table('kategori_pelanggaran')->where('id', $id)->update([
                'kode_kategori' => $i < 26 ? chr(65 + $i) : 'K' . ($i - 25),
            ]);
            $i++;
        }
    }

    public function down(): void
    {
        Schema::table('kategori_pelanggaran', function (Blueprint $table) {
            $table->dropUnique(['kode_kategori']);
            $table->dropColumn('kode_kategori');
        });
    }
};