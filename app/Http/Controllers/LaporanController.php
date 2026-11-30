<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaporanRequest;
use App\Models\Barang;
use App\Models\Laporan;
use App\Services\AdminActivityLogger;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class LaporanController extends Controller
{
    public function create(): View
    {
        return view('student.reports.create');
    }

    public function store(StoreLaporanRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $photoPath = $request->file('foto')->store('reports', 'public');

        if (! $photoPath) {
            throw ValidationException::withMessages([
                'foto' => 'Foto gagal disimpan. Silakan coba unggah kembali.',
            ]);
        }

        try {
            $laporan = DB::transaction(function () use ($validated, $request, $photoPath): Laporan {
                $barang = Barang::create([
                    'nama_barang' => $validated['nama_barang'],
                    'kategori' => $validated['kategori'],
                    'merk' => $validated['merk'] ?? null,
                    'deskripsi' => $validated['deskripsi'],
                ]);

                return Laporan::create([
                    'barang_id' => $barang->id,
                    'user_id' => $request->user()->getAuthIdentifier(),
                    'jenis_laporan' => $validated['jenis_laporan'],
                    'lokasi' => $validated['lokasi'],
                    'tanggal_kejadian' => $validated['tanggal_kejadian'],
                    'tanggal_laporan' => now()->toDateString(),
                    'foto' => $photoPath,
                    'status' => 'pending',
                    'admin_id' => null,
                    'catatan_admin' => null,
                ]);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($photoPath);

            throw $exception;
        }

        return redirect()
            ->route('siswa.laporan.index')
            ->with('success', 'Laporan berhasil dikirim dan sedang menunggu verifikasi admin.')
            ->with('created_laporan_id', $laporan->id);
    }

    public function index(): View
    {
        $laporans = Laporan::query()
            ->with([
                'barang',
                'admin' => fn (BelongsTo $query) => $query->select('id', 'nama'),
                'klaims' => fn ($query) => $query->where('status_klaim', 'approved'),
            ])
            ->where('user_id', request()->user()->getAuthIdentifier())
            ->latest('created_at')
            ->paginate(10);

        return view('student.reports.index', compact('laporans'));
    }

    public function complete(Request $request, Laporan $laporan, AdminActivityLogger $activityLogger): RedirectResponse
    {
        Gate::authorize('complete', $laporan);

        DB::transaction(function () use ($request, $laporan, $activityLogger): void {
            $lockedReport = Laporan::query()->lockForUpdate()->findOrFail($laporan->id);
            Gate::authorize('complete', $lockedReport);

            $lockedReport->forceFill(['status' => Laporan::STATUS_COMPLETED])->save();

            $activityLogger->log(
                $request->user(),
                'postingan_diselesaikan',
                'Pemilik menyelesaikan laporan #'.$lockedReport->id.' ('.$lockedReport->barang()->value('nama_barang').') setelah konfirmasi penyerahan.',
            );
        });

        return redirect()->route('siswa.laporan.index')
            ->with('success', 'Postingan diselesaikan. Riwayat dan klaim tetap tersimpan.');
    }
}
