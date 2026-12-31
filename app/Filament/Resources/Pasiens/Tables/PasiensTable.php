<?php

namespace App\Filament\Resources\Pasiens\Tables;

use App\Models\Pasien;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextInputColumn;

class PasiensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nrm')
                    ->label('NRM')
                    ->searchable()
                    ->copyable()
                    ->sortable(),

                TextColumn::make('nama_lengkap')
                    ->label('Nama Pasien')
                    ->searchable()
                    ->sortable(),


                TextColumn::make('nama_depan')
                ->searchable()
                ->hidden(),

                TextColumn::make('nama_belakang')
                ->searchable()
                ->hidden(),

                TextColumn::make('tgl_lahir')
                    ->date('Y M d'),
                   // ->description(fn (Pasien $record): string => $record->tgl_lahir->umur . ' tahun '),
                TextInputColumn::make('umur')//->suffix(' tahun')
                    ->label('Umur')
                    ->sortable(),
                TextColumn::make('jenis_kelamin')
                    ->label('L/P')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('telp')
                    ->searchable(),
                // TextColumn::make('email'),
                // TextColumn::make('alamat'),
                TextColumn::make('kelurahan')
                ->searchable(),

                TextColumn::make('kecamatan')
                ->searchable(),
                // TextColumn::make('kota_kabupaten'),
                // TextColumn::make('provinsi'),
                //
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'aktif' => 'Aktif',
                        'tidak_aktif' => 'Tidak Aktif',
                        'meningga_dunia' => 'Meninggal Dunia'

                    ])
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
