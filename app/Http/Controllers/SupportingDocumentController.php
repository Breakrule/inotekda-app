<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Inovasi;
use App\Models\SupportingDocument;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SupportingDocumentController extends Controller
{
    use AuthorizesRequests;

    public function index(Inovasi $inovasi)
    {
        // Cukup satu kali pengecekan: apakah user boleh membuat/melihat data dukung untuk inovasi ini?
        $this->authorize('create', new SupportingDocument(['inovasi_id' => $inovasi->id]));
        
        $inovasi->load('revisionNotes.user');
        $documentTypes = DocumentType::all();
        $uploadedDocuments = $inovasi->supportingDocuments->keyBy('type');
        $totalScore = $inovasi->calculateTotalScore();

        return view('data-dukung.index', compact('inovasi', 'documentTypes', 'uploadedDocuments', 'totalScore'));
    }

    public function store(Request $request, Inovasi $inovasi)
    {
        // Cukup satu kali pengecekan
        $this->authorize('create', new SupportingDocument(['inovasi_id' => $inovasi->id]));

        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:5120', // Maks. 5MB
            'type' => 'required|string',
        ]);

        $file = $request->file('document');
        $path = $file->store('data-dukung', 'public');

        $inovasi->supportingDocuments()->where('type', $request->type)->get()->each(function ($doc) {
            Storage::disk('public')->delete($doc->file_path);
            $doc->delete();
        });

        $inovasi->supportingDocuments()->create([
            'type' => $request->type,
            'document_name' => $file->getClientOriginalName(),
            'file_path' => $path,
        ]);

        return back()->with('success', 'Data dukung berhasil diunggah.');
    }

    public function destroy(SupportingDocument $document)
    {
        // Cukup satu kali pengecekan: apakah user boleh menghapus dokumen spesifik ini?
        $this->authorize('delete', $document);
        
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Data dukung berhasil dihapus.');
    }
}