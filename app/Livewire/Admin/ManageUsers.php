<?php

namespace App\Livewire\Admin;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Kelola Pengguna & OPD')]
#[Layout('layouts.app')]
class ManageUsers extends Component
{
    use WithPagination;

    #[Url]
    public string $activeTab = 'users';

    public string $userSearch = '';
    public string $opdSearch = '';

    // Delete confirmation state
    public ?int $deleteUserId = null;
    public string $deleteUserName = '';
    public ?int $deleteOpdId = null;
    public string $deleteOpdName = '';

    // Feedback toast
    public bool $showFeedback = false;
    public string $feedbackMessage = '';
    public string $feedbackType = 'success';

    public function updatedUserSearch(): void
    {
        $this->resetPage('page');
    }

    public function updatedOpdSearch(): void
    {
        $this->resetPage('opd_page');
    }

    public function switchTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function confirmDeleteUser(int $userId, string $userName): void
    {
        $this->deleteUserId = $userId;
        $this->deleteUserName = $userName;
    }

    public function deleteUser(): void
    {
        $user = User::find($this->deleteUserId);
        if (!$user) {
            $this->showFeedback('Pengguna tidak ditemukan.', 'error');
            $this->deleteUserId = null;
            return;
        }

        Gate::authorize('delete', $user);

        if (auth()->id() === $user->id) {
            $this->showFeedback('Tidak dapat menghapus akun Anda sendiri.', 'error');
            $this->deleteUserId = null;
            return;
        }

        $user->delete();
        $this->deleteUserId = null;
        $this->deleteUserName = '';
        $this->showFeedback("Pengguna '{$user->name}' berhasil dihapus.", 'success');
    }

    public function confirmDeleteOpd(int $opdId, string $opdName): void
    {
        $this->deleteOpdId = $opdId;
        $this->deleteOpdName = $opdName;
    }

    public function deleteOpd(): void
    {
        Gate::authorize('delete', Opd::class);

        $opd = Opd::find($this->deleteOpdId);
        if (!$opd) {
            $this->showFeedback('OPD tidak ditemukan.', 'error');
            $this->deleteOpdId = null;
            return;
        }

        $userCount = User::where('nama_opd', $opd->name)->count();
        $inovasiCount = \App\Models\Inovasi::where('nama_opd', $opd->name)->count();

        if ($userCount > 0 || $inovasiCount > 0) {
            $this->showFeedback(
                "OPD '{$opd->name}' tidak bisa dihapus: masih memiliki {$userCount} pengguna dan {$inovasiCount} inovasi terkait.",
                'error'
            );
            $this->deleteOpdId = null;
            return;
        }

        $opd->delete();
        $this->deleteOpdId = null;
        $this->deleteOpdName = '';
        $this->showFeedback("OPD '{$opd->name}' berhasil dihapus.", 'success');
    }

    public function mount(): void
    {
        Gate::authorize('viewAny', User::class);

        if (session()->has('success')) {
            $this->showFeedback(session('success'), 'success');
        }
        if (session()->has('error')) {
            $this->showFeedback(session('error'), 'error');
        }
    }

    private function showFeedback(string $message, string $type = 'success'): void
    {
        $this->feedbackMessage = $message;
        $this->feedbackType = $type;
        $this->showFeedback = true;
    }

    public function dismissFeedback(): void
    {
        $this->showFeedback = false;
    }

    public function render()
    {
        $users = User::query()
            ->when($this->userSearch, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('name', 'like', "%{$this->userSearch}%")
                        ->orWhere('email', 'like', "%{$this->userSearch}%")
                        ->orWhere('nama_opd', 'like', "%{$this->userSearch}%");
                });
            })
            ->orderBy('name')
            ->paginate(15, ['*'], 'page');

        $opds = Opd::query()
            ->when($this->opdSearch, function ($q) {
                $q->where('name', 'like', "%{$this->opdSearch}%");
            })
            ->orderBy('name')
            ->paginate(18, ['*'], 'opd_page');

        return view('livewire.admin.manage-users', compact('users', 'opds'));
    }
}
