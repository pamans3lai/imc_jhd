<?php

namespace App\Filament\Resources\Pasiens\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Textarea;

class PasienForm
{
public static function configure(Schema $schema): Schema
{
    return $schema
        ->components([
            Tabs::make('RegistrasiPasien')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Identitas dan Kontak')->schema([
                        Grid::make(3)->schema([
                            TextInput::make('nrm')
                                ->label('Nomor Rekam Medis')
                                ->default(fn () => 'IMC-' . now()->format('Ymd') . '-' . random_int(1000, 9999))
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->maxLength(32),

                            TextInput::make('nik')
                                ->label('Nomor Induk Kependudukan / NIK')
                                ->unique(ignoreRecord: true)
                                ->maxLength(32),
                            Select::make('status')
                                ->options([
                                    'aktif' => 'aktif',
                                    'tidak_aktif' => 'tidak aktif',
                                    'meninggal_dunia' => 'meninggal dunia',
                                ])
                                ->default('aktif')
                                ->required(),
                        ]),

                        Grid::make(3)->schema([
                            TextInput::make('nama_depan')
                                ->required()
                                ->maxLength(80),
                            TextInput::make('nama_tengah')
                                ->maxLength(80),
                            TextInput::make('nama_belakang')
                                ->required()
                                ->maxLength(80),
                        ]),

                        Grid::make(4)->schema([
                            DatePicker::make('tgl_lahir')
                            // ->required()
                            ->live()
                            ->maxDate(now())
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    $set('umur', \Carbon\Carbon::parse($state)->age);
                                } else {
                                    $set('umur', null);
                                }
                            }),
                                //->maxDate(now()),

                            TextInput::make('umur')
                            ->numeric()
                            // ->readOnly()
                            ->dehydrated()
                            ->required(),

                            Select::make('jenis_kelamin')
                                ->options([
                                    'L' => 'Laki-laki',
                                    'P' => 'Perempuan',
                                  ])
                                ->required(),

                            Select::make('tipe_darah')
                                ->options([
                                    'A+' => 'A+', 'A-' => 'A-',
                                    'B+' => 'B+', 'B-' => 'B-',
                                    'AB+' => 'AB+', 'AB-' => 'AB-',
                                    'O+' => 'O+', 'O-' => 'O-',
                                ])
                                ->searchable()
                                ->placeholder('Pilih tipe darah'),

                            //Select::make('status_perkawinan')
                             //   ->options([
                             //       'lajang' => 'Lajang',
                             //       'menikah' => 'Menikah',
                             //       'bercerai' => 'Bercerai',
                             //   ]),
                        ]),

                        Grid::make(2)->schema([
                        TextInput::make('telp')
                        ->tel()
                        ->required()
                        ->maxLength(20),

                        TextInput::make('email')
                        ->email()
                        ->maxLength(150),

                        TextInput::make('kelurahan')
                        ->required()
                        ->maxLength(80),

                        TextInput::make('kecamatan')
                        ->required()
                        ->maxLength(80),
                            //TextInput::make('kota_kabupaten')->maxLength(80),
                        ]),

                        Textarea::make('alamat')
                        ->required()
                        ->rows(2)
                        ->columnSpanFull(),



               // TextInput::make('nama')->required(),
               // TextInput::make('telp')->required(),
               // TextInput::make('email')->required(),
               // TextInput::make('alamat')->required(),
               // TextInput::make('kelurahan')->required(),
               // TextInput::make('kecamatan')->required(),
               // TextInput::make('kota_kabupaten')->required(),
               // TextInput::make('provinsi')->required(),
                //
                    ]),
                ]),
        ],
);
}
}
