<?php

namespace App\Http\Controllers\Absensi;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function cetakPDF()
    {
        $data = [
            'title' => 'Laporan Absensi Perpustakaan',
            'tanggal' => now()->format('d-m-Y'),
        ];

        $pdf = Pdf::loadView('admin.Absensi.Rekap.laporan', $data);

        return $pdf->download('laporan.pdf');
    }
}
