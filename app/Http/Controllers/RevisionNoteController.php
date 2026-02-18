<?php
namespace App\Http\Controllers;
use App\Models\Inovasi;
use App\Models\RevisionNote;
use Illuminate\Http\Request;
class RevisionNoteController extends Controller
{
    public function store(Request $request, Inovasi $inovasi)
    {
        $this->authorize('approve', $inovasi); // Hanya admin yang bisa memberi catatan
        $request->validate(['content' => 'required|string|max:5000']);
        $inovasi->revisionNotes()->create([
            'user_id' => auth()->id(),
            'content' => $request->input('content'),
        ]);
        return back()->with('success', 'Catatan berhasil ditambahkan.');
    }
    public function destroy(RevisionNote $note)
    {
        $this->authorize('approve', $note->inovasi); // Hanya admin yang bisa menghapus
        $note->delete();
        return back()->with('success', 'Catatan berhasil dihapus.');
    }
}