<?php

namespace App\Filament\Resources\Farmasis\Pages;

use App\Filament\Resources\Farmasis\FarmasiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFarmasi extends CreateRecord
{
    protected static string $resource = FarmasiResource::class;

    // protected static ?string $title = 'Tambah Inventory';

    protected function afterCreate(): void
    {
        $rawData = $this->form -> getRawState();
        $stokAwal = (int) ($rawData['stok_tersedia'] ?? 0);

        if ($stokAwal > 0) {
            $this->record->batches()->create([
                'nomor_batch' => $rawData['nomor_batch'] ?? 'BATCH-AWAL',
                'expired_date' => $rawData['expired_date'] ?? now()->addYear(),
                'stok_awal' => $stokAwal,
                'stok_tersedia' => $stokAwal,
            ]);
        }
    }
}
