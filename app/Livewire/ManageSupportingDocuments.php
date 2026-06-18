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
use Illuminate\Support\Str;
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

                $maxSizeKb = $documentType->size_limit_kb ?: 10240;
                $validationRule .= '|max:' . $maxSizeKb;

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

                $customMessages = [
                    $validationKey . '.max' => 'Ukuran file terlalu besar. Maksimal ' . round($maxSizeKb / 1024, 1) . ' MB.',
                    $validationKey . '.required' => 'File wajib diunggah.',
                    $validationKey . '.mimes' => 'Format file tidak didukung.',
                    $validationKey . '.image' => 'File harus berupa gambar.',
                    $validationKey . '.file' => 'File tidak valid.'
                ];

                $this->validate([$validationKey => $validationRule], $customMessages);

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
     * Custom error messages for Livewire's internal and temporary upload validation.
     */
    public function messages()
    {
        return [
            'document.*.max' => 'Ukuran file terlalu besar. Silakan kompres file Anda terlebih dahulu (Maks: 10MB).',
            'document.*.required' => 'File wajib diunggah.',
            'document.*.mimes' => 'Format file tidak didukung.',
            'document.*.image' => 'File harus berupa gambar.',
            'document.*.file' => 'File tidak valid.',
            'video_links.*.required' => 'Link video wajib diisi.',
            'video_links.*.url' => 'Format link video tidak valid.'
        ];
    }

    /**
     * Batch download all supporting documents as a ZIP archive (Super Admin only).
     */
    public function downloadAllAsZip()
    {
        if (!auth()->user()?->isSuperAdmin()) {
            abort(403, 'Aksi ini hanya diperbolehkan untuk Super Admin.');
        }

        $documents = $this->inovasi->supportingDocuments()->with('documentType')->get();

        if ($documents->isEmpty()) {
            $this->dispatch('show-feedback', message: 'Tidak ada dokumen yang bisa diunduh.', type: 'error');
            return;
        }

        // Ensure temp directory exists in public disk
        if (!Storage::disk('public')->exists('temp-zip')) {
            Storage::disk('public')->makeDirectory('temp-zip');
        }

        // Clean up old ZIPs (older than 2 minutes) to save disk space
        $files = Storage::disk('public')->files('temp-zip');
        foreach ($files as $file) {
            if (time() - Storage::disk('public')->lastModified($file) > 120) {
                Storage::disk('public')->delete($file);
            }
        }

        $zipFileName = 'Data_Dukung_' . Str::slug($this->inovasi->nama_inovasi) . '_' . date('Ymd_His') . '.zip';
        $zipRelativePath = 'temp-zip/' . $zipFileName;
        $zipFullPath = Storage::disk('public')->path($zipRelativePath);

        $zip = new \ZipArchive;
        if ($zip->open($zipFullPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            $addedFiles = 0;
            foreach ($documents as $doc) {
                if ($doc->documentType?->upload_type === 'video') {
                    continue;
                }

                if (Storage::disk('public')->exists($doc->file_path)) {
                    $fileContent = Storage::disk('public')->get($doc->file_path);
                    $originalName = $doc->document_name ?: basename($doc->file_path);
                    $typeName = Str::slug($doc->documentType?->name ?? 'Dokumen');
                    $zipEntryName = $typeName . '_' . $originalName;

                    $zip->addFromString($zipEntryName, $fileContent);
                    $addedFiles++;
                }
            }
            $zip->close();

            if ($addedFiles > 0) {
                $this->dispatch('trigger-download', url: Storage::url($zipRelativePath));
                return;
            }
            
            if (file_exists($zipFullPath)) {
                unlink($zipFullPath);
            }
        }

        $this->dispatch('show-feedback', message: 'Gagal membuat file ZIP atau tidak ada file fisik.', type: 'error');
    }

    /**
     * Method 'render' menampilkan view Blade.
     */
    public function render()
    {
        return view('livewire.manage-supporting-documents');
    }
}
