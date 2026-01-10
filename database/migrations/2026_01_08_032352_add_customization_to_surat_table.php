<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->string('font_type')->default('Times New Roman')->after('kop_surat');
            $table->string('nama_penandatangan')->nullable()->after('font_type');
            $table->string('jabatan_penandatangan')->default('Ketua RT 05 RW 02')->after('nama_penandatangan');
            $table->string('nama_rt')->default('RT 05')->after('jabatan_penandatangan');
            $table->string('nama_rw')->default('RW 02')->after('nama_rt');
            $table->string('nama_kelurahan')->default('Kelurahan Contoh')->after('nama_rw');
            $table->string('nama_kecamatan')->default('Kecamatan Sampel')->after('nama_kelurahan');
            $table->string('alamat_sekretariat')->nullable()->after('nama_kecamatan');
        });
    }

    public function down(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            $table->dropColumn([
                'font_type',
                'nama_penandatangan',
                'jabatan_penandatangan',
                'nama_rt',
                'nama_rw',
                'nama_kelurahan',
                'nama_kecamatan',
                'alamat_sekretariat',
            ]);
        });
    }
};
