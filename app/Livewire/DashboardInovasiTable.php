<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Inovasi;
use App\Models\Opd;

class DashboardInovasiTable extends Component
{
    use WithPagination; // <-- Baris ini sudah benar

    // (DIHAPUS) Atribut #[Url] dihapus dari properti
    public string $search = '';
    public string $opd = '';
    public string $status = '';

    // Menggunakan tema paginasi Bootstrap agar sesuai dengan Breeze/Tailwind
    protected $paginationTheme = 'tailwind';
    // Reset paginasi setiap kali ada filter baru
    public function updating($property): void
    {
        if (in_array($property, ['search', 'opd', 'status'])) {
            $this->resetPage();
        }
    }

    // Method untuk mereset semua filter
    public function resetFilters()
    {
        $this->reset(['search', 'opd', 'status']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Inovasi::query();

        // Terapkan filter hanya jika ada isinya
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama_inovasi', 'like', '%' . $this->search . '%')
                    ->orWhere('inisiator', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->opd) {
            $query->where('nama_opd', $this->opd);
        }

        if ($this->status) {
            if ($this->status === 'approved') {
                $query->whereNotNull('approved_at');
            } elseif ($this->status === 'pending') {
                $query->whereNull('approved_at');
            }
        }

        return view('livewire.dashboard-inovasi-table', [
            'inovasis' => $query->with(['user', 'supportingDocuments'])->latest()->paginate(10),
            'opdList' => Opd::orderBy('name')->get()
        ]);
    }
}
