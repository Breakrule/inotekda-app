<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\DocumentType;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Exception;

#[Layout('layouts.app')]
class ManageDocumentTypes extends Component
{
    public $scores = [];

    public function mount()
    {
        $this->scores = DocumentType::orderBy('id')->pluck('score', 'id')->toArray();

        // (BARU) Cek flash message dari session setelah redirect
        if (session()->has('success')) {
            $this->dispatch('show-feedback', message: session('success'), type: 'success');
        }
    }

    public function toggleMandatory($docId)
    {
        try {
            $doc = DocumentType::find($docId);
            if ($doc) {
                $doc->is_mandatory = !$doc->is_mandatory;
                $doc->save();
                $this->dispatch('show-feedback', message: 'Status wajib berhasil diubah.', type: 'success');
            }
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Terjadi kesalahan: ' . $e->getMessage(), type: 'error');
        }
    }

    // (DIKEMBALIKAN) Aksi ini dipanggil oleh tombol "Simpan" per-baris
    public function saveScore($docId)
    {
        try {
            // Validasi HANYA satu nilai yang ingin disimpan
            $scoreValue = $this->scores[$docId] ?? 0;
            validator(['score' => $scoreValue], [
                'score' => 'required|numeric|min:0',
            ])->validate();

            $doc = DocumentType::find($docId);
            if ($doc) {
                $doc->score = $scoreValue;
                $doc->save();
                $this->dispatch('show-feedback', message: 'Nilai berhasil disimpan.', type: 'success');
            }
        } catch (ValidationException $e) {
            $this->dispatch('show-feedback', message: 'Gagal: Nilai harus angka & tidak boleh negatif.', type: 'error');
        } catch (Exception $e) {
            $this->dispatch('show-feedback', message: 'Terjadi kesalahan: ' . $e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        return view('livewire.admin.manage-document-types', [
            'documentTypes' => DocumentType::orderBy('id')->get()
        ]);
    }
}
