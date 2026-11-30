<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('student.dashboard', [
            'totalLaporan' => Laporan::published()->count(),
            'jumlahHilang' => Laporan::published()->where('jenis_laporan', 'hilang')->count(),
            'jumlahDitemukan' => Laporan::published()->where('jenis_laporan', 'ditemukan')->count(),
            'laporanTerbaru' => Laporan::published()->with('barang')
                ->latest('tanggal_kejadian')
                ->latest('id')
                ->limit(3)
                ->get(),
        ]);
    }
}
