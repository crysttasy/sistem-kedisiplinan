
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan_osis', function (Blueprint $table) {
            $table->id();

            $table->string('nama_jabatan', 100)->unique();
            $table->text('deskripsi')->nullable();

            $table->unsignedInteger('urutan')->default(0);
            $table->string('status', 20)->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan_osis');
    }
};
