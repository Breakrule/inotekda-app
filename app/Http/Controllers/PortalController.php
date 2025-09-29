<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortalController extends Controller
{
    /**
     * Menampilkan galeri inovasi publik dengan fitur unggulan, filter, dan pencarian.
     */
    public function index(Request $request)
    {
        // Ambil semua inovasi unggulan, diurutkan dari yang terbaru
        $allFeatured = Inovasi::whereNotNull('approved_at')
            ->where('is_featured', true)
            ->latest()
            ->get();

        // (BAGIAN KUNCI) Inovasi pertama menjadi "Hero", sisanya menjadi unggulan sekunder
        $heroInovasi = $allFeatured->shift(); // <- Variabel $heroInovasi dibuat di sini
        $featuredInovasis = $allFeatured->take(2);

        // Query dasar untuk inovasi reguler
        $query = Inovasi::whereNotNull('approved_at')
            ->where('is_featured', false);

        // Terapkan filter dan pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_inovasi', 'like', '%' . $request->search . '%')
                    ->orWhere('inisiator', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('opd')) {
            $query->where('nama_opd', $request->opd);
        }
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $allFeaturedIds = Inovasi::where('is_featured', true)->pluck('id');
        $regularInovasis = $query->whereNotIn('id', $allFeaturedIds)
            ->latest()
            ->paginate(9);

        $opdList = Opd::orderBy('name')->get();

        // Ambil data lokasi untuk peta sebaran
        $lokasiInovasi = Inovasi::whereNotNull('approved_at')
            ->select('nama_inovasi', 'slug', 'latitude', 'longitude', 'cover_image_path', 'nama_opd')
            ->get()
            ->map(function ($inovasi) {
                $inovasi->cover_image_url = $inovasi->cover_image_path
                    ? Storage::url($inovasi->cover_image_path)
                    : 'https://via.placeholder.com/150x100.png/E2E8F0/4A5568?text=Inotekda';
                return $inovasi;
            });

        $googleMapsApiKey = config('services.google.maps_api_key');

        return view('portal.index', compact(
            'heroInovasi', // <-- Sekarang variabel ini ada untuk di-compact
            'featuredInovasis',
            'regularInovasis',
            'opdList',
            'lokasiInovasi',
            'googleMapsApiKey'
        ));
    }

    /**
     * Menampilkan halaman detail untuk satu inovasi.
     */
    public function show(Inovasi $inovasi)
    {
        if (!$inovasi->approved_at) {
            abort(404);
        }
        $inovasi->load('supportingDocuments');
        return view('portal.show', [
            'inovasi' => $inovasi,
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }
}
