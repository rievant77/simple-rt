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
        // Update enum to include 'alpa' and 'sakit', change 'tidak_hadir' to 'alpa'
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE kehadiran_ronda MODIFY COLUMN status ENUM('hadir', 'alpa', 'izin', 'sakit') DEFAULT 'hadir'");
        }

        // Migrate existing 'tidak_hadir' to 'alpa'
        DB::table('kehadiran_ronda')->where('status', 'tidak_hadir')->update(['status' => 'alpa']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE kehadiran_ronda MODIFY COLUMN status ENUM('hadir', 'tidak_hadir', 'izin') DEFAULT 'hadir'");
        }
    }
};
