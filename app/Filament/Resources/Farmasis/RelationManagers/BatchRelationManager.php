<?php

namespace App\Filament\Resources\Farmasis\RelationManagers;

use App\Filament\Resources\Farmasis\FarmasiResource;
use Filament\Schemas\Schema;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BatchRelationManager extends RelationManager
{
    protected static string $relationship = 'batch';

    // protected static ?string $relatedResource = FarmasiResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_batch')
                    ->label('Nomor Batch')
                    ->required()
                    ->maxLength(100),

                DatePicker::make('expired_date')
                    ->label('Tanggal Kadaluarsa')
                    ->required(),

                TextInput::make('stok_tersedia')
                    ->label('Stock Batch')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('nomor_batch')
            ->columns([
                TextColumn::make(nomor_batch)
                    ->label('Nomor Batch')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('expired_date')
                    ->label('Kadaluarsa')
                    ->date('Y M d')
                    ->sortable(),

                TextColumn::make('stok_tersedia')
                    ->label('Sisa Stok')
                    ->numeric()
                    ->badge()
                    ->color('success')
                ->sortable(),
            ])

             ->headerActions([
                CreateAction::make()
                ->label('Tambah Batch'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
