<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            // tipe: personal (untuk 1 warga) atau publik (untuk semua warga)
            $table->enum('tipe', ['personal', 'publik'])->default('personal')->after('jenis');
            // subjek untuk surat publik (judul undangan/pengumuman)
            $table->string('subjek')->nullable()->after('tipe');
            // tempat acara untuk undangan
            $table->string('tempat_acara')->nullable()->after('subjek');
            // waktu acara untuk undangan
            $table->datetime('waktu_acara')->nullable()->after('tempat_acara');
        });
    }

    public function down(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->dropColumn(['tipe', 'subjek', 'tempat_acara', 'waktu_acara']);
        });
    }
};
