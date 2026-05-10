<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds 'pindah' status option to kehadiran_ronda for temporary schedule transfer.
     * Also adds fields to track the replacement date and completion status.
     */
    public function up(): void
    {
        // First, modify the status enum to include 'pindah'
        // MySQL requires recreating the column for enum changes
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE kehadiran_ronda MODIFY COLUMN status ENUM('hadir', 'alpa', 'izin', 'sakit', 'pindah') DEFAULT 'hadir'");
        }

        // Add fields for pindah jadwal tracking
        Schema::table('kehadiran_ronda', function (Blueprint $table) {
            // Date when replacement duty should be performed
            $table->date('pindah_ke_tanggal')->nullable()->after('keterangan');
            // Status of replacement duty
            $table->enum('status_pengganti', ['belum', 'selesai'])->nullable()->after('pindah_ke_tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kehadiran_ronda', function (Blueprint $table) {
            $table->dropColumn(['pindah_ke_tanggal', 'status_pengganti']);
        });

        // Revert status enum
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE kehadiran_ronda MODIFY COLUMN status ENUM('hadir', 'alpa', 'izin', 'sakit') DEFAULT 'hadir'");
        }
    }
};
