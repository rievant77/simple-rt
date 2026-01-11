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
        // Check if changes already applied
        if (Schema::hasColumn('jenis_iuran', 'periode') && Schema::hasColumn('iuran', 'minggu')) {
            return;
        }

        if (!Schema::hasColumn('jenis_iuran', 'periode')) {
            Schema::table('jenis_iuran', function (Blueprint $table) {
                $table->enum('periode', ['bulan', 'minggu'])->default('bulan')->after('nominal');
            });
        }

        if (!Schema::hasColumn('iuran', 'minggu')) {
            Schema::table('iuran', function (Blueprint $table) {
                // Drop FKs first because they rely on the index
                // Note: If FK names differ in DB, this might still fail.
                // Using generic approach if possible, but Laravel requires array or string.
                // Assuming standard names. If fail, we assume user DB is consistent with Laravel.
                $table->dropForeign(['kartu_keluarga_id']);
                $table->dropForeign(['jenis_iuran_id']);

                // Drop unique index
                $table->dropUnique('unique_iuran');

                // Add minggu column
                $table->integer('minggu')->default(0)->after('bulan');

                // Re-add FKs
                $table->foreign('kartu_keluarga_id')->references('id')->on('kartu_keluarga')->onDelete('cascade');
                $table->foreign('jenis_iuran_id')->references('id')->on('jenis_iuran')->onDelete('cascade');

                // Create new unique index
                $table->unique(['kartu_keluarga_id', 'jenis_iuran_id', 'bulan', 'tahun', 'minggu'], 'unique_iuran');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            $table->dropUnique('unique_iuran');
            $table->dropColumn('minggu');
            $table->unique(['kartu_keluarga_id', 'jenis_iuran_id', 'bulan', 'tahun'], 'unique_iuran');
        });

        Schema::table('jenis_iuran', function (Blueprint $table) {
            $table->dropColumn('periode');
        });
    }
};
