<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LaporanVerificationController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.laporan.index', ['status' => Laporan::STATUS_PENDING]);
    }

    public function update(Request $request, Laporan $laporan, AdminActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['published', 'rejected'])],
            'catatan_admin' => [
                Rule::requiredIf($request->input('status') === 'rejected'),
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($request, $laporan, $validated, $activityLogger): void {
            $lockedReport = Laporan::query()->lockForUpdate()->findOrFail($laporan->id);
            abort_unless($lockedReport->status === Laporan::STATUS_PENDING, 409, 'Laporan ini sudah diverifikasi.');

            $lockedReport->forceFill([
                'status' => $validated['status'],
                'admin_id' => $request->user()->getAuthIdentifier(),
                'catatan_admin' => $validated['status'] === Laporan::STATUS_REJECTED
                    ? $validated['catatan_admin']
                    : null,
            ])->save();

            $activityLogger->log(
                $request->user(),
                $validated['status'] === Laporan::STATUS_REJECTED ? 'laporan_ditolak' : 'laporan_dipublikasikan',
                'Admin '.$request->user()->nama.' mengubah laporan #'.$lockedReport->id.' menjadi '.$validated['status'].'.',
            );
        });

        return back()->with('success', $validated['status'] === 'published'
            ? 'Laporan berhasil disetujui dan dipublikasikan.'
            : 'Laporan ditolak dan catatan admin disimpan.');
    }
}
