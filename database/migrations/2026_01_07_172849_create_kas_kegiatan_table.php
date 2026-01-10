<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // HUT RI, Ramadhan, Kurban, dll
            $table->string('deskripsi')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->decimal('saldo_awal', 12, 0)->default(0);
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // PIC
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_kegiatan');
    }
};
