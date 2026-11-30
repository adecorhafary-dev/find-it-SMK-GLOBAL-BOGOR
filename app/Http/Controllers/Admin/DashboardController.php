<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Klaim;
use App\Models\Laporan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalBarang' => Barang::count(),
            'totalLaporan' => Laporan::count(),
            'laporanMenunggu' => Laporan::where('status', Laporan::STATUS_PENDING)->count(),
            'totalKlaim' => Klaim::count(),
            'klaimMenunggu' => Klaim::where('status_klaim', 'pending')->count(),
            'barangDitemukan' => Laporan::where('jenis_laporan', 'ditemukan')
                ->where('status', Laporan::STATUS_PUBLISHED)
                ->count(),
            'barangSelesai' => Laporan::whereIn('status', [Laporan::STATUS_COMPLETED, 'resolved'])->count(),
            'laporanTerbaru' => Laporan::with(['barang', 'pelapor'])
                ->latest('created_at')
                ->limit(6)
                ->get(),
            'aktivitasTerbaru' => ActivityLog::with('user')->latest()->limit(6)->get(),
        ]);
    }
}
