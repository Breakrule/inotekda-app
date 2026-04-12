<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Inovasi;
use App\Models\SupportingDocument;
use App\Models\DocumentType;
use App\Models\AppSetting;
use App\Models\RevisionNote;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

#[Layout('layouts.app')]
class ManageSupportingDocuments extends Component
{
    use WithFileUploads;
    use AuthorizesRequests;

    // --- PROPERTI PUBLIK (STATE KOMPONEN) ---
    public Inovasi $inovasi;
    public $documentTypes;
    public $uploadedDocuments;
    public $totalScore;

    public $document = [];
    public $video_links = [];
    public $selectedCategories = []; // category per document type

    public $scoringMode;

    /**
     * Method 'mount' (constructor) berjalan sekali saat komponen dimuat.
     */
    public function mount(Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);
        $this->inovasi = $inovasi;
        $this->loadData();
    }

    /**
     * Method kustom untuk memuat/me-refresh data dari database.
     */
    public function loadData()
    {
        $this->documentTypes = DocumentType::with('categories')->orderBy('id')->get();
        $this->uploadedDocuments = $this->inovasi->supportingDocuments()->with('documentType', 'category')->get()->keyBy('type');
        $this->totalScore = $this->inovasi->calculateTotalScore();
        $this->scoringMode = AppSetting::scoringMode();

        // Pre-fill selected categories from existing documents
        foreach ($this->uploadedDocuments as $type => $doc) {
            $this->selectedCategories[$type] = $doc->document_category_id;
        }
    }

    /**
     * Aksi ini dipanggil oleh form 'wire:submit' di view.
     */
    public function uploadDocument($type)
    {
        $this->authorize('update', $this->inovasi);

        $documentType = DocumentType::where('slug', $type)->firstOrFail();
        $fileName = '';
        $filePath = '';

        try {
            // Validate category if in category mode and document type has categories
            $categoryId = null;
            $docTypeCategories = $documentType->categories()->active()->get();
            if ($this->scoringMode === 'category' && $docTypeCategories->isNotEmpty()) {
                $categoryKey = 'selectedCategories.' . $type;
                $this->validate([$categoryKey => 'required|exists:document_categories,id'], [
                    $categoryKey . '.required' => 'Silakan pilih kategori terlebih dahulu.',
                ]);
                $categoryId = $this->selectedCategories[$type];
            }

            if ($documentType->upload_type === 'video') {
                $validationKey = 'video_links.' . $type;
                $this->validate([$validationKey => 'required|url']);
                $filePath = $this->video_links[$type];
                $fileName = $filePath;
            } else {
                $validationKey = 'document.' . $type;
                $validationRule = 'required|file';

                if ($documentType->size_limit_kb) {
                    $validationRule .= '|max:' . $documentType->size_limit_kb;
                }
                switch ($documentType->upload_type) {
                    case 'image':
                        $validationRule .= '|image|mimes:jpg,jpeg,png';
                        break;
                    case 'document':
                        $validationRule .= '|mimes:pdf,doc,docx';
                        break;
                    case 'file':
                        $validationRule .= '|mimes:pdf,doc,docx,jpg,jpeg,png';
                        break;
                }

                $this->validate([$validationKey => $validationRule]);

                $file = $this->document[$type];
                $filePath = $file->store('data-dukung', 'public');
                $fileName = $file->getClientOriginalName();
            }


            if ($existingDoc = $this->uploadedDocuments->get($type)) {
                if ($existingDoc->documentType?->upload_type !== 'video') {
                    Storage::disk('public')->delete($existingDoc->file_path);
                }
            }
            $this->inovasi->supportingDocuments()->updateOrCreate(
                ['type' => $type],
                [
                    'document_name' => $fileName,
                    'file_path' => $filePath,
                    'document_category_id' => $categoryId,
                ]
            );

            $this->reset(['document', 'video_links']);
            $this->loadData();
            $this->dispatch('show-feedback', message: 'Data dukung berhasil disimpan.', type: 'success');
        } catch (ValidationException $e) {
            $errorMessage = $e->validator->errors()->first();
            $this->dispatch('show-feedback', message: 'Upload gagal: ' . $errorMessage, type: 'error');
        }
    }

    /**
     * Update only the category of an already uploaded document.
     */
    public function updateCategory($type)
    {
        $this->authorize('update', $this->inovasi);

        $doc = $this->uploadedDocuments->get($type);
        if (!$doc) {
            return;
        }

        $categoryId = $this->selectedCategories[$type] ?? null;
        $doc->update(['document_category_id' => $categoryId]);

        $this->loadData();
        $this->dispatch('show-feedback', message: 'Kategori berhasil diperbarui.', type: 'success');
    }

    /**
     * Aksi untuk menghapus dokumen.
     */
    public function deleteDocument($documentId)
    {
        $document = SupportingDocument::findOrFail($documentId);
        $this->authorize('update', $document->inovasi);

        if ($document->documentType?->upload_type !== 'video') {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        $this->loadData();
        $this->dispatch('show-feedback', message: 'Data dukung berhasil dihapus.', type: 'success');
    }

    /**
     * Aksi untuk menghapus catatan.
     */
    public function deleteNote($noteId)
    {
        $note = RevisionNote::findOrFail($noteId);
        $this->authorize('approve', $note->inovasi);
        $note->delete();
        $this->loadData();
        $this->dispatch('show-feedback', message: 'Catatan revisi berhasil dihapus.', type: 'success');
    }

    /**
     * Method 'render' menampilkan view Blade.
     */
    public function render()
    {
        return view('livewire.manage-supporting-documents');
    }
}
