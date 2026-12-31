<?php

namespace App\Filament\Resources\Dokters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DoktersTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('kode_dokter')
                ->label('Kode')
                ->searchable()
                ->sortable(),

            TextColumn::make('nama_dokter')
                ->label('Nama Dokter')
                ->searchable()
                ->sortable(),

            TextColumn::make('spesialisasi')
                ->label('Spesialisasi')
                ->badge()
                ->searchable(),

            TextColumn::make('no_sip')
                ->label('No. SIP')
                ->searchable()
                ->toggleable(),

            TextColumn::make('no_telepon')
                ->label('Telepon')
                ->searchable(),

            IconColumn::make('status_aktif')
                ->label('Aktif')
                ->boolean(),
        ])
        ->filters([
            SelectFilter::make('spesialisasi')
                ->options([
                    'Umum' => 'Dokter Umum',
                    'Gigi' => 'Dokter Gigi',
                    'Anak' => 'Spesialis Anak',
                    'Penyakit Dalam' => 'Spesialis Penyakit Dalam',
                    'Kandungan' => 'Spesialis Kandungan',
                ]),
            TernaryFilter::make('status_aktif')
                ->label('Status Praktik'),
        ])
        ->actions([
            ViewAction::make(),
            EditAction::make(),
        ])
        ->bulkActions([
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ]);
}
}
