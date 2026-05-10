<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->foreignId('warga_id')->nullable()->constrained('warga')->onDelete('set null');
            $table->enum('jenis', ['pengantar_domisili', 'pengantar_ktp', 'keterangan_tidak_mampu', 'pengantar_nikah', 'skds', 'undangan', 'pemberitahuan', 'lainnya']);
            $table->enum('tipe', ['personal', 'publik'])->default('personal');
            $table->string('subjek')->nullable();
            $table->string('tempat_acara')->nullable();
            $table->datetime('waktu_acara')->nullable();
            $table->text('keperluan')->nullable();
            $table->text('isi_surat')->nullable(); // untuk surat custom
            $table->string('kop_surat')->nullable(); // path to custom kop
            $table->string('font_type')->default('Times New Roman');
            $table->string('nama_penandatangan')->nullable();
            $table->string('jabatan_penandatangan')->default('Ketua RT 05 RW 02');
            $table->enum('penandatangan', ['ketua', 'wakil', 'keduanya'])->default('ketua');
            $table->string('nama_rt')->default('RT 05');
            $table->string('nama_rw')->default('RW 02');
            $table->string('nama_kelurahan')->default('Kelurahan Contoh');
            $table->string('nama_kecamatan')->default('Kecamatan Sampel');
            $table->string('alamat_sekretariat')->nullable();
            $table->date('tanggal_surat');
            $table->date('berlaku_sampai')->nullable(); // untuk SKDS
            $table->enum('status', ['draft', 'menunggu_approval', 'approved', 'rejected'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->string('file_pdf')->nullable(); // path to generated PDF
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat');
    }
};
