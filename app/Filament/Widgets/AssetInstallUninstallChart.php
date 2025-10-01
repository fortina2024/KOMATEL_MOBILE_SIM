<?php

namespace App\Filament\Widgets;

use App\Models\Asset;
use App\Models\Service;
use Illuminate\Support\Carbon;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class AssetInstallUninstallChart extends ChartWidget
{
    protected static ?string $heading = 'Installations/Désinstallations des Assets';

    protected function getData(): array
    {
        $installed = Trend::model(Service::class)
            ->between(now()->subMonths(6), now())
            ->perMonth()
            ->dateColumn('date_installation')
            ->count();

        $uninstalled = Trend::model(Service::class)
            ->between(now()->subMonths(6), now())
            ->perMonth()
            ->dateColumn('date_desinstallation')
            ->count();

        $running = Trend::model(Service::class)
            ->between(now()->subMonths(6), now())
            ->perMonth()
            ->dateColumn('date_mise_en_service')
            ->count();

        $labels = collect($installed)
            ->merge($uninstalled)
            ->merge($running)
            ->pluck('date')
            ->unique()
            ->sort()
            ->values()
            ->map(fn ($date) => Carbon::parse($date)->format('M Y'));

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
        return 'bar'; // ou 'bar' si tu veux des barres
    }

    protected static ?int $sort = 2; // position dans le dashboard
}

