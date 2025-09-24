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
     * Determine whether the user can update the model.
     * Diizinkan jika user adalah Super Admin ATAU pemilik inovasi.
     */
    public function update(User $user, Inovasi $inovasi): bool
    {
        // (DIUBAH) Paksa perbandingan sebagai integer untuk menghindari masalah tipe data
        return (int) $user->id === (int) $inovasi->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     * Diizinkan HANYA jika user adalah Super Admin.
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
