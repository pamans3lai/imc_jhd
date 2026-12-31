<?php

namespace App\Filament\Resources\Tindakans\Schemas;

use App\Models\Tindakan;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TindakanInfolist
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
                TextEntry::make('kode_tindakan'),
                TextEntry::make('nama_tindakan'),
                TextEntry::make('kategori')
                    ->placeholder('-'),
                TextEntry::make('tarif')
                    ->numeric(),
                TextEntry::make('keterangan')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Tindakan $record): bool => $record->trashed()),

                     Section::make('Detail Tindakan')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('kode_tindakan')->label('Kode Tindakan'),
                        TextEntry::make('nama_tindakan')->label('Nama Tindakan'),
                        TextEntry::make('kategori')->label('Kategori')->badge(),
                        IconEntry::make('is_active')->label('Status Aktif')->boolean(),
                        TextEntry::make('keterangan')->label('Keterangan')->columnSpanFull(),
                    ]),

                Section::make('Rincian Tarif')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('jasa_dokter')->label('Jasa Dokter')->money('IDR', locale: 'id'),
                        TextEntry::make('jasa_sarana')->label('Jasa Sarana')->money('IDR', locale: 'id'),
                        TextEntry::make('bhp')->label('BHP')->money('IDR', locale: 'id'),
                        TextEntry::make('total_tarif')->label('Total Tarif')->money('IDR', locale: 'id')->weight('bold'),
                    ]),
            ]);
    }
}
