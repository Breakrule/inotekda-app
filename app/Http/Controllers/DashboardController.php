<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use Illuminate\Support\Facades\DB;

// Hapus 'use Illuminate\Http\Request;' karena tidak lagi digunakan di method index
// Hapus 'use App\Models\Opd;' karena tidak lagi digunakan di sini

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard dengan data ringkasan.
     * Logika untuk tabel inovasi kini ditangani oleh Livewire.
     */
    public function index()
    {
        // Data untuk Chart Sebaran OPD
        $opdStats = Inovasi::query()
            ->select('nama_opd', DB::raw('COUNT(*) as total_inovasi'))
            ->groupBy('nama_opd')
            ->orderBy('total_inovasi', 'desc')
            ->get();

        $chartLabels = $opdStats->pluck('nama_opd');
        $chartData = $opdStats->pluck('total_inovasi');

        // Data untuk Kartu Statistik Utama
        $totalInovasi = Inovasi::count();
        $totalApproved = Inovasi::whereNotNull('approved_at')->count();
        $totalPending = $totalInovasi - $totalApproved;

        // Kirim hanya data yang diperlukan untuk komponen non-Livewire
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
