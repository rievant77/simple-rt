<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Master jadwal ronda
        Schema::create('jadwal_ronda', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // "Jadwal Ronda Januari 2026"
            $table->date('periode_mulai');
            $table->date('periode_selesai')->nullable();
            $table->time('waktu_mulai')->default('22:00');
            $table->time('waktu_selesai')->default('05:00');
            $table->string('lokasi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Anggota ronda per malam
        Schema::create('anggota_ronda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_ronda_id')->constrained('jadwal_ronda')->cascadeOnDelete();
            $table->foreignId('warga_id')->constrained('warga')->cascadeOnDelete();
            $table->enum('hari_malam', ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']);
            $table->unsignedTinyInteger('urutan')->default(1); // 1-9
            $table->boolean('is_piket')->default(false); // Untuk highlight
            $table->timestamps();

            $table->unique(['jadwal_ronda_id', 'warga_id', 'hari_malam'], 'unique_anggota_per_malam');
        });

        // Record kehadiran per tanggal
        Schema::create('kehadiran_ronda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_ronda_id')->constrained('anggota_ronda')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'alpa', 'izin', 'sakit', 'pindah'])->default('hadir');
            $table->timestamp('waktu_hadir')->nullable();
            $table->text('keterangan')->nullable();
            $table->date('pindah_ke_tanggal')->nullable();
            $table->enum('status_pengganti', ['belum', 'selesai'])->nullable();
            $table->timestamps();

            $table->unique(['anggota_ronda_id', 'tanggal'], 'unique_kehadiran_per_tanggal');
        });

        // Denda ketidakhadiran
        Schema::create('denda_ronda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kehadiran_ronda_id')->constrained('kehadiran_ronda')->cascadeOnDelete();
            $table->foreignId('warga_id')->constrained('warga')->cascadeOnDelete();
            $table->decimal('nominal', 12, 2)->default(10000);
            $table->enum('status', ['belum_bayar', 'lunas'])->default('belum_bayar');
            $table->enum('metode_bayar', ['uang', 'beras'])->nullable();
            $table->enum('penggunaan', ['kebutuhan_ronda', 'kas'])->default('kebutuhan_ronda');
            $table->date('tanggal_bayar')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denda_ronda');
        Schema::dropIfExists('kehadiran_ronda');
        Schema::dropIfExists('anggota_ronda');
        Schema::dropIfExists('jadwal_ronda');
    }
};
