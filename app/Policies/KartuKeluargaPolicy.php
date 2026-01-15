<?php

namespace App\Policies;

use App\Models\User;
use App\Models\KartuKeluarga;

class KartuKeluargaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageWarga();
    }

    public function view(User $user, KartuKeluarga $kartuKeluarga): bool
    {
        return $user->canManageWarga();
    }

    public function create(User $user): bool
    {
        return $user->canManageWarga();
    }

    public function update(User $user, KartuKeluarga $kartuKeluarga): bool
    {
        return $user->canManageWarga();
    }

    public function delete(User $user, KartuKeluarga $kartuKeluarga): bool
    {
        return $user->canManageWarga();
    }

    public function import(User $user): bool
    {
        return $user->canManageWarga();
    }

    public function export(User $user): bool
    {
        return $user->canManageWarga();
    }
}
