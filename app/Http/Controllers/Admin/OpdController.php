<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class OpdController extends Controller
{
    use AuthorizesRequests; // Untuk lingkungan Anda

    public function index()
    {
        $this->authorize('viewAny', Opd::class);
        $opds = Opd::orderBy('name')->paginate(20);
        return view('admin.opds.index', compact('opds'));
    }

    public function create()
    {
        $this->authorize('create', Opd::class);
        return view('admin.opds.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Opd::class);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:opds,name',
        ]);
        Opd::create($validated);
        return redirect()->route('admin.opds.index')->with('success', 'OPD baru berhasil ditambahkan.');
    }

    public function edit(Opd $opd)
    {
        $this->authorize('update', $opd);
        return view('admin.opds.edit', compact('opd'));
    }

    public function update(Request $request, Opd $opd)
    {
        $this->authorize('update', $opd);
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:opds,name,' . $opd->id,
        ]);
        $opd->update($validated);
        return redirect()->route('admin.opds.index')->with('success', 'Nama OPD berhasil diperbarui.');
    }

    public function destroy(Opd $opd)
    {
        $this->authorize('delete', $opd);
        $opd->delete();
        return redirect()->route('admin.opds.index')->with('success', 'OPD berhasil dihapus.');
    }
}