<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bantuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warga_id')->constrained('warga')->onDelete('cascade');
            $table->enum('jenis', ['blt', 'bansos', 'pkh', 'bpnt', 'kip', 'kis', 'lainnya']);
            $table->string('jenis_lainnya')->nullable(); // jika jenis = lainnya
            $table->decimal('nominal', 12, 0)->nullable();
            $table->integer('bulan_mulai')->nullable();
            $table->integer('tahun_mulai');
            $table->integer('bulan_selesai')->nullable();
            $table->integer('tahun_selesai')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bantuan');
    }
};
