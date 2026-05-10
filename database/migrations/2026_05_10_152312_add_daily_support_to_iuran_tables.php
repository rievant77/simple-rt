<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update Jenis Iuran Enum
        // Using raw statement for better compatibility with different DB engines when changing enum
        DB::statement("ALTER TABLE jenis_iuran MODIFY COLUMN periode ENUM('bulan', 'minggu', 'hari') DEFAULT 'bulan'");

        Schema::table('iuran', function (Blueprint $table) {
            if (!Schema::hasColumn('iuran', 'tanggal')) {
                $table->date('tanggal')->nullable()->after('minggu');
            }
            
            // Drop old unique index and add new one that includes tanggal
            // We use a try-catch or check to avoid errors if index names differ
            try {
                $table->dropUnique('unique_iuran');
            } catch (\Exception $e) {
                // Index might not exist with this name
            }
            
            $table->unique(['kartu_keluarga_id', 'jenis_iuran_id', 'bulan', 'tahun', 'minggu', 'tanggal'], 'unique_iuran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            try {
                $table->dropUnique('unique_iuran');
            } catch (\Exception $e) {}
            
            $table->dropColumn('tanggal');
            $table->unique(['kartu_keluarga_id', 'jenis_iuran_id', 'bulan', 'tahun', 'minggu'], 'unique_iuran');
        });

        DB::statement("ALTER TABLE jenis_iuran MODIFY COLUMN periode ENUM('bulan', 'minggu') DEFAULT 'bulan'");
    }
};
