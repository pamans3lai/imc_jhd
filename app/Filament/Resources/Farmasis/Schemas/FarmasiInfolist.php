<?php

namespace App\Filament\Resources\Farmasis\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FarmasiInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Obat & Alkes')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('kode_obat')
                            ->label('Kode Obat')
                            ->badge()
                            ->copyable(),

                        TextEntry::make('nama_obat')
                            ->label('Nama Obat')
                            ->weight('bold'),

                        TextEntry::make('generik')
                            ->label('Nama Generik')
                            ->placeholder('-'),

                        TextEntry::make('kategori')
                            ->label('Kategori')
                            ->badge()
                            ->color('info'),

                        TextEntry::make('satuan')
                            ->label('Satuan'),

                        IconEntry::make('is_active')
                            ->label('Status Aktif')
                            ->boolean(),
                    ]),

                Section::make('Stok & Harga')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('stok_tersedia')
                            ->label('Stok Tersedia')
                            //->state(fn ($record): int => (int) $record->batches()->sum('stok_tersedia'))
                            ->numeric()
                            ->badge()
                            ->suffix(fn ($record): string => ' ' . $record->satuan)
                            ->color(fn ($state, $record): string => $state <=$record->stok_minimum ? 'danger' : 'success'),

                        TextEntry::make('stok_minimum')
                            ->label('Stok Minimum')
                            ->numeric(),

                        TextEntry::make('harga_beli')
                            ->label('Harga Beli')
                            ->money('IDR'),

                        TextEntry::make('harga_jual')
                            ->label('Harga Jual')
                            ->money('IDR'),

                    ]),

                Section::make('Informasi Sistem')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Dibuat Pada')
                            ->dateTime('d M Y, H:i'),

                        TextEntry::make('updated_at')
                            ->label('Diperbarui Pada')
                            ->dateTime('d M Y, H:i'),
                    ]),
            ]);
    }
}
