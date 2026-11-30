<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LaporanManagementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', Rule::in(['hilang', 'ditemukan'])],
            'status' => ['nullable', Rule::in(['pending', 'published', 'verified', 'resolved', 'completed', 'rejected'])],
        ]);

        $laporans = Laporan::query()
            ->with(['barang', 'pelapor', 'admin'])
            ->when($filters['q'] ?? null, fn (Builder $query, string $search) => $query
                ->where(fn (Builder $reports) => $reports
                    ->whereHas('barang', fn (Builder $barang) => $barang->where('nama_barang', 'like', '%'.$search.'%'))
                    ->orWhereHas('pelapor', fn (Builder $user) => $user->where('nama', 'like', '%'.$search.'%'))))
            ->when($filters['jenis'] ?? null, fn (Builder $query, string $jenis) => $query->where('jenis_laporan', $jenis))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact('laporans', 'filters'));
    }

    public function show(Laporan $laporan): View
    {
        $laporan->load(['barang', 'pelapor', 'admin', 'klaims.user', 'klaims.admin']);

        return view('admin.reports.show', compact('laporan'));
    }
}
