<?php

namespace App\Filament\Resources\Tindakans\Schemas;

use App\Models\Tindakan;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TindakanForm
{
    public static function configure(Schema $schema): Schema
    {
        $calculatedTotal = function (Get $get, Set $set): void {
            $dokter = (float) ($get('jasa_dokter') ?? 0);
            $sarana = (float) ($get('jasa_sarana') ?? 0);
            $bhp = (float) ($get('bhp') ?? 0);

            $set('total_tarif', $dokter + $sarana + $bhp);
        };

        return $schema
            ->components([
                Section::make('Detail Tindakan')
                    ->columns(2)
                    ->schema([
                TextInput::make('kode_tindakan')
                    ->label('Kode Tindakan')
                    ->default(fn () => 'IMC-TDK-' . str_pad((Tindakan::withTrashed()->max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(20),

                TextInput::make('nama_tindakan')
                  ->label('Nama Tindakan')
                  ->required()
                  ->maxLength(255),

                Select::make('kategori')
                    ->label('Kategori')
                    ->options([
                        'Umum' => 'Umum',
                        'Laboratorium' => 'Laboratorium',
                        'UGD' => 'UGD / Rawat Darurat',
                        'Administrasi' => 'Administrasi',
                    ])
                    ->searchable(),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true)
                    ->inline(false),

               // TextInput::make('tarif') ->required()
               //     ->numeric()
               //     ->default(0),
                Textarea::make('keterangan')
                    ->label('keterangan')
                    ->columnSpanFull(),
                    ]),

            Section::make('Rincian Tarif')
                ->columns(2)
                ->schema([
                    TextInput::make('jasa_dokter')
                        ->label('Jasa Dokter / Medis')
                        ->numeric()
                        ->default(0)
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated($calculatedTotal),

                    TextInput::make('jasa_sarana')
                        ->label('Jasa Sarana / Klinik')
                        ->numeric()
                        ->default(0)
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated($calculatedTotal),

                    TextInput::make('bhp')
                        ->label('Bahan Habis Pakai')
                        ->numeric()
                        ->default(0)
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated($calculatedTotal),

                    TextInput::make('total_tarif')
                        ->label('Total_Tarif')
                        ->numeric()
                        ->default(0)
                        ->readOnly()
                        ->dehydrated(),
                ]),
            ]);
    }
}
