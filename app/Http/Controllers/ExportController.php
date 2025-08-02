<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use PDF;

class ExportController extends Controller
{
    public function exportPDF()
    {
        $data = Peminjaman::with('mahasiswa', 'alat')->get();
        $pdf = PDF::loadView('exports.peminjaman-pdf', compact('data'));
        return $pdf->download('data-peminjaman.pdf');
    }
}


