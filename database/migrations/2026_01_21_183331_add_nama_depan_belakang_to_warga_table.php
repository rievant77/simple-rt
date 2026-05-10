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
        Schema::table('warga', function (Blueprint $table) {
            $table->string('nama_depan')->after('nik')->nullable();
            $table->string('nama_belakang')->after('nama_depan')->nullable();
        });

        // Migrate existing data: split 'nama' into nama_depan and nama_belakang
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                UPDATE warga
                SET nama_depan = CASE
                        WHEN LOCATE(' ', nama) > 0 THEN SUBSTRING_INDEX(nama, ' ', 1)
                        ELSE nama
                    END,
                    nama_belakang = CASE
                        WHEN LOCATE(' ', nama) > 0 THEN TRIM(SUBSTRING(nama, LOCATE(' ', nama) + 1))
                        ELSE ''
                    END
            ");
        } else {
            // PHP fallback for SQLite or other drivers
            DB::table('warga')->chunkById(100, function ($wargas) {
                foreach ($wargas as $warga) {
                    $parts = explode(' ', $warga->nama, 2);
                    DB::table('warga')->where('id', $warga->id)->update([
                        'nama_depan' => $parts[0],
                        'nama_belakang' => $parts[1] ?? '',
                    ]);
                }
            });
        }

        // Make nama_depan required after data migration
        Schema::table('warga', function (Blueprint $table) {
            $table->string('nama_depan')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warga', function (Blueprint $table) {
            $table->dropColumn(['nama_depan', 'nama_belakang']);
        });
    }
};
