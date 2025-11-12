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
            'upload_type' => ['required', Rule::in(['document', 'image', 'video', 'file'])],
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

        // (DIHAPUS) Blok "if ($request->has('toggle_mandatory'))"
        // (DIHAPUS) Blok "if ($request->has('score'))"

        // (DISESUAIKAN) Validasi ini sekarang HANYA untuk form edit
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:document_types,name,' . $documentType->id,
            'score' => 'required|integer|min:0', // Validasi score tetap di sini
            'is_mandatory' => 'nullable|boolean',
            'upload_type' => ['required', Rule::in(['document', 'image', 'video', 'file'])],
            'size_limit_kb' => [
                'nullable',
                'integer',
                'min:1',
                // Pastikan validasi 'required_if' juga benar
                Rule::requiredIf(fn() => in_array($request->input('upload_type'), ['document', 'image', 'file'])),
            ],
        ]);

        $validated['is_mandatory'] = $request->has('is_mandatory');

        $documentType->update($validated);

        // (DIUBAH) Ganti pesan sukses
        return redirect()->route('admin.document-types.index')->with('success', 'Perubahan berhasil disimpan!');
    }
    // (BARU) Method untuk menghapus data
    public function destroy(DocumentType $documentType)
    {
        $this->authorize('delete', DocumentType::class);
        $documentType->delete();
        return redirect()->route('admin.document-types.index')->with('success', 'Tipe dokumen berhasil dihapus.');
    }
}
