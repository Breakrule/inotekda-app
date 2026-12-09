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

        // Consolidated stats: single query for totals, featured, and jenis breakdown
        $stats = Inovasi::query()
            ->selectRaw("
                COUNT(*) as total_inovasi,
                COUNT(CASE WHEN approved_at IS NOT NULL THEN 1 END) as total_approved,
                COUNT(CASE WHEN is_featured = 1 THEN 1 END) as total_featured,
                COUNT(CASE WHEN jenis = 'Digital' THEN 1 END) as jenis_digital
            ")
            ->first();

        $totalInovasi = $stats->total_inovasi;
        $totalApproved = $stats->total_approved;
        $totalPending = $totalInovasi - $totalApproved;
        $totalFeatured = $stats->total_featured;

        // Jenis breakdown
        $jenisDigital = $stats->jenis_digital;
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
