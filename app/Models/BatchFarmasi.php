<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BatchFarmasi extends Model
{
    use HasFactory;

    protected $table = 'batch_farmasi';

    protected $fillable = [
        'farmasi_id',
        'nomor_batch',
        'expired_date',
        'stok_awal',
        'stok_tersedia',
        //'harga_beli',
    ];

    protected $casts = [
        'expired_date' => 'date',
        'stok_awal' => 'integer',
        'stok_tersedia' => 'integer',
       // 'harga_beli' => 'integer',
    ];

    public function farmasi(): BelongsTo
    {
        return $this->belongsTo(Farmasi::class, 'farmasi_id');
    }

    public function mutasis(): HasMany
    {
        return $this->hasMany(MutasiFarmasi::class, 'batch_farmasi_id');
    }

    protected static function booted(): void
    {
        static::saved(function (BatchFarmasi $batch) {
           $batch->farmasi?->updateQuietly([
                'stok_tersedia' => $batch->farmasi->batches()->sum('stok_tersedia'),
           ]);
    });

        static::deleted(function (BatchFarmasi $batch) {
            $batch->farmasi?->updateQuietly([
                'stok_tersedia' => $batch->farmasi->batches()->sum('stok_tersedia'),
            ]);
        });
    }
}
