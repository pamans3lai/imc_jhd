<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
// use Illuminate\Database\Eloquent\SoftDeletes;

class Kunjungan extends Model
{
 //    use SoftDeletes;

    public function items(): HasMany
    {
        return $this->hasMany(KunjunganTindakan::class);
    }
    //
}
