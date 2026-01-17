<?php

namespace App\Http\Controllers;

use App\Models\RolePermission;
use Illuminate\Http\Request;

class RolePermissionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if (!$user || !$user->canManageUsers()) {
            abort(403);
        }

        $roles = [
            'superuser' => 'Superuser',
            'ketua_rt' => 'Ketua RT',
            'wakil_rt' => 'Wakil RT',
            'sekretaris' => 'Sekretaris',
            'bendahara' => 'Bendahara',
        ];

        $permissions = RolePermission::whereIn('role', array_keys($roles))
            ->get()
            ->keyBy('role');

        return view('admin.users.permissions', compact('roles', 'permissions'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        if (!$user || !$user->canManageUsers()) {
            abort(403);
        }

        $request->validate([
            'permissions' => 'array',
        ]);

        $roles = ['superuser', 'ketua_rt', 'wakil_rt', 'sekretaris', 'bendahara'];
        foreach ($roles as $role) {
            $values = $request->input("permissions.{$role}", []);

            $payload = [
                'manage_warga' => array_key_exists('manage_warga', $values),
                'manage_keuangan' => array_key_exists('manage_keuangan', $values),
                'manage_surat' => array_key_exists('manage_surat', $values),
                'approve_surat' => array_key_exists('approve_surat', $values),
                'manage_users' => array_key_exists('manage_users', $values),
            ];

            RolePermission::updateOrCreate(['role' => $role], $payload);
            RolePermission::clearCache($role);
        }

        return redirect()->route('role-permissions.index')->with('success', 'Hak akses role berhasil diperbarui.');
    }
}
