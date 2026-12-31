<?php

namespace App\Filament\Resources\Farmasis\Pages;

use App\Filament\Resources\Farmasis\FarmasiResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFarmasi extends EditRecord
{
    protected static string $resource = FarmasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
