<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Services\AdminActivityLogger;
use App\Notifications\KlaimStatusNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KlaimVerificationController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.klaim.index', ['status' => 'pending']);
    }

    public function all(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $klaims = Klaim::query()
            ->with(['laporan.barang', 'laporan.pelapor', 'user', 'admin'])
            ->when($validated['status'] ?? null, fn (Builder $query, string $status) => $query->where('status_klaim', $status))
            ->when(($validated['status'] ?? null) === 'pending', fn (Builder $query) => $query->whereHas('laporan', fn (Builder $report) => $report
                ->where('status', Laporan::STATUS_PUBLISHED)
                ->where('jenis_laporan', 'ditemukan')))
            ->when($validated['q'] ?? null, fn (Builder $query, string $search) => $query
                ->where(fn (Builder $claims) => $claims
                    ->whereHas('laporan.barang', fn (Builder $barang) => $barang->where('nama_barang', 'like', '%'.$search.'%'))
                    ->orWhereHas('user', fn (Builder $user) => $user->where('nama', 'like', '%'.$search.'%'))))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.claims.index', [
            'klaims' => $klaims,
            'filters' => $validated,
        ]);
    }

    public function show(Klaim $klaim): View
    {
        $klaim->load(['laporan.barang', 'laporan.pelapor', 'user', 'admin']);

        return view('admin.claims.show', compact('klaim'));
    }

    public function update(Request $request, Klaim $klaim, AdminActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validate([
            'status_klaim' => ['required', Rule::in(['approved', 'rejected'])],
            'catatan_admin' => [
                Rule::requiredIf($request->input('status_klaim') === 'rejected'),
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($request, $klaim, $validated, $activityLogger): void {
            $report = Laporan::query()->lockForUpdate()->findOrFail($klaim->laporan_id);
            $lockedClaim = Klaim::query()->lockForUpdate()->with(['user', 'laporan.pelapor'])->findOrFail($klaim->id);
            Gate::authorize('verify', $lockedClaim);

            if ($validated['status_klaim'] === 'approved') {
                $anotherApprovedClaimExists = Klaim::query()
                    ->where('laporan_id', $report->id)
                    ->where('status_klaim', 'approved')
                    ->where('id', '<>', $lockedClaim->id)
                    ->exists();

                if ($anotherApprovedClaimExists) {
                    throw ValidationException::withMessages([
                        'status_klaim' => 'Laporan ini sudah memiliki klaim lain yang disetujui.',
                    ]);
                }
            }

            $lockedClaim->forceFill([
                'status_klaim' => $validated['status_klaim'],
                'admin_id' => $request->user()->getAuthIdentifier(),
                'catatan_admin' => $validated['catatan_admin'] ?? null,
            ])->save();

            $activityLogger->log(
                $request->user(),
                $validated['status_klaim'] === 'approved' ? 'klaim_disetujui' : 'klaim_ditolak',
                'Admin '.$request->user()->nama.' mengubah klaim #'.$lockedClaim->id.' menjadi '.$validated['status_klaim'].'.',
            );

            $isApproved = $validated['status_klaim'] === 'approved';
            $title = $isApproved ? 'Klaim disetujui' : 'Klaim ditolak';
            $message = $isApproved
                ? 'Klaim atas barang "'.$report->barang()->value('nama_barang').'" disetujui. Penyerahan tetap perlu dikonfirmasi oleh kedua pihak.'
                : 'Klaim atas barang "'.$report->barang()->value('nama_barang').'" ditolak.'
                    .(filled($validated['catatan_admin'] ?? null) ? ' Catatan admin: '.$validated['catatan_admin'] : '');

            $lockedClaim->user->notify(new KlaimStatusNotification($lockedClaim, $title, $message));

            if ($isApproved) {
                $lockedClaim->laporan->pelapor->notify(new KlaimStatusNotification(
                    $lockedClaim,
                    'Klaim barang menunggu penyerahan',
                    'Klaim atas barang "'.$report->barang()->value('nama_barang').'" disetujui. Lakukan konfirmasi setelah barang benar-benar diserahkan.',
                ));
            }
        });

        return back()->with('success', $validated['status_klaim'] === 'approved'
            ? 'Klaim disetujui. Pengaju dan pelapor sudah diberi notifikasi; penyerahan belum dianggap selesai.'
            : 'Klaim ditolak dan catatan verifikasi disimpan.');
    }
}
