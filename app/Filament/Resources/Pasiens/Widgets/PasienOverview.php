<?php

namespace App\Filament\Resources\Pasiens\Widgets; // Update namespace if placed inside a Resource

use App\Models\Pasien;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PasienOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Pasien', Pasien::count())
                ->description('Semua pasien teregister')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Pasien Hari Ini', Pasien::whereDate('created_at', today())->count())
                ->description('Registrasi hari ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
        ];
    }
}
