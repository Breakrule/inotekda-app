<?php

namespace App\Policies;

use App\Models\Inovasi;
use App\Models\User;

class InovasiPolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        if ($user->isSuperAdmin() && $ability !== 'approve') {
            return true;
        }
        return null;
    }

    /**
     * All authenticated users can create innovations.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Inovasi $inovasi): bool
    {
        // (DIUBAH) Paksa perbandingan sebagai integer untuk menghindari masalah tipe data
        return (int) $user->id === (int) $inovasi->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     * Super-admin bypass is handled in before(). Non-super-admins cannot delete.
     */
    public function delete(User $user, Inovasi $inovasi): bool
    {
        return false;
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
