<?php

use App\Models\RolePermission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('role')->unique();
            $table->boolean('view_warga')->default(false);
            $table->boolean('view_keuangan')->default(false);
            $table->boolean('view_surat')->default(false);
            $table->boolean('manage_warga')->default(false);
            $table->boolean('manage_keuangan')->default(false);
            $table->boolean('manage_surat')->default(false);
            $table->boolean('approve_surat')->default(false);
            $table->boolean('manage_users')->default(false);
            $table->timestamps();
        });

        $defaults = RolePermission::defaults();
        $now = now();
        $rows = [];
        foreach ($defaults as $role => $permissions) {
            $rows[] = array_merge(['role' => $role, 'created_at' => $now, 'updated_at' => $now], $permissions);
        }

        DB::table('role_permissions')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
