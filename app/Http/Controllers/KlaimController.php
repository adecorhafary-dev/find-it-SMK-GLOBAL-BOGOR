<?php

namespace App\Http\Controllers;

use App\Models\Klaim;
use App\Models\Laporan;
use App\Notifications\KlaimStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class KlaimController extends Controller
{
    public function store(Request $request, Laporan $laporan): RedirectResponse
    {
        Gate::authorize('claim', $laporan);

        $validated = $request->validate([
            'keterangan' => ['required', 'string', 'min:20', 'max:5000'],
        ]);

        $klaim = DB::transaction(function () use ($request, $laporan, $validated): Klaim {
            $lockedReport = Laporan::query()->lockForUpdate()->findOrFail($laporan->id);
            Gate::authorize('claim', $lockedReport);

            $hasPendingClaim = Klaim::query()
                ->where('laporan_id', $lockedReport->id)
                ->where('user_id', $request->user()->getAuthIdentifier())
                ->where('status_klaim', 'pending')
                ->exists();

            if ($hasPendingClaim) {
                throw ValidationException::withMessages([
                    'keterangan' => 'Kamu sudah memiliki klaim yang sedang menunggu verifikasi untuk laporan ini.',
                ]);
            }

            $hasApprovedClaim = Klaim::query()
                ->where('laporan_id', $lockedReport->id)
                ->where('status_klaim', 'approved')
                ->exists();

            if ($hasApprovedClaim) {
                throw ValidationException::withMessages([
                    'keterangan' => 'Laporan ini sudah memiliki klaim yang disetujui.',
                ]);
            }

            return Klaim::create([
                'laporan_id' => $lockedReport->id,
                'user_id' => $request->user()->getAuthIdentifier(),
                'tanggal_klaim' => now()->toDateString(),
                'status_klaim' => 'pending',
                'keterangan' => $validated['keterangan'],
                'admin_id' => null,
                'catatan_admin' => null,
            ]);
        });

        return redirect()
            ->route('siswa.klaim.index')
            ->with('success', 'Klaim berhasil diajukan dan sedang menunggu verifikasi admin.')
            ->with('created_klaim_id', $klaim->id);
    }

    public function index(Request $request): View
    {
        $userId = $request->user()->getAuthIdentifier();

        $klaims = Klaim::query()
            ->with([
                'laporan.barang',
                'laporan.pelapor',
                'user',
                'admin',
            ])
            ->where(function ($query) use ($userId): void {
                $query->where('user_id', $userId)
                    ->orWhereIn('laporan_id', Laporan::query()
                        ->where('user_id', $userId)
                        ->select('id'));
            })
            ->latest('created_at')
            ->paginate(10);

        $notifications = $request->user()->notifications()->latest()->limit(10)->get();

        return view('student.claims.index', compact('klaims', 'notifications'));
    }

    public function confirmHandover(Request $request, Klaim $klaim): RedirectResponse
    {
        Gate::authorize('confirmHandover', $klaim);

        $confirmation = DB::transaction(function () use ($request, $klaim): array {
            $lockedClaim = Klaim::query()->lockForUpdate()->with('laporan')->findOrFail($klaim->id);
            Gate::authorize('confirmHandover', $lockedClaim);

            $userId = $request->user()->getAuthIdentifier();
            $isReporter = $lockedClaim->laporan->user_id === $userId;
            $column = $isReporter ? 'pelapor_confirmed_at' : 'pengaju_confirmed_at';

            if ($lockedClaim->{$column} !== null) {
                throw ValidationException::withMessages([
                    'handover' => 'Konfirmasi penyerahan dari akunmu sudah tercatat.',
                ]);
            }

            $lockedClaim->{$column} = now();
            $lockedClaim->save();

            $lockedClaim->load(['laporan.pelapor', 'user']);
            $currentUser = $request->user();
            $otherParty = $isReporter ? $lockedClaim->user : $lockedClaim->laporan->pelapor;

            $otherParty->notify(new KlaimStatusNotification(
                $lockedClaim,
                'Konfirmasi penyerahan barang',
                $currentUser->nama.' telah mengonfirmasi penyerahan barang. Silakan konfirmasi dari akunmu.',
            ));

            $bothConfirmed = $lockedClaim->pelapor_confirmed_at !== null
                && $lockedClaim->pengaju_confirmed_at !== null;

            if ($bothConfirmed) {
                foreach ([$lockedClaim->laporan->pelapor, $lockedClaim->user] as $recipient) {
                    $recipient->notify(new KlaimStatusNotification(
                        $lockedClaim,
                        'Penyerahan barang dikonfirmasi kedua pihak',
                        'Kedua pihak sudah mengonfirmasi penyerahan. Pemilik laporan dapat menyelesaikan postingan.',
                    ));
                }
            }

            return ['is_reporter' => $isReporter, 'both_confirmed' => $bothConfirmed];
        });

        $message = $confirmation['both_confirmed']
            ? 'Konfirmasi tercatat. Kedua pihak telah mengonfirmasi penyerahan; pemilik laporan dapat menyelesaikan postingan.'
            : 'Konfirmasi penyerahan berhasil dicatat. Menunggu konfirmasi pihak lainnya.';

        return redirect()->route('siswa.klaim.index')->with('success', $message);
    }

    public function markNotificationRead(Request $request, string $notification): RedirectResponse
    {
        $ownedNotification = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $ownedNotification->markAsRead();

        return back();
    }
}
