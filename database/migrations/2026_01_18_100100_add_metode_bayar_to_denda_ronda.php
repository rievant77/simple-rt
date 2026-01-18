<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('denda_ronda', function (Blueprint $table) {
            $table->enum('metode_bayar', ['uang', 'beras'])->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('denda_ronda', function (Blueprint $table) {
            $table->dropColumn('metode_bayar');
        });
    }
};
