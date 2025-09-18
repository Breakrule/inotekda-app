<?php
namespace App\Policies;
use App\Models\Opd;
use App\Models\User;
class OpdPolicy
{
    // Hanya Super Admin yang bisa melakukan semua aksi
    public function before(User $user, string $ability): bool|null
    {
        return $user->isSuperAdmin() ? true : null;
    }
    public function viewAny(User $user): bool
    {
        return false;
    }
    public function create(User $user): bool
    {
        return false;
    }
    public function update(User $user, Opd $opd): bool
    {
        return false;
    }
    public function delete(User $user, Opd $opd): bool
    {
        return false;
    }
}