<?php

namespace App\Filament\Resources\Tindakans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
// use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class TindakansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('kode_tindakan')
                    ->searchable(),
                TextColumn::make('nama_tindakan')
                    ->searchable(),
                TextColumn::make('kategori')
                    ->searchable(),
                TextColumn::make('tarif')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('jasa_dokter')
    ->label('Jasa Dokter')
    ->money('IDR', locale: 'id')
    ->sortable()
    ->toggleable(isToggledHiddenByDefault: true),

TextColumn::make('jasa_sarana')
    ->label('Jasa Sarana')
    ->money('IDR', locale: 'id')
    ->sortable()
    ->toggleable(isToggledHiddenByDefault: true),

TextColumn::make('bhp')
    ->label('BHP')
    ->money('IDR', locale: 'id')
    ->sortable()
    ->toggleable(isToggledHiddenByDefault: true),

TextColumn::make('total_tarif')
    ->label('Total Tarif')
    ->money('IDR', locale: 'id')
    ->weight('bold')
    ->sortable(),

            ])
            ->filters([
                // TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
