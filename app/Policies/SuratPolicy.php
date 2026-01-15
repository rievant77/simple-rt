<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Surat;

class SuratPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageSurat();
    }

    public function view(User $user, Surat $surat): bool
    {
        return $user->canManageSurat();
    }

    public function create(User $user): bool
    {
        return $user->canManageSurat();
    }

    public function update(User $user, Surat $surat): bool
    {
        return $user->canManageSurat();
    }

    public function delete(User $user, Surat $surat): bool
    {
        return $user->canManageSurat();
    }

    /**
     * Determine whether the user can approve the surat.
     */
    public function approve(User $user, Surat $surat): bool
    {
        return $user->canApproveSurat();
    }

    public function print(User $user, Surat $surat): bool
    {
        return $user->canManageSurat();
    }
}
