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
        // Add status_kependudukan if not exists
        if (!Schema::hasColumn('warga', 'status_kependudukan')) {
            Schema::table('warga', function (Blueprint $table) {
                $table->enum('status_kependudukan', ['menetap', 'pindah', 'meninggal'])->default('menetap')->after('status_tinggal');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('warga', 'status_kependudukan')) {
            Schema::table('warga', function (Blueprint $table) {
                $table->dropColumn('status_kependudukan');
            });
        }
    }
};
