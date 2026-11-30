<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Klaim;
use App\Models\Laporan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function hilang(Request $request): View
    {
        return $this->listing($request, 'hilang');
    }

    public function ditemukan(Request $request): View
    {
        return $this->listing($request, 'ditemukan');
    }

    public function show(Laporan $laporan): View
    {
        abort_unless(
            $laporan->status === Laporan::STATUS_PUBLISHED || $laporan->user_id === auth()->id(),
            404,
        );

        $laporan->load(['barang', 'pelapor']);

        return view('student.items.show', [
            'laporan' => $laporan,
            'klaimSayaPending' => Klaim::query()
                ->where('laporan_id', $laporan->id)
                ->where('user_id', auth()->id())
                ->where('status_klaim', 'pending')
                ->exists(),
            'fotoUrl' => $laporan->foto
                ? asset('storage/'.$laporan->foto)
                : null,
        ]);
    }

    private function listing(Request $request, ?string $forcedJenis = null): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'jenis' => ['nullable', Rule::in(['hilang', 'ditemukan'])],
            'status' => ['nullable', Rule::in([Laporan::STATUS_PUBLISHED])],
        ]);

        $jenis = $forcedJenis ?? ($filters['jenis'] ?? null);

        $laporans = Laporan::query()
            ->published()
            ->with('barang')
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->whereHas('barang', fn (Builder $barang) => $barang
                    ->where('nama_barang', 'like', '%'.$search.'%'));
            })
            ->when($filters['kategori'] ?? null, function (Builder $query, string $kategori): void {
                $query->whereHas('barang', fn (Builder $barang) => $barang->where('kategori', $kategori));
            })
            ->when($jenis, fn (Builder $query, string $value) => $query->where('jenis_laporan', $value))
            ->when($filters['status'] ?? null, fn (Builder $query, string $value) => $query->where('status', $value))
            ->latest('tanggal_kejadian')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $kategoriList = Barang::query()
            ->whereHas('laporans', fn (Builder $query) => $query->published())
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('student.items.index', [
            'laporans' => $laporans,
            'kategoriList' => $kategoriList,
            'filters' => array_merge($filters, ['jenis' => $jenis]),
            'forcedJenis' => $forcedJenis,
            'pageTitle' => match ($forcedJenis) {
                'hilang' => 'Barang dicari',
                'ditemukan' => 'Barang ditemukan',
                default => 'Semua barang',
            },
        ]);
    }
}
