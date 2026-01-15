<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Bantuan;

class BantuanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageWarga();
    }

    public function view(User $user, Bantuan $bantuan): bool
    {
        return $user->canManageWarga();
    }

    public function create(User $user): bool
    {
        return $user->canManageWarga();
    }

    public function update(User $user, Bantuan $bantuan): bool
    {
        return $user->canManageWarga();
    }

    public function delete(User $user, Bantuan $bantuan): bool
    {
        return $user->canManageWarga();
    }

    public function export(User $user): bool
    {
        return $user->canManageWarga();
    }
}
