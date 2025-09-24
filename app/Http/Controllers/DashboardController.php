<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Opd; // (BARU) Tambahkan model Opd
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Data untuk Chart OPD dan Statistik (tidak ada perubahan)
        $opdStats = Inovasi::query()
            ->select('nama_opd', DB::raw('COUNT(*) as total_inovasi'), DB::raw('COUNT(CASE WHEN approved_at IS NOT NULL THEN 1 END) as total_approved'))
            ->groupBy('nama_opd')->orderBy('total_inovasi', 'desc')->get();

        $chartLabels = $opdStats->pluck('nama_opd');
        $chartData = $opdStats->pluck('total_inovasi');

        // Query untuk Tabel Inovasi dengan Filter (tidak ada perubahan)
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

        // (DIUBAH) Ambil daftar OPD dari database, bukan dari tabel inovasi
        $opdList = Opd::orderBy('name')->get();
        // (BARU) Ambil ID pengguna yang sedang login
        $authUserId = \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::id() : null;
        // Kirim semua data ke view
        return view('dashboard', compact(
            'inovasis',
            'opdStats',
            'chartLabels',
            'chartData',
            'opdList',
            'authUserId' // <-- Tambahkan ini
        ));
    }
}
