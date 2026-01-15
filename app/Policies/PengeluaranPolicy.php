<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Pengeluaran;

class PengeluaranPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canManageKeuangan();
    }

    public function view(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->canManageKeuangan();
    }

    public function create(User $user): bool
    {
        return $user->canManageKeuangan();
    }

    public function update(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->canManageKeuangan();
    }

    public function delete(User $user, Pengeluaran $pengeluaran): bool
    {
        return $user->canManageKeuangan();
    }

    public function export(User $user): bool
    {
        return $user->canManageKeuangan();
    }
}
