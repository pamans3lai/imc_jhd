<?php

namespace App\Filament\Resources\Farmasis\Widgets; // Ubah menjadi App\Filament\Resources\Farmasis\Widgets jika di dalam Resource

use App\Models\Farmasi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FarmasiOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Item Obat', Farmasi::count())
                ->description('Semua jenis obat terdaftar')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('success'),

            Stat::make('Obat Ditambahkan Hari Ini', Farmasi::whereDate('created_at', today())->count())
                ->description('Input data baru hari ini')
                ->descriptionIcon('heroicon-m-plus-circle')
                ->color('info'),
        ];
    }
}
