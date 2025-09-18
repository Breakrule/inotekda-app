<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Illuminate\Http\Request;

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

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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

        // Logika untuk update nama dari halaman edit
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $documentType->update($validated);

        return redirect()->route('admin.document-types.index')->with('success', 'Nama dokumen berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DocumentType $documentType)
    {
        //
    }
}
