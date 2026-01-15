<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Iuran;

class IuranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageKeuangan();
    }

    public function view(User $user, Iuran $iuran): bool
    {
        return $user->canManageKeuangan();
    }

    public function create(User $user): bool
    {
        return $user->canManageKeuangan();
    }

    public function update(User $user, Iuran $iuran): bool
    {
        return $user->canManageKeuangan();
    }

    public function delete(User $user, Iuran $iuran): bool
    {
        return $user->canManageKeuangan();
    }

    public function export(User $user): bool
    {
        return $user->canManageKeuangan();
    }
}
