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
    public function index(Request $request)
    {
        // 1. Data untuk Chart OPD dan Statistik
        $opdStats = Inovasi::query()
            ->select('nama_opd', DB::raw('COUNT(*) as total_inovasi'), DB::raw('COUNT(CASE WHEN approved_at IS NOT NULL THEN 1 END) as total_approved'))
            ->groupBy('nama_opd')->orderBy('total_inovasi', 'desc')->get();

        $chartLabels = $opdStats->pluck('nama_opd');
        $chartData = $opdStats->pluck('total_inovasi');

        // 2. Query untuk Tabel Inovasi dengan Filter
        $inovasiQuery = Inovasi::query();
        if ($request->filled('search')) {
            $search = $request->input('search');
            $inovasiQuery->whereFullText(['nama_inovasi', 'inisiator'], $search);
        }
        if ($request->filled('opd')) {
            $inovasiQuery->where('nama_opd', $request->input('opd'));
        }
        if ($request->filled('status')) {
            if ($request->input('status') == 'approved') {
                $inovasiQuery->whereNotNull('approved_at');
            } elseif ($request->input('status') == 'pending') {
                $inovasiQuery->whereNull('approved_at');
            }
        }
        $inovasis = $inovasiQuery->with(['user', 'supportingDocuments'])->latest()->get();

        // 3. Data untuk dropdown filter
        $opdList = Inovasi::select('nama_opd')->distinct()->orderBy('nama_opd')->get();

        // 4. Kirim semua data yang diperlukan ke view
        return view('dashboard', compact(
            'opdStats',
            'chartLabels',
            'chartData',
            'inovasis',
            'opdList'
        ));
    }
}
