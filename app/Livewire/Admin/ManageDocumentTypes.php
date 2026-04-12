<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\DocumentType;
use App\Models\DocumentCategory;
use App\Models\AppSetting;
use Illuminate\Validation\ValidationException;
use Exception;

#[Layout('layouts.app')]
class ManageDocumentTypes extends Component
{
    public $scores = [];
    public $documentTypes = [];
    public $scoringMode = 'category';

    // Per-document-type category management
    public $newCategoryName = [];   // [docTypeId] = 'name'
    public $newCategoryScore = [];  // [docTypeId] = score
    public $editingCategoryId = null;
    public $editCategoryName = '';
    public $editCategoryScore = 0;

    public function mount()
    {
        $this->scoringMode = AppSetting::scoringMode();
        $this->loadDocumentTypes();

        if (session()->has('success')) {
            $this->dispatch('show-feedback', message: session('success'), type: 'success');
        }
    }

    private function loadDocumentTypes()
    {
        $this->documentTypes = DocumentType::with(['categories' => function ($q) {
            $q->orderBy('id');
        }])->orderBy('id')->get();

        $this->scores = $this->documentTypes->pluck('score', 'id')->toArray();
    }

    public function toggleScoringMode()
    {
        try {
            $newMode = $this->scoringMode === 'custom' ? 'category' : 'custom';
            AppSetting::setValue('scoring_mode', $newMode);
            $this->scoringMode = $newMode;
            $this->dispatch('show-feedback', message: 'Mode scoring berhasil diubah ke: ' . ($newMode === 'custom' ? 'Custom Scoring' : 'Scoring per Kategori'), type: 'success');
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal mengubah mode: ' . $e->getMessage(), type: 'error');
        }
    }

    public function toggleMandatory($docId)
    {
        try {
            $doc = DocumentType::find($docId);
            if ($doc) {
                $doc->is_mandatory = !$doc->is_mandatory;
                $doc->save();
                $this->loadDocumentTypes();
                $this->dispatch('show-feedback', message: 'Status wajib berhasil diubah.', type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Terjadi kesalahan: ' . $e->getMessage(), type: 'error');
        }
    }

    public function saveScore($docId)
    {
        try {
            $scoreValue = $this->scores[$docId] ?? 0;
            validator(['score' => $scoreValue], [
                'score' => 'required|numeric|min:0',
            ])->validate();

            $doc = DocumentType::find($docId);
            if ($doc) {
                $doc->score = $scoreValue;
                $doc->save();
                $this->loadDocumentTypes();
                $this->dispatch('show-feedback', message: 'Nilai berhasil disimpan.', type: 'success');
            }
        } catch (ValidationException $e) {
            $this->dispatch('show-feedback', message: 'Gagal: Nilai harus angka & tidak boleh negatif.', type: 'error');
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Terjadi kesalahan: ' . $e->getMessage(), type: 'error');
        }
    }

    // --- Category CRUD (per document type) ---

    public function addCategory($docTypeId)
    {
        $name = $this->newCategoryName[$docTypeId] ?? '';
        $score = $this->newCategoryScore[$docTypeId] ?? 0;

        $this->validate([
            "newCategoryName.{$docTypeId}" => 'required|string|max:255',
            "newCategoryScore.{$docTypeId}" => 'required|numeric|min:0',
        ], [
            "newCategoryName.{$docTypeId}.required" => 'Nama kategori harus diisi.',
            "newCategoryScore.{$docTypeId}.required" => 'Nilai harus diisi.',
        ]);

        try {
            DocumentCategory::create([
                'name' => $name,
                'score' => (int) $score,
                'document_type_id' => $docTypeId,
                'is_active' => true,
            ]);

            $this->newCategoryName[$docTypeId] = '';
            $this->newCategoryScore[$docTypeId] = 0;
            $this->loadDocumentTypes();
            $this->dispatch('show-feedback', message: 'Kategori berhasil ditambahkan.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function startEditCategory($catId)
    {
        $cat = DocumentCategory::find($catId);
        if ($cat) {
            $this->editingCategoryId = $catId;
            $this->editCategoryName = $cat->name;
            $this->editCategoryScore = $cat->score;
        }
    }

    public function cancelEditCategory()
    {
        $this->reset(['editingCategoryId', 'editCategoryName', 'editCategoryScore']);
    }

    public function updateCategory()
    {
        $this->validate([
            'editCategoryName' => 'required|string|max:255',
            'editCategoryScore' => 'required|numeric|min:0',
        ]);

        try {
            $cat = DocumentCategory::find($this->editingCategoryId);
            if ($cat) {
                $cat->update([
                    'name' => $this->editCategoryName,
                    'score' => (int) $this->editCategoryScore,
                ]);
                $this->cancelEditCategory();
                $this->loadDocumentTypes();
                $this->dispatch('show-feedback', message: 'Kategori berhasil diperbarui.', type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function toggleCategoryActive($catId)
    {
        try {
            $cat = DocumentCategory::find($catId);
            if ($cat) {
                $cat->is_active = !$cat->is_active;
                $cat->save();
                $this->loadDocumentTypes();
                $status = $cat->is_active ? 'diaktifkan' : 'dinonaktifkan';
                $this->dispatch('show-feedback', message: "Kategori berhasil {$status}.", type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function deleteCategory($catId)
    {
        try {
            $cat = DocumentCategory::find($catId);
            if ($cat) {
                $usage = $cat->supportingDocuments()->count();
                if ($usage > 0) {
                    $this->dispatch('show-feedback', message: "Tidak bisa dihapus: {$usage} dokumen menggunakan kategori ini.", type: 'error');
                    return;
                }
                $cat->delete();
                $this->loadDocumentTypes();
                $this->dispatch('show-feedback', message: 'Kategori berhasil dihapus.', type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        return view('livewire.admin.manage-document-types');
    }
}
