<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kas_kegiatan_id')->constrained('kas_kegiatan')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('keterangan');
            $table->enum('jenis', ['masuk', 'keluar']);
            $table->decimal('nominal', 12, 0);
            $table->string('bukti')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_kegiatan');
    }
};
