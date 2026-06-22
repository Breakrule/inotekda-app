<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Inovasi;
use App\Models\Opd;

class DashboardInovasiTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $opd = '';
    public string $status = '';
    public int $perPage = 10;
    public $opdList;

    public function mount()
    {
        $this->opdList = Opd::orderBy('name')->get();
    }

    /**
     * (DIUBAH) Menggunakan 'updating' adalah best practice
     * untuk mereset paginasi sebelum properti diperbarui.
     */
    public function updating($property): void
    {
        if (in_array($property, ['search', 'opd', 'status', 'perPage'])) {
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
            $search = str_replace(['%', '_'], ['\%', '\_'], $this->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_inovasi', 'like', '%' . $search . '%')
                    ->orWhere('inisiator', 'like', '%' . $search . '%');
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

        $inovasis = $query->with(['user', 'supportingDocuments'])
            ->latest()
            ->paginate($this->perPage);

        // Pre-fetch mandatory document slugs ONCE to avoid N+1 query
        // in hasAllMandatoryDocuments() called per row in the view
        $mandatorySlugs = \App\Models\DocumentType::where('is_mandatory', true)->pluck('slug');

        return view('livewire.dashboard-inovasi-table', [
            'inovasis' => $inovasis,
            'opdList' => $this->opdList,
            'mandatorySlugs' => $mandatorySlugs,
        ]);
    }
}
