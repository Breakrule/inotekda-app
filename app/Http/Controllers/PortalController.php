<?php
namespace App\Http\Controllers;
use App\Models\Inovasi;
use Illuminate\Http\Request;
class PortalController extends Controller
{
    // Method untuk menampilkan galeri semua inovasi yang sudah disetujui
    public function index()
    {
        $inovasis = Inovasi::whereNotNull('approved_at')
            ->latest()
            ->paginate(12);
        return view('portal.index', compact('inovasis'));
    }

    // Method untuk menampilkan satu inovasi secara detail
    public function show(Inovasi $inovasi) // Menggunakan Route Model Binding
    {
        // Pastikan hanya inovasi yang sudah disetujui yang bisa dilihat
        if (!$inovasi->approved_at) {
            abort(404);
        }
        return view('portal.show', compact('inovasi'));
    }
}