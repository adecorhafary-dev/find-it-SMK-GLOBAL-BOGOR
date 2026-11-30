<?php

namespace App\Policies;

use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\User;

class KlaimPolicy
{
    public function create(User $user, Laporan $laporan): bool
    {
        return $user->role === 'student'
            && $laporan->jenis_laporan === 'ditemukan'
            && $laporan->status === Laporan::STATUS_PUBLISHED
            && $laporan->user_id !== $user->getAuthIdentifier();
    }

    public function view(User $user, Klaim $klaim): bool
    {
        return $klaim->user_id === $user->getAuthIdentifier()
            || $klaim->laporan()->where('user_id', $user->getAuthIdentifier())->exists()
            || $user->role === 'admin';
    }

    public function verify(User $user, Klaim $klaim): bool
    {
        return $user->role === 'admin'
            && $klaim->status_klaim === 'pending'
            && $klaim->laporan()->where('status', Laporan::STATUS_PUBLISHED)->exists();
    }

    public function confirmHandover(User $user, Klaim $klaim): bool
    {
        if ($klaim->status_klaim !== 'approved'
            || $klaim->laporan->status !== Laporan::STATUS_PUBLISHED) {
            return false;
        }

        return $user->getAuthIdentifier() === $klaim->user_id
            || $user->getAuthIdentifier() === $klaim->laporan->user_id;
    }

    public function completeReport(User $user, Laporan $laporan): bool
    {
        if ($laporan->user_id !== $user->getAuthIdentifier()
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
