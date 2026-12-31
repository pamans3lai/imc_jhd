<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokter extends Model
{
    use HasFactory;

    protected $table = 'dokters';

    protected $fillable = [
        'user_id',
        'kode_dokter',
        'nama_dokter',
        'spesialisasi',
        'no_str',
        'no_sip',
        'no_telepon',
        'email',
        'alamat',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Dokter $dokter) {
            if (empty($dokter->kode_dokter)) {
                $dokter->kode_dokter = 'IMC-DOK' . now()->format('Ymd');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
