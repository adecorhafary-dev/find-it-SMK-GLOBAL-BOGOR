<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $laporan_id
 * @property string $status_klaim
 * @property \Illuminate\Support\Carbon|null $pelapor_confirmed_at
 * @property \Illuminate\Support\Carbon|null $pengaju_confirmed_at
 */
#[Fillable([
    'laporan_id',
    'user_id',
    'admin_id',
    'tanggal_klaim',
    'status_klaim',
    'keterangan',
    'catatan_admin',
    'pelapor_confirmed_at',
    'pengaju_confirmed_at',
])]
class Klaim extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal_klaim' => 'date',
            'pelapor_confirmed_at' => 'datetime',
            'pengaju_confirmed_at' => 'datetime',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
