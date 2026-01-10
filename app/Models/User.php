<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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

    public function isSekretaris(): bool
    {
        return $this->role === 'sekretaris';
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }

    // Permission Helpers
    public function canManageWarga(): bool
    {
        return in_array($this->role, ['superuser', 'sekretaris']);
    }

    public function canManageKeuangan(): bool
    {
        return in_array($this->role, ['superuser', 'bendahara']);
    }

    public function canManageSurat(): bool
    {
        return in_array($this->role, ['superuser', 'sekretaris']);
    }

    public function canApproveSurat(): bool
    {
        return in_array($this->role, ['superuser', 'ketua_rt']);
    }

    public function canManageUsers(): bool
    {
        return $this->role === 'superuser';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'superuser' => 'Superuser',
            'ketua_rt' => 'Ketua RT',
            'sekretaris' => 'Sekretaris',
            'bendahara' => 'Bendahara',
            default => $this->role,
        };
    }
}
