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
        Schema::table('pengeluaran', function (Blueprint $table) {
            // Add judul column if not exists
            if (!Schema::hasColumn('pengeluaran', 'judul')) {
                $table->string('judul')->nullable()->after('id');
            }

            // Rename bukti to bukti_foto if bukti exists
            if (Schema::hasColumn('pengeluaran', 'bukti') && !Schema::hasColumn('pengeluaran', 'bukti_foto')) {
                $table->renameColumn('bukti', 'bukti_foto');
            }

            // Add bukti_foto if neither exists
            if (!Schema::hasColumn('pengeluaran', 'bukti') && !Schema::hasColumn('pengeluaran', 'bukti_foto')) {
                $table->string('bukti_foto')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengeluaran', function (Blueprint $table) {
            if (Schema::hasColumn('pengeluaran', 'judul')) {
                $table->dropColumn('judul');
            }
            if (Schema::hasColumn('pengeluaran', 'bukti_foto')) {
                $table->renameColumn('bukti_foto', 'bukti');
            }
        });
    }
};
