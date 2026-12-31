<?php

namespace App\Filament\Resources\Pasiens\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PasienInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nrm'),
                TextEntry::make('nama_lengkap'),
                TextEntry::make('status'),
                TextEntry::make('jenis_kelamin'),
                TextEntry::make('umur'),
                TextEntry::make('telp'),
                // TextEntry::make('email'),
                // TextEntry::make('alamat'),
                TextEntry::make('kelurahan'),
                TextEntry::make('kecamatan'),
                TextEntry::make('kota_kabupaten'),
                // TextEntry::make('provinsi'),

                //
            ]);
    }
}
