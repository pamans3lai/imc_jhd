<?php

namespace App\Filament\Resources\Pasiens\Widgets;

use App\Models\Pasien;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PasienChart extends ChartWidget
{
    protected ?string $heading = 'Grafik Pendaftaran Pasien Harian';

    protected static ?int $sort = 3;

    // Default filter value ('7' or '30')
    public ?string $filter = '7';

    protected function getFilters(): ?array
    {
        return [
            '7' => '7 Hari Terakhir',
            '30' => '30 Hari Terakhir',
        ];
    }

    protected function getData(): array
    {
        $days = (int) ($this->filter ?? 7);
        $startDate = now()->subDays($days - 1)->startOfDay();
        $endDate = now()->endOfDay();

        // Single query grouped by date (PostgreSQL compatible)
        $countsByDate = Pasien::query()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->pluck('total', 'date');

        $labels = [];
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateKey = $date->toDateString(); // YYYY-MM-DD

            $labels[] = $date->translatedFormat('d M');
            $data[] = $countsByDate[$dateKey] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => "Pasien Baru ({$days} Hari Terakhir)",
                    'data' => $data,
                    'fill' => 'start',
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
