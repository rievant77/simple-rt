<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Modify the role enum to include wakil_rt
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superuser', 'ketua_rt', 'wakil_rt', 'sekretaris', 'bendahara') DEFAULT 'sekretaris'");
        }
    }

    public function down(): void
    {
        // Revert back
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superuser', 'ketua_rt', 'sekretaris', 'bendahara') DEFAULT 'sekretaris'");
        }
    }
};
