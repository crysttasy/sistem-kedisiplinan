
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penandatangan_surat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                ->nullable()
                ->constrained('guru')
                ->restrictOnDelete();

            $table->string('nama_penandatangan', 150);
            $table->string('jabatan', 100);

            $table->string('nip', 30)->nullable();
            $table->string('pangkat_golongan', 50)->nullable();

            $table->date('tanggal_mulai_berlaku');
            $table->date('tanggal_selesai_berlaku')->nullable();

            $table->string('status', 20)->default('aktif');

            $table->timestamps();

            $table->index(['jabatan', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penandatangan_surat');
    }
};
