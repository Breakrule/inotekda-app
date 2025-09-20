<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Opd;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    /**
     * Menampilkan galeri inovasi publik dengan fitur unggulan, filter, dan pencarian.
     */
    public function index(Request $request)
    {
        // (DIUBAH) Ambil semua inovasi unggulan untuk carousel
        $featuredInovasis = Inovasi::whereNotNull('approved_at')
            ->where('is_featured', true)
            ->latest()
            ->take(5) // Ambil maksimal 5 untuk carousel
            ->get();

        // Query untuk inovasi reguler (yang sudah disetujui dan bukan unggulan)
        $query = Inovasi::whereNotNull('approved_at')
            ->where('is_featured', false);

        // ... (logika filter & search tidak berubah) ...
        if ($request->filled('search')) {
            $query->where('nama_inovasi', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('opd')) {
            $query->where('nama_opd', $request->opd);
        }
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Ambil ID inovasi unggulan untuk dikecualikan dari query utama
        $featuredIds = $featuredInovasis->pluck('id');
        $regularInovasis = $query->whereNotIn('id', $featuredIds)
            ->latest()
            ->paginate(9);

        $opdList = Opd::orderBy('name')->get();

        // Kirim koleksi inovasi unggulan yang baru
        return view('portal.index', compact('featuredInovasis', 'regularInovasis', 'opdList'));
    }
    /**
     * Menampilkan halaman detail untuk satu inovasi.
     */
    public function show(Inovasi $inovasi)
    {
        // Pastikan hanya inovasi yang sudah disetuj-ui yang bisa dilihat
        if (!$inovasi->approved_at) {
            abort(404);
        }

        // Muat relasi yang diperlukan
        $inovasi->load('supportingDocuments');

        return view('portal.show', [
            'inovasi' => $inovasi,
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }
}
