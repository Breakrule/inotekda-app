<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\DocumentCategory;
use Exception;

#[Layout('layouts.app')]
class ManageDocumentCategories extends Component
{
    public $categories = [];
    public $newCategoryName = '';
    public $newCategoryDescription = '';
    public $editingId = null;
    public $editName = '';
    public $editDescription = '';

    public function mount()
    {
        $this->loadCategories();

        if (session()->has('success')) {
            $this->dispatch('show-feedback', message: session('success'), type: 'success');
        }
    }

    private function loadCategories()
    {
        $this->categories = DocumentCategory::orderBy('id')->get();
    }

    public function addCategory()
    {
        $this->validate([
            'newCategoryName' => 'required|string|max:255|unique:document_categories,name',
        ]);

        try {
            DocumentCategory::create([
                'name' => $this->newCategoryName,
                'description' => $this->newCategoryDescription ?: null,
                'is_active' => true,
            ]);
            $this->reset(['newCategoryName', 'newCategoryDescription']);
            $this->loadCategories();
            $this->dispatch('show-feedback', message: 'Kategori baru berhasil ditambahkan.', type: 'success');
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function startEditing($id)
    {
        $category = DocumentCategory::find($id);
        if ($category) {
            $this->editingId = $id;
            $this->editName = $category->name;
            $this->editDescription = $category->description ?? '';
        }
    }

    public function cancelEditing()
    {
        $this->reset(['editingId', 'editName', 'editDescription']);
    }

    public function updateCategory()
    {
        $this->validate([
            'editName' => 'required|string|max:255|unique:document_categories,name,' . $this->editingId,
        ]);

        try {
            $category = DocumentCategory::find($this->editingId);
            if ($category) {
                $category->update([
                    'name' => $this->editName,
                    'description' => $this->editDescription ?: null,
                ]);
                $this->reset(['editingId', 'editName', 'editDescription']);
                $this->loadCategories();
                $this->dispatch('show-feedback', message: 'Kategori berhasil diperbarui.', type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function toggleActive($id)
    {
        try {
            $category = DocumentCategory::find($id);
            if ($category) {
                $category->is_active = !$category->is_active;
                $category->save();
                $this->loadCategories();
                $status = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';
                $this->dispatch('show-feedback', message: "Kategori berhasil {$status}.", type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function deleteCategory($id)
    {
        try {
            $category = DocumentCategory::find($id);
            if ($category) {
                // Check if any documents use this category
                $usageCount = $category->supportingDocuments()->count();
                if ($usageCount > 0) {
                    $this->dispatch('show-feedback', message: "Tidak bisa dihapus: {$usageCount} dokumen menggunakan kategori ini.", type: 'error');
                    return;
                }
                $category->delete();
                $this->loadCategories();
                $this->dispatch('show-feedback', message: 'Kategori berhasil dihapus.', type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Gagal: ' . $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        return view('livewire.admin.manage-document-categories');
    }
}
