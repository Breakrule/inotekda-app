<?php

namespace App\Livewire; // <-- PERBAIKAN DI SINI

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Inovasi;
use App\Models\Opd;

class PortalInovasi extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // (DIHAPUS) Atribut #[Url] dihapus dari properti
    public string $search = '';
    public string $opd = '';
    public string $jenis = '';

    // Properti untuk menerima daftar OPD dari luar
    public $opdList;

    // Method 'mount' akan berjalan sekali saat komponen pertama kali dimuat
    public function mount($opdList)
    {
        $this->opdList = $opdList;
    }

    // Reset paginasi setiap kali ada filter baru
    public function updating($property): void
    {
        if (in_array($property, ['search', 'opd', 'jenis'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = Inovasi::query()
            ->whereNotNull('approved_at');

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

        if ($this->jenis) {
            $query->where('jenis', $this->jenis);
        }

        return view('livewire.portal-inovasi', [
            'inovasis' => $query->latest()->paginate(12),
        ]);
    }
}
