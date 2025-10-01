<?php

namespace App\Filament\Widgets;

use App\Models\Service;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon;

class LivesChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Interventions sur les assets';

    protected function getData(): array
    {
        $startDate = $this->filters['startDate'] ?? now()->subMonths(6);
        $endDate = $this->filters['endDate'] ?? now();

        // Format as Carbon instances
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        // Trend data
        $installed = Trend::model(Service::class)
            ->between($start, $end)
            ->perMonth()
            ->dateColumn('date_installation')
            ->count();

        $uninstalled = Trend::model(Service::class)
            ->between($start, $end)
            ->perMonth()
            ->dateColumn('date_desinstallation')
            ->count();

        $running = Trend::model(Service::class)
            ->between($start, $end)
            ->perMonth()
            ->dateColumn('date_mise_en_service')
            ->count();

        // Rassemble toutes les dates et les formate
        $labels = collect($installed)
            ->merge($uninstalled)
            ->merge($running)
            ->pluck('date')
            ->unique()
            ->sort()
            ->values()
            ->map(fn ($date) => Carbon::parse($date)->format('M Y'));

        // Fonction pour mapper les données aux bons labels
        $mapAggregate = function ($data, $labels) {
            return $labels->map(function ($label) use ($data) {
                $match = $data->first(fn ($d) => Carbon::parse($d->date)->format('M Y') === $label);
                return $match ? $match->aggregate : 0;
            });
        };

        return [
            'datasets' => [
                [
                    'label' => 'Installés',
                    'data' => $mapAggregate($installed, $labels),
                    'borderColor' => '#22c55e',
                    'backgroundColor' => '#22c55e',
                ],
                [
                    'label' => 'Désinstallés',
                    'data' => $mapAggregate($uninstalled, $labels),
                    'borderColor' => '#ef4444',
                    'backgroundColor' => '#ef4444',
                ],
                [
                    'label' => 'Mise en service',
                    'data' => $mapAggregate($running, $labels),
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => '#36A2EB',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // 'line' si tu veux une courbe
    }

    protected static ?int $sort = 1;
}
