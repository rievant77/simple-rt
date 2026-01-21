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
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->boolean('view_warga')->default(false)->after('role');
            $table->boolean('view_keuangan')->default(false)->after('view_warga');
            $table->boolean('view_surat')->default(false)->after('view_keuangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropColumn(['view_warga', 'view_keuangan', 'view_surat']);
        });
    }
};
