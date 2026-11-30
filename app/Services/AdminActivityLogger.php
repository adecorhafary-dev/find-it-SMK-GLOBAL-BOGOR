<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;

class AdminActivityLogger
{
    public function log(User $admin, string $activity, string $description): void
    {
        ActivityLog::create([
            'user_id' => $admin->getAuthIdentifier(),
            'aktivitas' => $activity,
            'deskripsi' => $description,
        ]);
    }
}
