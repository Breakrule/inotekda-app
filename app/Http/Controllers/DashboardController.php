<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use Illuminate\Http\Request; // <-- PASTIKAN INI ADA
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; // <-- Tambahkan ini untuk Full-text search nanti

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard dengan chart dan tabel inovasi.
     */
    public function index(Request $request) // <-- Tambahkan Request $request
    {
        // --- Data untuk Chart dan Statistik (tetap sama) ---
        $opdStats = Inovasi::query()
            ->select('nama_opd', DB::raw('COUNT(*) as total_inovasi'), DB::raw('COUNT(CASE WHEN approved_at IS NOT NULL THEN 1 END) as total_approved'))
            ->groupBy('nama_opd')->orderBy('total_inovasi', 'desc')->get();

        $chartLabels = $opdStats->pluck('nama_opd');
        $chartData = $opdStats->pluck('total_inovasi');
        // ----------------------------------------------------

        // (BARU) Query dasar untuk tabel inovasi
        $inovasiQuery = Inovasi::query();

        // Terapkan filter berdasarkan input dari URL
        // Filter by Search Query
        if ($request->filled('search')) {
            $search = $request->input('search');
            // Ganti baris di bawah ini ke 'whereFullText' jika Anda sudah menjalankan migrasi FTS
            $inovasiQuery->where(function ($query) use ($search) {
                $query->where('nama_inovasi', 'LIKE', "%{$search}%")
                      ->orWhere('inisiator', 'LIKE', "%{$search}%");
            });
        }

        // Filter by OPD
        if ($request->filled('opd')) {
            $inovasiQuery->where('nama_opd', $request->input('opd'));
        }

        // Filter by Status
        if ($request->filled('status')) {
            if ($request->input('status') == 'approved') {
                $inovasiQuery->whereNotNull('approved_at');
            } elseif ($request->input('status') == 'pending') {
                $inovasiQuery->whereNull('approved_at');
            }
        }

        // Ambil data inovasi setelah difilter
        $inovasis = $inovasiQuery->with(['user', 'supportingDocuments'])->latest()->get();

        // (BARU) Ambil daftar unik OPD untuk dropdown filter
        $opdList = Inovasi::select('nama_opd')->distinct()->orderBy('nama_opd')->get();

        // Kirim semua data yang diperlukan ke view
        return view('dashboard', [
            'inovasis' => $inovasis, // Data inovasi yang sudah difilter
            'opdStats' => $opdStats,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'opdList' => $opdList, // Data untuk dropdown OPD
        ]);
    }
}
