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
        Schema::create('template_berita_acara', function (Blueprint $table) {
            $table->id();
            $table->string('nama_template');
            $table->string('kategori'); // rapat_rt, rapat_rw, kegiatan, pemeriksaan, musyawarah, lainnya
            $table->text('konten_template'); // HTML content dengan placeholders
            $table->text('deskripsi')->nullable();
            $table->json('placeholder_info')->nullable(); // Info tentang placeholder yang tersedia
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_berita_acara');
    }
};
