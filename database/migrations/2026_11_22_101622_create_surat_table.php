
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('template_surat_id')
                ->constrained('template_surat')
                ->restrictOnDelete();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->restrictOnDelete();

            $table->foreignId('dibuat_oleh')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('penandatangan_surat_id')
                ->nullable()
                ->constrained('penandatangan_surat')
                ->nullOnDelete();

            $table->string('nama_penandatangan', 150)->nullable();
            $table->string('jabatan_penandatangan', 100)->nullable();
            $table->string('nip_penandatangan', 30)->nullable();

            $table->string('nomor_surat', 100)->unique();
            $table->string('perihal', 200);

            $table->date('tanggal_surat');
            $table->longText('isi_surat');

            $table->string('file_surat', 500)->nullable();

            $table->string('status', 30)->default('draft');

            $table->dateTime('waktu_diterbitkan')->nullable();

            $table->timestamps();

            $table->index(['siswa_id', 'tanggal_surat']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
