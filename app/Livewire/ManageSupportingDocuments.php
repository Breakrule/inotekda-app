<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Models\Inovasi;
use App\Models\SupportingDocument;
use App\Models\DocumentType;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\ValidationException; // <-- Tambahkan ini

#[Layout('layouts.app')]
class ManageSupportingDocuments extends Component
{
    use WithFileUploads;
    use AuthorizesRequests;

    public Inovasi $inovasi;
    public $documentTypes;
    public $uploadedDocuments;
    public $totalScore;

    // (DIUBAH) Ubah properti ini menjadi array
    public $document = [];
    public $video_links = [];

    public function mount(Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);
        $this->inovasi = $inovasi;
        $this->loadData();
    }

    public function loadData()
    {
        $this->documentTypes = DocumentType::orderBy('id')->get();
        $this->uploadedDocuments = $this->inovasi->supportingDocuments()->with('documentType')->get()->keyBy('type');
        $this->totalScore = $this->inovasi->calculateTotalScore();
    }

    // (DIUBAH) Method ini sekarang akan memvalidasi dari array
    public function uploadDocument($type)
    {
        $this->authorize('update', $this->inovasi);

        $documentType = DocumentType::where('slug', $type)->firstOrFail();
        $rules = [];
        $fileName = '';
        $filePath = '';

        try {
            // (DIUBAH) Logika validasi ditempatkan di dalam try...catch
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
                if ($documentType->upload_type === 'image') {
                    $validationRule .= '|image|mimes:jpg,jpeg,png';
                } elseif ($documentType->upload_type === 'document') {
                    $validationRule .= '|mimes:pdf,doc,docx';
                }

                $this->validate([$validationKey => $validationRule]);

                $file = $this->document[$type];
                $filePath = $file->store('data-dukung', 'public');
                $fileName = $file->getClientOriginalName();
            }

            // Hapus file lama jika ada
            if ($existingDoc = $this->uploadedDocuments->get($type)) {
                if ($existingDoc->documentType?->upload_type !== 'video') {
                    Storage::disk('public')->delete($existingDoc->file_path);
                }
            }

            // Gunakan updateOrCreate untuk menyimpan data
            $this->inovasi->supportingDocuments()->updateOrCreate(
                ['type' => $type],
                ['document_name' => $fileName, 'file_path' => $filePath]
            );

            $this->reset(['document', 'video_links']);
            $this->loadData();
            session()->flash('success', 'Data dukung berhasil disimpan.');
        } catch (ValidationException $e) {
            // (BARU) Menangkap error validasi
            $errorMessage = $e->validator->errors()->first();
            $showCompressButton = false;

            // Cek apakah error karena ukuran file
            if (str_contains($errorMessage, 'max')) {
                $errorMessage = "File terlalu besar. Batas maksimal adalah {$documentType->size_limit_kb} KB.";
                $showCompressButton = true;
            }

            // Kirim event ke browser untuk menampilkan pop-up
            $this->dispatch(
                'upload-failed',
                title: 'Upload Gagal',
                message: $errorMessage,
                showCompressButton: $showCompressButton
            );
        }
    }

    public function deleteDocument($documentId)
    {
        $document = SupportingDocument::findOrFail($documentId);
        $this->authorize('update', $document->inovasi);

        // Cek tipe dokumen sebelum menghapus file dari storage
        if ($document->documentType?->upload_type !== 'video') {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        $this->loadData();
        session()->flash('success', 'Data dukung berhasil dihapus.');
    }

    // (BARU) Tambahkan method ini untuk menghapus catatan
    public function deleteNote($noteId)
    {
        $note = \App\Models\RevisionNote::findOrFail($noteId);
        $this->authorize('approve', $note->inovasi);
        $note->delete();
        $this->loadData(); // Cukup muat ulang data
    }

    public function render()
    {
        return view('livewire.manage-supporting-documents');
    }
}
