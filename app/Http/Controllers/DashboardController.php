<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $opdStats = Inovasi::query()
            ->select(
                'nama_opd',
                DB::raw('COUNT(*) as total_inovasi'),
                DB::raw('COUNT(CASE WHEN approved_at IS NOT NULL THEN 1 END) as total_approved')
            )
            ->groupBy('nama_opd')->orderBy('total_inovasi', 'desc')->get();

        $chartLabels = $opdStats->pluck('nama_opd');
        $chartData = $opdStats->pluck('total_inovasi');

        // Data Statistik Utama
        $totalInovasi = Inovasi::count();
        $totalApproved = Inovasi::whereNotNull('approved_at')->count();
        $totalPending = $totalInovasi - $totalApproved;
        $totalFeatured = Inovasi::where('is_featured', true)->count();

        // Jenis breakdown
        $jenisDigital = Inovasi::where('jenis', 'Digital')->count();
        $jenisNonDigital = $totalInovasi - $jenisDigital;

        // Tahapan breakdown
        $tahapanStats = Inovasi::query()
            ->select('tahapan', DB::raw('COUNT(*) as total'))
            ->groupBy('tahapan')
            ->pluck('total', 'tahapan');

        return view('dashboard', compact(
            'opdStats',
            'chartLabels',
            'chartData',
            'totalInovasi',
            'totalApproved',
            'totalPending',
            'totalFeatured',
            'jenisDigital',
            'jenisNonDigital',
            'tahapanStats'
        ));
    }
}
