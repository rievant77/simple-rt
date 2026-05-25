<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iuran_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('iuran_id')->constrained('iuran')->cascadeOnDelete();
            $table->foreignId('iuran_referensi_id')->nullable()->constrained('iuran')->nullOnDelete();
            $table->decimal('jumlah', 12, 0);
            $table->date('tanggal_bayar');
            $table->string('catatan')->nullable();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iuran_pembayaran');
    }
};
