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
            $table->string('keperluan')->nullable();
            $table->text('isi_surat')->nullable(); // untuk surat custom
            $table->string('kop_surat')->nullable(); // path to custom kop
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
