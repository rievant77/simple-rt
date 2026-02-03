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
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->boolean('view_ronda')->default(false)->after('view_surat');
            $table->boolean('manage_ronda')->default(false)->after('manage_surat');
        });

        // Update existing roles with appropriate permissions
        // RT and Wakil RT get full ronda access
        DB::table('role_permissions')
            ->whereIn('role', ['superuser', 'ketua_rt', 'wakil_rt'])
            ->update([
                'view_ronda' => true,
                'manage_ronda' => true,
            ]);

        // Sekretaris can view ronda but not manage
        DB::table('role_permissions')
            ->where('role', 'sekretaris')
            ->update([
                'view_ronda' => true,
                'manage_ronda' => false,
            ]);

        // Bendahara has no ronda access by default
        DB::table('role_permissions')
            ->where('role', 'bendahara')
            ->update([
                'view_ronda' => false,
                'manage_ronda' => false,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropColumn(['view_ronda', 'manage_ronda']);
        });
    }
};
