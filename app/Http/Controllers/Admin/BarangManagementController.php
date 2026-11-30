<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Services\AdminActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarangManagementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:255'],
        ]);

        $barangs = Barang::query()
            ->withCount('laporans')
            ->when($filters['q'] ?? null, fn (Builder $query, string $search) => $query
                ->where(fn (Builder $barang) => $barang
                    ->where('nama_barang', 'like', '%'.$search.'%')
                    ->orWhere('merk', 'like', '%'.$search.'%')))
            ->when($filters['kategori'] ?? null, fn (Builder $query, string $kategori) => $query->where('kategori', $kategori))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $kategoriList = Barang::query()->distinct()->orderBy('kategori')->pluck('kategori');

        return view('admin.items.index', compact('barangs', 'kategoriList', 'filters'));
    }

    public function show(Barang $barang): View
    {
        $barang->load(['laporans' => fn ($query) => $query->with('pelapor')->latest('created_at')]);

        return view('admin.items.show', compact('barang'));
    }

    public function edit(Barang $barang): View
    {
        return view('admin.items.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang, AdminActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'merk' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($request, $barang, $validated, $activityLogger): void {
            $lockedBarang = Barang::query()->lockForUpdate()->findOrFail($barang->id);
            $lockedBarang->update($validated);

            $activityLogger->log(
                $request->user(),
                'barang_diperbarui',
                'Admin memperbarui data barang #'.$lockedBarang->id.' ('.$lockedBarang->nama_barang.').',
            );
        });

        return redirect()->route('admin.barang.show', $barang)
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Request $request, Barang $barang, AdminActivityLogger $activityLogger): RedirectResponse
    {
        DB::transaction(function () use ($request, $barang, $activityLogger): void {
            $lockedBarang = Barang::query()->lockForUpdate()->findOrFail($barang->id);

            abort_if($lockedBarang->laporans()->exists(), 409, 'Barang yang sudah terhubung ke laporan tidak dapat dihapus.');

            $name = $lockedBarang->nama_barang;
            $lockedBarang->delete();

            $activityLogger->log(
                $request->user(),
                'barang_dihapus',
                'Admin menghapus data barang #'.$barang->id.' ('.$name.').',
            );
        });

        return redirect()->route('admin.barang.index')
            ->with('success', 'Data barang yang belum digunakan berhasil dihapus.');
    }
}
