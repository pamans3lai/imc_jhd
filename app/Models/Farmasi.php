<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmasi extends Model
{
    use HasFactory;

    protected $table = 'farmasis';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'generik',
        'kategori',
        'satuan',
        'stok_minimum',
        'stok_tersedia',
        'harga_beli',
        'harga_jual',
        'is_active',

    ];

    protected $casts = [
        'stok_tersedia' => 'integer',
        'stok_minimum' => 'integer',
        'harga_beli' => 'integer',
        'harga_jual' => 'integer',
        'is_active' => 'boolean',
    ];

    public function batches(): HasMany
    {
        return $this->hasMany(BatchFarmasi::class, 'farmasi_id');
    }

    public function mutasis(): HasMany
    {
        return $this->hasMany(MutasiFarmasi::class, 'farmasi_id');
    }


    // total stok accessor dinamis
    //
    public function getTotalStokAttribute(): int
    {
        return $this->batches()->sum('stok_tersedia');
    }
}
