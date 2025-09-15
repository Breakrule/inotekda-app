<?php

namespace App\Http\Controllers;

use App\Exports\InovasiExport;
use App\Models\Inovasi;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class LaporanController extends Controller
{
    use AuthorizesRequests;

    private function getFilteredInovasi(Request $request)
    {
        $query = Inovasi::query();
        if ($request->filled('search')) {
            $query->whereFullText(['nama_inovasi', 'inisiator'], $request->input('search'));
        }
        if ($request->filled('opd')) {
            $query->where('nama_opd', $request->input('opd'));
        }
        if ($request->filled('status')) {
            if ($request->input('status') == 'approved') $query->whereNotNull('approved_at');
            elseif ($request->input('status') == 'pending') $query->whereNull('approved_at');
        }
        return $query->with('supportingDocuments')->latest()->get();
    }
    
    public function exportExcel(Request $request)
    {
        $this->authorize('viewAny', User::class);
        return Excel::download(new InovasiExport($request), 'laporan-inovasi-' . now()->format('d-m-Y') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', User::class);
        $inovasis = $this->getFilteredInovasi($request);
        $pdf = Pdf::loadView('laporan.pdf', ['inovasis' => $inovasis]);
        return $pdf->download('laporan-inovasi-' . now()->format('d-m-Y') . '.pdf');
    }
}