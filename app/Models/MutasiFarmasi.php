<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiFarmasi extends Model
{
    use HasFactory;

    protected $table = 'mutasi_farmasi';

    protected $fillable = [
        'farmasi_id',
        'batch_farmasi_id', // Opsional, jika mutasi mencatat batch spesifik
        'jenis_mutasi',     // Contoh: 'masuk', 'keluar', 'penyesuaian'
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
        'keterangan',
        'user_id',          // Opsional, jika mencatat user/apoteker yang menginput
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'stok_sebelum' => 'integer',
        'stok_sesudah' => 'integer',
    ];

    public function farmasi(): BelongsTo
    {
        return $this->belongsTo(Farmasi::class, 'farmasi_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(BatchFarmasi::class, 'batch_farmasi_id');
    }

    protected static function booted(): void
    {
        static::creating(function (MutasiFarmasi $mutasi) {
            $stokSebelum = $mutasi->batch
            ? $mutasi->batch->stok_tersedia
            : ($mutasi->farmasi?->stok_tersedia ?? 0);

            $mutasi->stok_sebelum = $stokSebelum;

            $mutasi->stok_sesudah = match ($mutasi->jenis_mutasi) {
                'masuk' => $stokSebelum + $mutasi->jumlah,
                'keluar' => max(0, $stokSebelum - $mutasi->jumlah),
                'penyesuaian' => $mutasi->jumlah,
                default => $stokSebelum,
            };
        });

        static::created(function (MutasiFarmasi $mutasi) {
            DB::transaction(function () use ($mutasi) {
                if ($mutasi->batch) {
                    $mutasi->batch->update([
                    'stok_tersedia' => $mutasi->stok_sesudah,
                    ]);
                } elseif ($mutasi->farmasi) {
                    $mutasi->farmasi->update([
                    'stok_tersedia' => $mutasi->stok_sesudah,
                    ]);
                }
            });
        });
    }
}
