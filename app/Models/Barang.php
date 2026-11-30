<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $nama_barang
 */
#[Fillable(['nama_barang', 'kategori', 'merk', 'deskripsi'])]
class Barang extends Model
{
    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}
