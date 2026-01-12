<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelompok_rentan', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['balita_baru_lahir', 'ibu_hamil', 'disabilitas']);

            // Bisa terhubung ke warga yang sudah ada, atau NULL jika belum terdaftar
            $table->foreignId('warga_id')->nullable()->constrained('warga')->nullOnDelete();

            // Jika tidak ada warga_id, simpan data manual
            $table->string('nama')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('nama_ayah')->nullable();
            $table->string('alamat')->nullable();
            $table->string('no_hp_keluarga')->nullable();

            // Khusus ibu hamil
            $table->date('tanggal_hpht')->nullable(); // Hari Pertama Haid Terakhir
            $table->date('perkiraan_lahir')->nullable();
            $table->enum('status_kehamilan', ['hamil', 'melahirkan', 'keguguran'])->nullable();

            // Khusus disabilitas
            $table->string('jenis_disabilitas')->nullable();
            $table->text('keterangan_disabilitas')->nullable();

            // Umum
            $table->text('catatan')->nullable();
            $table->date('tanggal_pendaftaran');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelompok_rentan');
    }
};
