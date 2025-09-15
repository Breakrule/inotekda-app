<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Hanya Super Admin yang bisa melakukan semua aksi manajemen pengguna.
     */
    private function isSuperAdmin(User $user): bool
    {
        return $user->role === 'super-admin';
    }

    public function viewAny(User $user): bool
    {
        return $this->isSuperAdmin($user);
    }

    public function create(User $user): bool
    {
        return $this->isSuperAdmin($user);
    }

    public function update(User $user, User $model): bool
    {
        return $this->isSuperAdmin($user);
    }

    public function delete(User $user, User $model): bool
    {
        // Super admin tidak boleh menghapus akunnya sendiri
        if ($user->id === $model->id) {
            return false;
        }
        return $this->isSuperAdmin($user);
    }
}