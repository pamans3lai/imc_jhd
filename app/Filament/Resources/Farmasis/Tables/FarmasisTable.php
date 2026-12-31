<?php

namespace App\Filament\Resources\Farmasis\Tables;

use App\Models\Farmasi;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

class FarmasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_obat')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),


                TextColumn::make('nama_obat')
                    ->label('Nama Obat')
                    ->description(fn(Farmasi $record): ?string => $record->generik)
                    ->searchable(['nama_obat', 'generik'])
                    ->sortable(),


                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('info')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('stok_tersedia')
                    ->label('Stok Tersedia')
                    ->sum('batches', 'stok_tersedia')
                    //->default(0)
                    ->badge()
                    ->numeric()
                    ->suffix(fn(Farmasi $record): string => ' ' . $record->satuan)
                    ->color(fn($state, Farmasi $record): string => ($state ?? 0) <= $record->stok_minimum ? 'danger' : 'success')
                    ->sortable(),

                TextColumn::make('stok_minimum')
                    ->label('Min Stok')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('harga_beli')
                    ->label('Harga Beli')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->sortable(),

                TextColumn::make('harga_jual')
                    ->label('Harga Jual')
                    ->money('IDR', locale: 'id', decimalPlaces: 0)
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('aktif')
                    ->boolean()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('Y M d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                //
            ])

            ->filters([
                SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'Analgesik' => 'Analgesik',
                        'Antibiotik' => 'Anti-Biotik',
                        'Antasida' => 'Antasida',
                        'Antihistamin' => 'Anti-Histamin',
                        'Antidiabetes' => 'Anti-Diabetes',
                        'Antihipertensi' => 'Anti-Hipertensi',
                        'Vitamin' => 'Vitamin & Suplemen',
                        'Alkes' => 'Alat Kesehatan',
                    ]),

                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->trueLabel('Hanya Aktif')
                    ->falseLabel('Nonaktif', ),
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                Action::make('exportSemua')
                ->label('Export Data')
                ->icon('heroicon-o-arrow-down-tray'),
                // ->action(fn () => ),

                BulkActionGroup::make([
                    DeleteBulkAction::make(),

                    BulkAction::make('noanaktifkan')
                    ->label('Nonaktifkan Terpilih')
                    ->icon('heroicon-o-x-circle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(fn (Collection $records) => $records->each->update(['is_active => false']))
                    ->deselectRecordsAfterCompletion(),
                ]),
            ])

            ->checkIfRecordIsSelectableUsing(
                fn (Model $record): bool => true
            )
            ->defaultSort('nama_obat', 'asc');
    }
}
