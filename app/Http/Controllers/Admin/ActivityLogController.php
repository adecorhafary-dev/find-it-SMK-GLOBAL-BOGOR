<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'aktivitas' => ['nullable', 'string', 'max:100'],
        ]);

        $aktivitasList = ActivityLog::query()->distinct()->orderBy('aktivitas')->pluck('aktivitas');
        $aktivitas = ActivityLog::query()
            ->with('user')
            ->when($filters['q'] ?? null, fn (Builder $query, string $search) => $query
                ->where(fn (Builder $activity) => $activity
                    ->where('deskripsi', 'like', '%'.$search.'%')
                    ->orWhereHas('user', fn (Builder $user) => $user->where('nama', 'like', '%'.$search.'%'))))
            ->when($filters['aktivitas'] ?? null, fn ($query, string $value) => $query->where('aktivitas', $value))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity.index', compact('aktivitas', 'aktivitasList', 'filters'));
    }
}
