<?php

namespace App\Filament\Resources\Farmasis\Schemas;

use App\Models\Farmasi;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FarmasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Obat')
                    ->columns(2)
                    ->schema([
                        TextInput::make('kode_obat')
                        ->label('Kode Obat')
                        ->placeholder('OBT-00001')
                        ->default(fn() => 'OBT-' . str_pad((Farmasi::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT))
                        ->required()
                        ->maxLength(50)
                        ->unique(ignoreRecord: true),

                        TextInput::make('nama_obat')
                        ->label('Nama Obat / Merk')
                        ->placeholder('Contoh: Paracetamol 500 mg')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                        TextInput::make('generik')
                        ->label('Nama Generik')
                        ->placeholder('Contoh: Paracetamol')
                        ->maxLength(255),

                        Select::make('kategori')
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
                        ])
                        ->searchable()
                        ->required(),

                        Select::make('satuan')
                        ->label('Satuan Terkecil')
                        ->options([
                            'Tablet' => 'Tablet',
                            'Kapsul' => 'Kapsul',
                            'Strip' => 'Strip',
                            'Box' => 'Box',
                            'Botol' => 'Botol',
                            'Ampul' => 'Ampul',
                            'Vial' => 'Vial',
                            'Tube' => 'Tube',
                            'Pcs' => 'Pcs',
                        ])
                        ->searchable()
                        ->required(),

                        Toggle::make('is_active')
                        ->label('Status Aktif')
                        ->helperText('Nonaktifkan jika obat sudah tidak digunakan')
                        ->default(true)
                        ->inline(false),
                    ]),

                Section::make('Pengaturan Stok & Harga')
                ->columns(2)
                ->schema([
//                     Select::make('farmasi_id')
//                     ->relationship('farmasi, 'nama_obat')
//                     ->required()
//                     ->live(),
//
//                     Select::make('batch_farmasi_id')
//                     ->relationship('batch', 'nomor_obat'),
//
//                     Select::make('jenis_mutasi')
//                     ->options([
//                     'masuk' => 'Masuk',
//                     'keluar' => 'Keluar'
//                     'penyesuaian' => 'Penyesuaian'
//                     ])
//                     ->required(),
//
//                     TextInput::make('jumlah')
//                     ->numeric()
//                     ->required()
//                     ->minValue(1),
//
                    TextInput::make('stok_minimum')
                    ->label('Batas Stok Minimum')
                    ->helperText('Peringatan muncul jika total stok di bawah angka ini.')
                    ->numeric()
                    ->minValue(0)
                    ->default(10)
                    ->required(),

                    TextInput::make('stok_tersedia')
                    ->label(fn (string $operation): string => $operation === 'create' ? 'Stok Awal' : 'Stok Tersedia')
                    ->helperText('Otomatis membuat batch pertama saat obat disimpan')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                    //->visibleOn('create')
                    //->disabled()
                    //->dehydrated(false),

                    TextInput::make('nomor_batch')
                            ->label('Nomor Batch Awal')
                            ->placeholder('BATCH-001')
                            ->default('BATCH-AWAL')
                            ->visibleOn('create')
                            ->dehydrated(false),

                    DatePicker::make('expired_date')
                        ->label('Tanggal Kadaluarsa')
                        ->default(now()->addYear())
                        ->visibleOn('create')
                        ->dehydrated(false),

                    TextInput::make('harga_jual')
                    ->label('Harga Jual (Satuan)')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                    TextInput::make('harga_beli')
                    ->label('Harga Beli (Satuan)')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                ]),
                //
            ]);
    }
}
