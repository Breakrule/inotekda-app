<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DocumentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', DocumentType::class);
        $documentTypes = DocumentType::all();
        return view('admin.document-types.index', compact('documentTypes'));
    }

    // (BARU) Method untuk menampilkan form tambah
    public function create()
    {
        $this->authorize('create', DocumentType::class);
        return view('admin.document-types.create');
    }

    // (BARU) Method untuk menyimpan data baru
    public function store(Request $request)
    {
        $this->authorize('create', DocumentType::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:document_types,name',
            'score' => 'required|integer|min:0',
            'is_mandatory' => 'nullable|boolean',
            'upload_type' => ['required', Rule::in(['document', 'image', 'video'])],
            'size_limit_kb' => ['nullable', 'integer', 'min:1', Rule::requiredIf(fn() => in_array($request->input('upload_type'), ['document', 'image']))],
        ]);

        $validated['is_mandatory'] = $request->has('is_mandatory');
        DocumentType::create($validated);

        return redirect()->route('admin.document-types.index')->with('success', 'Tipe dokumen baru berhasil ditambahkan.');
    }
    /**
     * Display the specified resource.
     */
    public function show(DocumentType $documentType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DocumentType $documentType)
    {
        $this->authorize('update', $documentType);
        return view('admin.document-types.edit', compact('documentType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DocumentType $documentType)
    {
        $this->authorize('update', $documentType);

        // Logika untuk toggle switch dari halaman index
        if ($request->has('toggle_mandatory')) {
            $documentType->update(['is_mandatory' => !$documentType->is_mandatory]);
            return back()->with('success', 'Status Wajib berhasil diubah.');
        }
        // (BARU) Logika untuk update skor dari halaman index
        if ($request->has('score')) {
            // Aturan 'min:0' ini adalah penjaga utama kita.
            $request->validate(['score' => 'required|integer|min:0']);
            $documentType->update(['score' => $request->score]);
            return back()->with('success', 'Nilai dokumen berhasil diubah.');
        }
        // Logika untuk update dari form edit
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:document_types,name,' . $documentType->id,
            'is_mandatory' => 'nullable|boolean',
            'upload_type' => ['required', Rule::in(['document', 'image', 'video'])],
            'size_limit_kb' => ['nullable', 'integer', 'min:1', Rule::requiredIf(fn() => in_array($request->input('upload_type'), ['document', 'image']))],
        ]);

        $validated['is_mandatory'] = $request->has('is_mandatory');
        $documentType->update($validated);

        return redirect()->route('admin.document-types.index')->with('success', 'Nama dokumen berhasil diperbarui.');
    }
    // (BARU) Method untuk menghapus data
    public function destroy(DocumentType $documentType)
    {
        $this->authorize('delete', DocumentType::class);
        $documentType->delete();
        return redirect()->route('admin.document-types.index')->with('success', 'Tipe dokumen berhasil dihapus.');
    }
}
