<?php

namespace App\Models;


use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    use HasFactory;

    protected $table = 'pasien';

    protected $fillable = [
        'nrm',
        'nik',
        // 'nama_lengkap',
        'nama_depan',
        'nama_tengah',
        'nama_belakang',
        'tgl_lahir',
        'umur',
        'jenis_kelamin',
        'tipe_darah',
        'status_perkawinan',
        'telp',
        'email',
        'alamat',
        'kelurahan',
        'kecamatan',
        //'kota_kabupaten',
        'status',
        'merged_into_patient_id'
    ];

    protected static function booted(): void
    {
        static::saving(function (Pasien $pasien) {
            if ($pasien->tgl_lahir) {
                $pasien->umur = Carbon::parse($pasien->tgl_lahir)->age;
            }
        });
    }

    // protected function umur(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn () => $this->tgl_lahir?->age,
    //     );
    // }

    // protected function cast(): array
    // {
    //     return [
    //         'tgl_lahri' => 'date',
    //     ];
    // }

    // protected $casts = [
    //     'tgl_lahir' => 'date:Y-m-d',
    // ];

    public function emergencyContacts(): HasMany
    {
        return $this-> hasMany(PatientEmergencyContact::class);
    }

    // public function allergies(): HasMany
    // {
    //     return $this->hasMany(PatientAllergy::class);
    // }

    // public function activeAllergies(): HasMany
    // {
    //     return $this->allergies()->where('status', 'active');
    // }
    //
}
