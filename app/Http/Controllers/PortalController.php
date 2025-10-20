<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache; // 1. Tambahkan "use Cache"

class PortalController extends Controller
{
    /**
     * Menampilkan galeri inovasi publik dengan fitur unggulan, filter, dan pencarian.
     */
    public function index()
    {
        $allFeatured = Cache::remember('portal_featured_inovasis', now()->addMinutes(10), function () {
            return Inovasi::whereNotNull('approved_at')
                ->where('is_featured', true)
                ->latest()
                ->get();
        });

        // (BAGIAN KUNCI) Inovasi pertama menjadi "Hero", sisanya menjadi unggulan sekunder
        $heroInovasi = $allFeatured->shift(); // <- Variabel $heroInovasi dibuat di sini
        $featuredInovasis = $allFeatured->take(2);

        // 4. Ambil daftar OPD dari cache (disimpan selama 1 jam)
        $opdList = Cache::remember('portal_opd_list', now()->addHours(1), function () {
            return Opd::orderBy('name')->get();
        });

        // Query dasar untuk inovasi reguler
        $query = Inovasi::whereNotNull('approved_at')
            ->where('is_featured', false);

        $allFeaturedIds = Inovasi::where('is_featured', true)->pluck('id');
        $regularInovasis = $query->whereNotIn('id', $allFeaturedIds)
            ->latest()
            ->paginate(9);

        $opdList = Opd::orderBy('name')->get();

        // 5. Ambil data peta dari cache (disimpan selama 10 menit)
        $lokasiInovasi = Cache::remember('portal_map_locations', now()->addMinutes(10), function () {
            return Inovasi::whereNotNull('approved_at')
                ->select('nama_inovasi', 'slug', 'latitude', 'longitude', 'cover_image_path', 'nama_opd')
                ->get()
                ->map(function ($inovasi) {
                    $inovasi->cover_image_url = $inovasi->cover_image_path
                        ? Storage::url($inovasi->cover_image_path)
                        : 'https://via.placeholder.com/150x100.png/E2E8F0/4A5568?text=Inotekda';
                    return $inovasi;
                });
        });

        $googleMapsApiKey = config('services.google.maps_api_key');

        return view('portal.index', compact(
            'heroInovasi',
            'featuredInovasis',
            'opdList', // Ini akan kita kirim ke komponen Livewire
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
