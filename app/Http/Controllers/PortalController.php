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
        // Optimize featured query: use select() and longer cache
        $allFeatured = Cache::remember('portal_featured_inovasis_v2', now()->addMinutes(30), function () {
            return Inovasi::whereNotNull('approved_at')
                ->where('is_featured', true)
                ->select(['id', 'nama_inovasi', 'slug', 'inisiator', 'nama_opd', 'jenis', 'tahapan', 'cover_image_path', 'cover_thumbnail_path', 'created_at', 'is_featured', 'rancang_bangun'])
                ->latest()
                ->get();
        });

        // (FIX) Clone collection before mutating to avoid corrupting the cache
        $featuredClone = clone $allFeatured;
        $heroInovasi = $featuredClone->shift();
        $featuredInovasis = $featuredClone->take(2);

        // Ambil daftar OPD dari cache (disimpan selama 1 jam)
        $opdList = Cache::remember('portal_opd_list', now()->addHours(1), function () {
            return Opd::select(['id', 'name'])->orderBy('name')->get();
        });

        // Ambil statistik ringkas untuk dashboard utama
        $stats = Cache::remember('portal_statistics', now()->addMinutes(15), function () {
            return [
                'total' => Inovasi::whereNotNull('approved_at')->count(),
                'opd_count' => Inovasi::whereNotNull('approved_at')->distinct('nama_opd')->count('nama_opd'),
                'digital' => Inovasi::whereNotNull('approved_at')->where('jenis', 'Digital')->count(),
                'non_digital' => Inovasi::whereNotNull('approved_at')->where('jenis', 'Non Digital')->count(),
                'penerapan' => Inovasi::whereNotNull('approved_at')->where('tahapan', 'Penerapan')->count(),
            ];
        });

        $googleMapsApiKey = config('services.google.maps_api_key');

        return view('portal.index', compact(
            'heroInovasi',
            'featuredInovasis',
            'opdList',
            'stats',
            'googleMapsApiKey'
        ));
    }

    /**
     * API for map locations to avoid blocking initial render.
     */
    public function mapLocations()
    {
        return Cache::remember('portal_map_locations_v2', now()->addMinutes(15), function () {
            return Inovasi::whereNotNull('approved_at')
                ->select(['nama_inovasi', 'slug', 'latitude', 'longitude', 'cover_image_path', 'nama_opd', 'jenis', 'tahapan', 'inisiator', 'is_featured', 'cover_thumbnail_path'])
                ->get()
                ->map(function ($inovasi) {
                    return [
                        'nama_inovasi' => $inovasi->nama_inovasi,
                        'slug' => $inovasi->slug,
                        'latitude' => (float) $inovasi->latitude,
                        'longitude' => (float) $inovasi->longitude,
                        'cover_image_url' => $inovasi->cover_thumbnail_path
                            ? Storage::url($inovasi->cover_thumbnail_path)
                            : ($inovasi->cover_image_path
                                ? Storage::url($inovasi->cover_image_path)
                                : asset('images/placeholder-inovasi.webp')),
                        'nama_opd' => $inovasi->nama_opd,
                        'jenis' => $inovasi->jenis,
                        'tahapan' => $inovasi->tahapan,
                        'inisiator' => $inovasi->inisiator,
                        'is_featured' => $inovasi->is_featured,
                        'url' => route('portal.show', $inovasi->slug),
                    ];
                });
        });
    }

    /**
     * Menampilkan halaman detail untuk satu inovasi.
     */
    public function show(Inovasi $inovasi)
    {
        if (!$inovasi->approved_at) {
            abort(404);
        }
        $inovasi->load('supportingDocuments.documentType');
        return view('portal.show', [
            'inovasi' => $inovasi,
            'googleMapsApiKey' => config('services.google.maps_api_key')
        ]);
    }
}
