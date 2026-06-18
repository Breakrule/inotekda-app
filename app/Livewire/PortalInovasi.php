<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;
use App\Models\Inovasi;
use App\Models\Opd;
use Illuminate\Support\Facades\Cache;

class PortalInovasi extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public string $opd = '';
    public string $jenis = '';

    // Reset paginasi setiap kali ada filter baru
    public function updating($property): void
    {
        if (in_array($property, ['search', 'opd', 'jenis'])) {
            $this->resetPage();
        }
    }

    // Computed property untuk OPD list (menghindari masalah serialisasi Livewire v3)
    #[Computed]
    public function opdList()
    {
        return Cache::remember('portal_opd_list', now()->addHours(1), function () {
            return Opd::select(['id', 'name'])->orderBy('name')->get();
        });
    }

    // Reset semua filter ke default
    public function resetFilters(): void
    {
        $this->reset(['search', 'opd', 'jenis']);
    }

    // Hitung jumlah filter aktif
    public function getActiveFilterCountProperty(): int
    {
        return collect([$this->search, $this->opd, $this->jenis])
            ->filter(fn($v) => !empty($v))->count();
    }

    public function render()
    {
        $query = Inovasi::query()
            ->whereNotNull('approved_at')
            ->select([
                'id', 'nama_inovasi', 'slug', 'inisiator', 'nama_opd',
                'jenis', 'tahapan', 'cover_image_path', 'cover_thumbnail_path',
                'is_featured', 'created_at',
            ]);

        // Terapkan filter hanya jika ada isinya
        if ($this->search) {
            $query->whereRaw(
                "MATCH(nama_inovasi, inisiator) AGAINST(? IN BOOLEAN MODE)",
                [$this->search . '*']
            );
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
