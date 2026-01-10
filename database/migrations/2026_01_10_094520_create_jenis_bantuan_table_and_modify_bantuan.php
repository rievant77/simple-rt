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
        // 1. Create Master Table
        Schema::create('jenis_bantuan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 2. Seed Default Data
        $defaults = [
            ['nama' => 'BLT', 'keterangan' => 'Bantuan Langsung Tunai'],
            ['nama' => 'Sembako', 'keterangan' => 'Paket Sembako'],
            ['nama' => 'PKH', 'keterangan' => 'Program Keluarga Harapan'],
            ['nama' => 'BPNT', 'keterangan' => 'Bantuan Pangan Non Tunai'],
            ['nama' => 'KIP', 'keterangan' => 'Kartu Indonesia Pintar'],
            ['nama' => 'KIS', 'keterangan' => 'Kartu Indonesia Sehat'],
            ['nama' => 'Lainnya', 'keterangan' => 'Lain-lain'],
        ];

        // We use DB facade to insert because Model might not be ready or safe in migration
        DB::table('jenis_bantuan')->insert($defaults);

        // 3. Modify `bantuan` table `jenis` column
        // We need to change it from enum to string to allow dynamic values (fetched from master table)
        // Note: DBAL is required for changing columns, or we can just use raw SQL for ENUM change if needed.
        // But Laravel 11 usually handles it well.
        // Strategy: Add new string column, copy data (if any), drop old enum?
        // Or just modify. modifying enum to string is generally safe.
        Schema::table('bantuan', function (Blueprint $table) {
            $table->string('jenis')->change();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_bantuan');

        // Reverting enum is complex because we need to know exact values.
        // For now, we will just keep it as string in rollback or try to revert if strictly needed.
        Schema::table('bantuan', function (Blueprint $table) {
            // $table->enum('jenis', ['blt', 'bansos', 'pkh', 'bpnt', 'kip', 'kis', 'lainnya'])->change();
        });
    }
};
