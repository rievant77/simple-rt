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
        Schema::create('warga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kartu_keluarga_id')->constrained('kartu_keluarga')->onDelete('cascade');

            // Data Pribadi
            $table->string('nik', 16)->unique();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('no_hp', 15)->nullable();
            $table->string('alamat')->nullable();
            $table->enum('status_tinggal', ['tetap', 'kontrak'])->default('tetap');
            $table->enum('status_kawin', ['belum_kawin', 'kawin', 'cerai_hidup', 'cerai_mati'])->default('belum_kawin');
            $table->boolean('is_kepala_keluarga')->default(false);
            $table->enum('hubungan_keluarga', ['kepala', 'istri', 'anak', 'menantu', 'cucu', 'orang_tua', 'lainnya'])->default('anak');

            // Data Ekonomi
            $table->string('pekerjaan')->nullable();
            $table->enum('status_pekerjaan', ['tetap', 'tidak_tetap', 'pengangguran'])->nullable();
            $table->enum('penghasilan', ['<500000', '500000-1000000', '1000000-2500000', '>2500000'])->nullable();

            // Kepemilikan Rumah
            $table->enum('status_rumah', ['milik_sendiri', 'sewa', 'dinas', 'menumpang'])->nullable();
            $table->string('bukti_kepemilikan')->nullable(); // SHM, AJB, Letter C
            $table->integer('luas_tanah')->nullable(); // dalam m2
            $table->integer('luas_bangunan')->nullable(); // dalam m2
            $table->enum('kondisi_bangunan', ['layak', 'kurang_layak', 'tidak_layak'])->nullable();

            // Kepemilikan Kendaraan
            $table->enum('kendaraan', ['tidak_ada', 'motor', 'mobil', 'motor_mobil'])->nullable();

            // Data Sosial
            $table->integer('jumlah_tanggungan')->default(0);
            $table->boolean('is_disabilitas')->default(false);
            $table->string('jenis_disabilitas')->nullable();
            $table->boolean('is_janda_duda')->default(false);

            // Kondisi Khusus
            $table->enum('kondisi_khusus', ['sehat', 'hamil', 'menyusui', 'sakit_kronis'])->default('sehat');

            // Foto
            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warga');
    }
};
