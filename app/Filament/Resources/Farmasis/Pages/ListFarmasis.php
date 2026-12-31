<?php

namespace App\Filament\Resources\Farmasis\Pages;

use App\Filament\Resources\Farmasis\FarmasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFarmasis extends ListRecords
{
    protected static string $resource = FarmasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Inventory')
                ->icon('heroicon-o-plus'),
        ];
    }
}
