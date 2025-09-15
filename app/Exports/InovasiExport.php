<?php

namespace App\Exports;

use App\Models\Inovasi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InovasiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        // Logika query ini menyalin filter dari DashboardController
        $query = Inovasi::query();

        if ($this->request->filled('search')) {
            $query->whereFullText(['nama_inovasi', 'inisiator'], $this->request->input('search'));
        }
        if ($this->request->filled('opd')) {
            $query->where('nama_opd', $this->request->input('opd'));
        }
        if ($this->request->filled('status')) {
            if ($this->request->input('status') == 'approved') {
                $query->whereNotNull('approved_at');
            } elseif ($this->request->input('status') == 'pending') {
                $query->whereNull('approved_at');
            }
        }
        
        return $query->with('supportingDocuments')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'OPD',
            'Nama Inovasi',
            'Nama Inisiator',
            'Tanggal Input',
            'Status Data Dukung',
            'Status Persetujuan',
        ];
    }

    public function map($inovasi): array
    {
        return [
            $inovasi->nama_opd,
            $inovasi->nama_inovasi,
            $inovasi->inisiator,
            $inovasi->created_at->format('d-m-Y'),
            $inovasi->hasAllMandatoryDocuments() ? 'Wajib Terpenuhi' : 'Wajib Belum Lengkap',
            $inovasi->approved_at ? 'Approved' : 'Belum di ACC',
        ];
    }
}