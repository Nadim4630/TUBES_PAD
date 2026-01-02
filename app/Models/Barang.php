<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $fillable = [
        'kode', 'nama', 'satuan', 'rak', 'stok', 'stok_min',
    ];

    public function transaksiMasuks(): HasMany
    {
        return $this->hasMany(TransaksiMasuk::class);
    }

    public function transaksiKeluars(): HasMany
    {
        return $this->hasMany(TransaksiKeluar::class);
    }
}
