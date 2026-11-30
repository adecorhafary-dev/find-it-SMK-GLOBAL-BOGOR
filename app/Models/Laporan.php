<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property string|null $foto
 * @property int $id
 * @property string $status
 */
#[Fillable([
    'barang_id',
    'user_id',
    'admin_id',
    'jenis_laporan',
    'lokasi',
    'tanggal_kejadian',
    'tanggal_laporan',
    'foto',
    'status',
    'catatan_admin',
])]
class Laporan extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_COMPLETED = 'completed';

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
            'tanggal_laporan' => 'date',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function klaims(): HasMany
    {
        return $this->hasMany(Klaim::class);
    }
}
