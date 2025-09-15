<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Inovasi;
use App\Models\SupportingDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SupportingDocumentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Menampilkan halaman untuk mengelola data dukung.
     */
    // app/Http/Controllers/SupportingDocumentController.php

    public function index(Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);

        // Kirim daftar semua tipe dokumen dan dokumen yang sudah ada ke view
        $documentTypes = config('inotekda.supporting_documents');
        $inovasi->load('revisionNotes.user'); // Muat catatan & user pembuatnya

        $uploadedDocuments = $inovasi->supportingDocuments->keyBy('type');

        return view('data-dukung.index', compact('inovasi', 'documentTypes', 'uploadedDocuments'));
    }

    public function store(Request $request, Inovasi $inovasi)
    {
        $this->authorize('update', $inovasi);

        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,jpg,png,jpeg|max:5120',
            'type' => 'required|string', // Validasi tipe dokumen
        ]);

        $file = $request->file('document');
        $path = $file->store('data-dukung', 'public');

        // Hapus dokumen lama dengan tipe yang sama jika ada
        $inovasi->supportingDocuments()->where('type', $request->type)->delete();

        $inovasi->supportingDocuments()->create([
            'type' => $request->type, // Simpan tipe dokumen
            'document_name' => $file->getClientOriginalName(),
            'file_path' => $path,
        ]);

        return back()->with('success', 'Data dukung berhasil diunggah.');
    }

    /**
     * Menghapus data dukung.
     */
    public function destroy(SupportingDocument $document)
    {
        $this->authorize('update', $document->inovasi);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Data dukung berhasil dihapus.');
    }
}
