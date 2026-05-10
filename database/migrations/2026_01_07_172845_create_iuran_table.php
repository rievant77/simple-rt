<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iuran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kartu_keluarga_id')->constrained('kartu_keluarga')->onDelete('cascade');
            $table->foreignId('jenis_iuran_id')->constrained('jenis_iuran')->onDelete('cascade');
            $table->integer('bulan'); // 1-12
            $table->integer('tahun');
            $table->integer('minggu')->default(0);
            $table->date('tanggal')->nullable();
            $table->decimal('nominal', 12, 0);
            $table->enum('status', ['lunas', 'belum_bayar'])->default('belum_bayar');
            $table->date('tanggal_bayar')->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->unique(['kartu_keluarga_id', 'jenis_iuran_id', 'bulan', 'tahun', 'minggu', 'tanggal'], 'unique_iuran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iuran');
    }
};
