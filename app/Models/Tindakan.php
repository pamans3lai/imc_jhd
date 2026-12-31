<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Tindakan extends Model
{
  //  use SoftDeletes;

    protected $fillable = [
        'kode_tindakan',
        'nama_tindakan',
        'kategori',
        'jasa_dokter',
        'jasa_sarana',
        'bhp',
        'total_tarif',
        'keterangan',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'jasa_dokter' => 'integer',
            'jasa_sarana' => 'integer',
            'bhp' => 'integer',
            'total_tarif' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Tindakan $tindakan) {
            $tindakan->total_tarif = ($tindakan->jasa_dokter ?? 0)
            + ($tindakan->jasa_sarana ?? 0)
            + ($tindakan->bhp ?? 0);
        });
    }
}
