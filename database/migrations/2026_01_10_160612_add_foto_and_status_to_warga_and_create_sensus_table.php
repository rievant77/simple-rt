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
        // Modify Warga Table
        if (!Schema::hasColumn('warga', 'foto')) {
            Schema::table('warga', function (Blueprint $table) {
                $table->string('foto')->nullable()->after('jenis_kelamin');
                $table->enum('status_kependudukan', ['menetap', 'pindah', 'meninggal'])->default('menetap')->after('status_tinggal');
            });
        }

        // Create Laporan Sensus Table
        if (!Schema::hasTable('laporan_sensus')) {
            Schema::create('laporan_sensus', function (Blueprint $table) {
                $table->id();
                $table->foreignId('warga_id')->constrained('warga')->onDelete('cascade');
                $table->enum('jenis', ['sakit', 'meninggal', 'pindah_keluar', 'pindah_masuk', 'lainnya']);
                $table->date('tanggal');
                $table->text('keterangan')->nullable();
                $table->string('bukti_foto')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_sensus');

        Schema::table('warga', function (Blueprint $table) {
            $table->dropColumn(['foto', 'status_kependudukan']);
        });
    }
};
