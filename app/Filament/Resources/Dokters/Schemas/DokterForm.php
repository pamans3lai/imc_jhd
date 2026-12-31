<?php

namespace App\Filament\Resources\Dokters\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section as FilamentSection;
use Filament\Schemas\Schema;

class DokterForm
{
    public static function configure(Schema $schema): Schema
{
        return $schema
        ->components([
            FilamentSection::make('Informasi Utama Dokter')
                ->columns(2)
                ->schema([
                    TextInput::make('kode_dokter')
                        ->label('Kode Dokter')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->placeholder('halodoc')
                        ->dehydrated()
                        ->disabled(),

                    TextInput::make('nama_dokter')
                        ->label('Nama Lengkap & Gelar')
                        ->required()
                        ->placeholder('Prof. DR. dr. KH. Jihadullah, Sd, Smp, Sma'),

                    Select::make('spesialisasi')
                        ->label('Spesialisasi / Poli')
                        ->options([
                            'Umum' => 'Dokter Umum',
                            'Gigi' => 'Dokter Gigi',
                            'Anak' => 'Spesialis Anak (Sp.A)',
                            'Penyakit Dalam' => 'Spesialis Penyakit Dalam (Sp.PD)',
                            'Kandungan' => 'Spesialis Kandungan (Sp.OG)',
                        ])
                        ->searchable()
                        ->required(),

                    Select::make('user_id')
                        ->label('Akun Pengguna (Login)')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    Toggle::make('status_aktif')
                        ->label('Status Aktif Praktik')
                        ->default(true),
                ]),

            Section::make('Legalitas & Kontak')
                ->columns(2)
                ->schema([
                    TextInput::make('no_str')
                        ->label('Nomor STR')
                        ->maxLength(50),

                    TextInput::make('no_sip')
                        ->label('Nomor SIP')
                        ->maxLength(50),

                    TextInput::make('no_telepon')
                        ->label('Nomor Telepon / WA')
                        ->tel(),

                    TextInput::make('email')
                        ->label('Email')
                        ->email(),

                    Textarea::make('alamat')
                        ->label('Alamat Praktik / Domisili')
                        ->columnSpanFull(),
                ]),
        ]);
}
}
