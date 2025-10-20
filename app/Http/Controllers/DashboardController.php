<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // (DIUBAH) Tambahkan kembali DB::raw() untuk menghitung total_approved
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

        return view('dashboard', compact(
            'opdStats',
            'chartLabels',
            'chartData',
            'totalInovasi',
            'totalApproved',
            'totalPending'
        ));
    }
}
