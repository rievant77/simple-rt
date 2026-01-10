<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluaran', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('keterangan');
            $table->decimal('nominal', 12, 0);
            $table->string('kategori')->nullable(); // Infrastruktur, Sosial, Operasional, dll
            $table->string('bukti')->nullable(); // path to uploaded image
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // siapa yang input
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluaran');
    }
};
