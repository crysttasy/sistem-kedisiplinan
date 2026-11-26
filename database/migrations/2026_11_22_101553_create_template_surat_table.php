
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('template_surat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jenis_surat_id')
                ->constrained('jenis_surat')
                ->restrictOnDelete();

            $table->string('nama_template', 150);
            $table->string('versi', 20)->default('1.0');

            $table->string('perihal', 200)->nullable();
            $table->longText('isi_template');

            $table->date('tanggal_mulai_berlaku');
            $table->date('tanggal_selesai_berlaku')->nullable();

            $table->string('status', 20)->default('aktif');

            $table->foreignId('dibuat_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['jenis_surat_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('template_surat');
    }
};
