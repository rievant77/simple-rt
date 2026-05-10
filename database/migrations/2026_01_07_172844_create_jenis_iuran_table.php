<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_iuran', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Sampah, Keamanan, Sosial, dll
            $table->decimal('nominal', 12, 0)->default(0);
            $table->enum('periode', ['bulan', 'minggu', 'hari'])->default('bulan');
            $table->string('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_iuran');
    }
};
