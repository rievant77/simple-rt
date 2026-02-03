<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\RolePermission;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'jabatan',
        'tanda_tangan',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role Helpers
    public function isSuperuser(): bool
    {
        return $this->role === 'superuser';
    }

    public function isKetuaRt(): bool
    {
        return $this->role === 'ketua_rt';
    }

    public function isWakilRt(): bool
    {
        return $this->role === 'wakil_rt';
    }

    public function isSekretaris(): bool
    {
        return $this->role === 'sekretaris';
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }

    protected function hasPermission(string $key): bool
    {
        $permission = RolePermission::getForRole($this->role);
        if ($permission) {
            return (bool) $permission->{$key};
        }

        $defaults = RolePermission::defaultForRole($this->role);
        return (bool) ($defaults[$key] ?? false);
    }

    // View Permission Helpers (Read-only access)
    public function canViewWarga(): bool
    {
        // If can manage, can also view
        return $this->hasPermission('view_warga') || $this->hasPermission('manage_warga');
    }

    public function canViewKeuangan(): bool
    {
        return $this->hasPermission('view_keuangan') || $this->hasPermission('manage_keuangan');
    }

    public function canViewSurat(): bool
    {
        return $this->hasPermission('view_surat') || $this->hasPermission('manage_surat');
    }

    public function canViewRonda(): bool
    {
        return $this->hasPermission('view_ronda') || $this->hasPermission('manage_ronda');
    }

    // Manage Permission Helpers (Full CRUD access)
    public function canManageWarga(): bool
    {
        return $this->hasPermission('manage_warga');
    }

    public function canManageKeuangan(): bool
    {
        return $this->hasPermission('manage_keuangan');
    }

    public function canManageSurat(): bool
    {
        return $this->hasPermission('manage_surat');
    }

    public function canManageRonda(): bool
    {
        return $this->hasPermission('manage_ronda');
    }

    public function canApproveSurat(): bool
    {
        return $this->hasPermission('approve_surat');
    }

    public function canManageUsers(): bool
    {
        return $this->hasPermission('manage_users');
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'superuser' => 'Superuser',
            'ketua_rt' => 'Ketua RT',
            'wakil_rt' => 'Wakil RT',
            'sekretaris' => 'Sekretaris',
            'bendahara' => 'Bendahara',
            default => $this->role,
        };
    }
}
