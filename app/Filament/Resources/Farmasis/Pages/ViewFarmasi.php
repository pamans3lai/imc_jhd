<?php

namespace App\Filament\Resources\Farmasis\Pages;

use App\Filament\Resources\Farmasis\FarmasiResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFarmasi extends ViewRecord
{
    protected static string $resource = FarmasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
