<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            $table->decimal('terbayar', 12, 0)->default(0)->after('nominal');
        });

        DB::table('iuran')
            ->where('status', 'lunas')
            ->update(['terbayar' => DB::raw('nominal')]);
    }

    public function down(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            $table->dropColumn('terbayar');
        });
    }
};
