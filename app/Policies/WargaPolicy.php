<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Warga;

class WargaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->canViewWarga();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Warga $warga): bool
    {
        return $user->canViewWarga();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->canManageWarga();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Warga $warga): bool
    {
        return $user->canManageWarga();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Warga $warga): bool
    {
        return $user->canManageWarga();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Warga $warga): bool
    {
        return $user->canManageWarga();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Warga $warga): bool
    {
        return $user->canManageWarga();
    }

    /**
     * Determine whether the user can import warga data.
     */
    public function import(User $user): bool
    {
        return $user->canManageWarga();
    }

    /**
     * Determine whether the user can bulk delete warga data.
     */
    public function bulkDelete(User $user): bool
    {
        return $user->canManageWarga();
    }

    /**
     * Determine whether the user can export warga data.
     */
    public function export(User $user): bool
    {
        return $user->canViewWarga();
    }
}
