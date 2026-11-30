<?php

namespace App\Policies;

use App\Models\Laporan;
use App\Models\User;

class LaporanPolicy
{
    public function claim(User $user, Laporan $laporan): bool
    {
        return $user->role === 'student'
            && $laporan->jenis_laporan === 'ditemukan'
            && $laporan->status === Laporan::STATUS_PUBLISHED
            && $laporan->user_id !== $user->getAuthIdentifier();
    }

    public function complete(User $user, Laporan $laporan): bool
    {
        if ($user->getAuthIdentifier() !== $laporan->user_id
            || $laporan->status !== Laporan::STATUS_PUBLISHED) {
            return false;
        }

        return $laporan->klaims()
            ->where('status_klaim', 'approved')
            ->whereNotNull('pelapor_confirmed_at')
            ->whereNotNull('pengaju_confirmed_at')
            ->exists();
    }
}
