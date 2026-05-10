<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create Master Table (merged from 2026_01_10_094520)
        Schema::create('jenis_bantuan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 2. Seed Default Data (merged from 2026_01_10_094520)
        $defaults = [
            ['nama' => 'BLT', 'keterangan' => 'Bantuan Langsung Tunai'],
            ['nama' => 'Sembako', 'keterangan' => 'Paket Sembako'],
            ['nama' => 'PKH', 'keterangan' => 'Program Keluarga Harapan'],
            ['nama' => 'BPNT', 'keterangan' => 'Bantuan Pangan Non Tunai'],
            ['nama' => 'KIP', 'keterangan' => 'Kartu Indonesia Pintar'],
            ['nama' => 'KIS', 'keterangan' => 'Kartu Indonesia Sehat'],
            ['nama' => 'Lainnya', 'keterangan' => 'Lain-lain'],
        ];
        \DB::table('jenis_bantuan')->insert($defaults);

        Schema::create('bantuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warga_id')->constrained('warga')->onDelete('cascade');
            $table->string('jenis');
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
