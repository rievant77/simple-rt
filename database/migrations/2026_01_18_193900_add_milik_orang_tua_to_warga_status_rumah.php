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
        // Update status_rumah ENUM to include milik_orang_tua
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE warga MODIFY COLUMN status_rumah ENUM('milik_sendiri', 'milik_orang_tua', 'sewa', 'dinas', 'menumpang') NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE warga MODIFY COLUMN status_rumah ENUM('milik_sendiri', 'sewa', 'dinas', 'menumpang') NULL");
        }
    }
};
