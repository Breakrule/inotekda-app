<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Inovasi;
use App\Models\SupportingDocument;
use App\Models\DocumentType;
use App\Models\RevisionNote;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
// (DIKEMBALIKAN) 1. Tambahkan kembali use statement untuk Trait
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

// (DIHAPUS) Hapus 'use function authorize;'
// use function authorize;

#[Layout('layouts.app')]
class ManageSupportingDocuments extends Component
{
    use WithFileUploads;
    use AuthorizesRequests; // (DIKEMBALIKAN) 2. Tambahkan kembali Trait

    // --- PROPERTI PUBLIK (STATE KOMPONEN) ---
    public Inovasi $inovasi;
    public $documentTypes;
    public $uploadedDocuments;
    public $totalScore;

    public $document = [];
    public $video_links = [];

    /**
     * Method 'mount' (constructor) berjalan sekali saat komponen dimuat.
     */
    public function mount(Inovasi $inovasi)
    {
        // (DIKEMBALIKAN) Gunakan $this->authorize()
        $this->authorize('update', $inovasi);
        $this->inovasi = $inovasi;
        $this->loadData();
    }

    /**
     * Method kustom untuk memuat/me-refresh data dari database.
     */
    public function loadData()
    {
        $this->documentTypes = DocumentType::orderBy('id')->get();
        $this->uploadedDocuments = $this->inovasi->supportingDocuments()->with('documentType')->get()->keyBy('type');
        $this->totalScore = $this->inovasi->calculateTotalScore();
    }

    /**
     * Aksi ini dipanggil oleh form 'wire:submit' di view.
     */
    public function uploadDocument($type)
    {
        // (DIKEMBALIKAN) Gunakan $this->authorize()
        $this->authorize('update', $this->inovasi);

        $documentType = DocumentType::where('slug', $type)->firstOrFail();
        $fileName = '';
        $filePath = '';

        try {
            // ... (Logika validasi dinamis tetap sama) ...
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

            // ... (Logika simpan file tetap sama) ...
            if ($existingDoc = $this->uploadedDocuments->get($type)) {
                if ($existingDoc->documentType?->upload_type !== 'video') {
                    Storage::disk('public')->delete($existingDoc->file_path);
                }
            }
            $this->inovasi->supportingDocuments()->updateOrCreate(
                ['type' => $type],
                ['document_name' => $fileName, 'file_path' => $filePath]
            );

            $this->reset(['document', 'video_links']);
            $this->loadData();
            $this->dispatch('show-feedback', message: 'Data dukung berhasil disimpan.', type: 'success');
        } catch (ValidationException $e) {
            // ... (Logika catch error tetap sama) ...
            $errorMessage = $e->validator->errors()->first();
            $showCompressButton = false;
            // ... (sisa logika catch) ...
            $this->dispatch('upload-failed', title: 'Upload Gagal', /* ... */);
        }
    }

    /**
     * Aksi untuk menghapus dokumen.
     */
    public function deleteDocument($documentId)
    {
        $document = SupportingDocument::findOrFail($documentId);
        // (DIKEMBALIKAN) Gunakan $this->authorize()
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
        // (DIKEMBALIKAN) Gunakan $this->authorize()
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
