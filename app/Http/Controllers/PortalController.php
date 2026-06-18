<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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

        // Ambil statistik ringkas untuk dashboard utama
        $stats = Cache::remember('portal_statistics', now()->addMinutes(15), function () {
            $row = DB::selectOne("
                SELECT
                    COUNT(*) as total,
                    COUNT(DISTINCT nama_opd) as opd_count,
                    SUM(jenis = 'Digital') as digital,
                    SUM(jenis = 'Non Digital') as non_digital,
                    SUM(tahapan = 'Penerapan') as penerapan
                FROM inovasis
                WHERE approved_at IS NOT NULL
            ");

            return [
                'total' => (int) $row->total,
                'opd_count' => (int) $row->opd_count,
                'digital' => (int) $row->digital,
                'non_digital' => (int) $row->non_digital,
                'penerapan' => (int) $row->penerapan,
            ];
        });

        $googleMapsApiKey = config('services.google.maps_api_key');

        return view('portal.index', compact(
            'heroInovasi',
            'featuredInovasis',
            'stats',
            'googleMapsApiKey'
        ));
    }

    /**
     * Menampilkan halaman Galeri Inovasi Daerah (terpisah dari homepage untuk performa).
     */
    public function galery()
    {
        $stats = Cache::remember('portal_statistics', now()->addMinutes(15), function () {
            $row = DB::selectOne("
                SELECT
                    COUNT(*) as total,
                    COUNT(DISTINCT nama_opd) as opd_count,
                    SUM(jenis = 'Digital') as digital,
                    SUM(jenis = 'Non Digital') as non_digital,
                    SUM(tahapan = 'Penerapan') as penerapan
                FROM inovasis
                WHERE approved_at IS NOT NULL
            ");

            return [
                'total' => (int) ($row->total ?? 0),
                'opd_count' => (int) ($row->opd_count ?? 0),
                'digital' => (int) ($row->digital ?? 0),
                'non_digital' => (int) ($row->non_digital ?? 0),
                'penerapan' => (int) ($row->penerapan ?? 0),
            ];
        });

        return view('portal.galery', compact('stats'));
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
