<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['superuser', 'ketua_rt', 'sekretaris', 'bendahara'])->default('sekretaris')->after('email');
            $table->string('jabatan')->nullable()->after('role');
            $table->string('tanda_tangan')->nullable()->after('jabatan'); // path to signature image
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'jabatan', 'tanda_tangan']);
        });
    }
};
