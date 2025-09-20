<?php

namespace App\Policies;

use App\Models\Inovasi;
use App\Models\User;

class InovasiPolicy
{
    /**
     * Determine whether the user can update the model.
     * Diizinkan jika user adalah Super Admin ATAU pemilik inovasi.
     */
    public function update(User $user, Inovasi $inovasi): bool
    {
        return $user->isSuperAdmin() || $user->id === $inovasi->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     * Diizinkan HANYA jika user adalah Super Admin.
     */
    public function delete(User $user, Inovasi $inovasi): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can approve the model.
     * Diizinkan HANYA jika user adalah Super Admin DAN semua dokumen wajib sudah terpenuhi.
     */
    public function approve(User $user, Inovasi $inovasi): bool
    {
        return $user->isSuperAdmin() && $inovasi->hasAllMandatoryDocuments();
    }
}