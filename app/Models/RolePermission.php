<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class RolePermission extends Model
{
    protected $fillable = [
        'role',
        'view_warga',
        'view_keuangan',
        'view_surat',
        'manage_warga',
        'manage_keuangan',
        'manage_surat',
        'approve_surat',
        'manage_users',
    ];

    protected $casts = [
        'view_warga' => 'boolean',
        'view_keuangan' => 'boolean',
        'view_surat' => 'boolean',
        'manage_warga' => 'boolean',
        'manage_keuangan' => 'boolean',
        'manage_surat' => 'boolean',
        'approve_surat' => 'boolean',
        'manage_users' => 'boolean',
    ];

    public static function defaults(): array
    {
        return [
            'superuser' => [
                'view_warga' => true,
                'view_keuangan' => true,
                'view_surat' => true,
                'manage_warga' => true,
                'manage_keuangan' => true,
                'manage_surat' => true,
                'approve_surat' => true,
                'manage_users' => true,
            ],
            'ketua_rt' => [
                'view_warga' => true,
                'view_keuangan' => true,
                'view_surat' => true,
                'manage_warga' => false,
                'manage_keuangan' => false,
                'manage_surat' => false,
                'approve_surat' => true,
                'manage_users' => false,
            ],
            'wakil_rt' => [
                'view_warga' => true,
                'view_keuangan' => true,
                'view_surat' => true,
                'manage_warga' => false,
                'manage_keuangan' => false,
                'manage_surat' => false,
                'approve_surat' => true,
                'manage_users' => false,
            ],
            'sekretaris' => [
                'view_warga' => true,
                'view_keuangan' => false,
                'view_surat' => true,
                'manage_warga' => true,
                'manage_keuangan' => false,
                'manage_surat' => true,
                'approve_surat' => false,
                'manage_users' => false,
            ],
            'bendahara' => [
                'view_warga' => false,
                'view_keuangan' => true,
                'view_surat' => false,
                'manage_warga' => false,
                'manage_keuangan' => true,
                'manage_surat' => false,
                'approve_surat' => false,
                'manage_users' => false,
            ],
        ];
    }

    public static function defaultForRole(string $role): array
    {
        return static::defaults()[$role] ?? [
            'view_warga' => false,
            'view_keuangan' => false,
            'view_surat' => false,
            'manage_warga' => false,
            'manage_keuangan' => false,
            'manage_surat' => false,
            'approve_surat' => false,
            'manage_users' => false,
        ];
    }

    public static function getForRole(string $role): ?self
    {
        return Cache::remember("role_permissions.{$role}", 3600, function () use ($role) {
            return static::where('role', $role)->first();
        });
    }

    public static function clearCache(?string $role = null): void
    {
        if ($role) {
            Cache::forget("role_permissions.{$role}");
            return;
        }

        foreach (array_keys(static::defaults()) as $roleKey) {
            Cache::forget("role_permissions.{$roleKey}");
        }
    }
}
