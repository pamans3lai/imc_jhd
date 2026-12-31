<?php

namespace App\Filament\Resources\Dokters\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DokterInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('user.name')
                    ->label('User')
                    ->placeholder('-'),
                TextEntry::make('kode_dokter'),
                TextEntry::make('nama_dokter'),
                TextEntry::make('spesialisasi'),
                TextEntry::make('no_str')
                    ->placeholder('-'),
                TextEntry::make('no_sip')
                    ->placeholder('-'),
                TextEntry::make('no_telepon')
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('alamat')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('status_aktif')
                    ->boolean(),
            ]);
    }
}
