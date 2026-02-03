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
        Schema::table('denda_ronda', function (Blueprint $table) {
            // penggunaan: untuk apa denda ini digunakan
            // - 'kebutuhan_ronda': untuk kebutuhan ronda malam itu (default, tidak masuk kas)
            // - 'kas': dimasukkan ke kas kegiatan
            $table->enum('penggunaan', ['kebutuhan_ronda', 'kas'])
                ->default('kebutuhan_ronda')
                ->after('metode_bayar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('denda_ronda', function (Blueprint $table) {
            $table->dropColumn('penggunaan');
        });
    }
};
