<?php

namespace App\Policies;

use App\Models\Inovasi;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class InovasiPolicy
{
    // Super Admin bisa melakukan segalanya
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        return null;
    }

    // User hanya bisa mengedit inovasi miliknya sendiri
    public function update(User $user, Inovasi $inovasi): bool
    {
        return $user->id === $inovasi->user_id;
    }

    // User tidak bisa menghapus, hanya admin
    public function delete(User $user, Inovasi $inovasi): bool
    {
        return false; // Di-handle oleh before() untuk admin
    }

    // Hanya admin yang bisa menyetujui
    public function approve(User $user, Inovasi $inovasi): bool
    {
         return false; // Di-handle oleh before() untuk admin
    }
}
