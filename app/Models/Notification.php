<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'icon',
        'link',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Helper Methods
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    // Get icon class based on type
    public function getIconClassAttribute(): string
    {
        return match ($this->type) {
            'info' => 'fas fa-info-circle text-blue-500',
            'warning' => 'fas fa-exclamation-triangle text-yellow-500',
            'success' => 'fas fa-check-circle text-green-500',
            'danger' => 'fas fa-times-circle text-red-500',
            default => 'fas fa-bell text-gray-500',
        };
    }

    // Get background class based on type
    public function getBgClassAttribute(): string
    {
        return match ($this->type) {
            'info' => 'bg-blue-100',
            'warning' => 'bg-yellow-100',
            'success' => 'bg-green-100',
            'danger' => 'bg-red-100',
            default => 'bg-gray-100',
        };
    }

    // Static helper to create notifications
    public static function notify(int $userId, string $title, string $message, string $type = 'info', ?string $link = null, string $icon = 'fa-bell'): self
    {
        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'icon' => $icon,
            'link' => $link,
        ]);
    }

    // Notify all users with specific role
    public static function notifyAll(string $title, string $message, string $type = 'info', ?string $link = null): void
    {
        $users = User::all();
        foreach ($users as $user) {
            self::notify($user->id, $title, $message, $type, $link);
        }
    }
}
