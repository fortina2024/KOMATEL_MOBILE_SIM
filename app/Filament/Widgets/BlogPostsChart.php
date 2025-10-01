<?php

namespace App\Filament\Widgets;

use App\Models\Service;
use App\Models\User;
use Filament\Forms\Components\Builder;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon;

class BlogPostsChart extends ChartWidget
{
    use InteractsWithPageFilters;
    
    protected static ?string $heading = 'Service';

    protected function getData(): array
    {
       $startDate=$this->filters['startDate'];
       
       $endDate=$this->filters['endDate'];
       
        $data = Trend::model(Service::class)
            ->between(
                start: $startDate ? Carbon::parse($startDate) : now()->startOfYear(),
                end: $endDate ? Carbon::parse($endDate) : now()->endOfYear(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Count',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }
    protected function getType(): string
    {
        return 'line';
    }

    public function getStats(): array
    {
        $startDate = $this->filters['startDat'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        return [
            Stat::make(
                label: 'Total posts',
                value: Service::query()
                    ->when($startDate, fn (Builder $query) => $query->whereDate('created_at', '>=', $startDate))
                    ->when($endDate, fn (Builder $query) => $query->whereDate('created_at', '<=', $endDate))
                    ->count(),
            ),
            // ...
        ];
    }
}
