<?php

namespace App\Policies;

use App\Models\SupportingDocument;
use App\Models\User;

class SupportingDocumentPolicy
{
    /**
     * Izinkan aksi jika pengguna bisa meng-update inovasi induknya.
     */
    private function canUpdateParentInovasi(User $user, SupportingDocument $document): bool
    {
        // Gunakan InovasiPolicy untuk memeriksa izin
        return $user->can('update', $document->inovasi);
    }

    /**
     * Pengguna bisa melihat daftar dokumen jika mereka bisa meng-update inovasi.
     */
    public function viewAny(User $user, SupportingDocument $document): bool
    {
        return $this->canUpdateParentInovasi($user, $document);
    }

    /**
     * Pengguna bisa membuat dokumen baru jika mereka bisa meng-update inovasi.
     */
    public function create(User $user, SupportingDocument $document): bool
    {
        return $this->canUpdateParentInovasi($user, $document);
    }

    /**
     * Pengguna bisa menghapus dokumen jika mereka bisa meng-update inovasi.
     */
    public function delete(User $user, SupportingDocument $document): bool
    {
        return $this->canUpdateParentInovasi($user, $document);
    }
}