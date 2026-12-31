<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Illuminate\Database\Eloquent\SoftDeletes;

class KunjunganTindakan extends Model
{
    // use SoftDeletes;

    protected $table = 'kunjungan_tindakan';

    protected $fillable = [
        'kunjungan_id'
        'tindakan_id',
        'qty',
        'jasa_dokter',
        'jasa_sarana',
        'bhp',
        'harga_satuan',
        'subtotal',
    ];

    protected function casts(): array

    {
        return [
            'jasa_dokter' => 'integer',
            'jasa_sarana' => 'integer',
            'bhp' => 'integer',
            'harga_satuan' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function tindakan(): BelongsTo
    {
        return $this->belongsTo(Tindakan::class);
    }
    //
}
