<?php

namespace App\Filament\Widgets;

use App\Models\Schedule;
use Filament\Widgets\BarChartWidget;

class SchedulesByRouteChartWidget extends BarChartWidget
{
    protected ?string $heading = 'Jadwal per Rute';

    protected ?string $description = 'Distribusi jadwal mendatang pada setiap rute aktif';

    protected ?string $emptyStateHeading = 'Belum ada data rute';

    protected ?string $emptyStateDescription = 'Jadwal pada rute aktif akan ditampilkan di sini.';

    protected ?string $maxHeight = '300px';

    protected ?array $options = [
        'animation' => [
            'duration' => 750,
            'easing' => 'easeOutQuart',
        ],
        'transitions' => [
            'resize' => [
                'animation' => [
                    'duration' => 0,
                ],
            ],
        ],
    ];

    protected function getData(): array
    {
        $routes = Schedule::query()
            ->select('id_route')
            ->selectRaw('COUNT(*) as schedule_count')
            ->with('route:id_route,nama_rute,status_rute')
            ->where('status_jadwal', 'aktif')
            ->whereDate('tanggal_berangkat', '>=', now()->toDateString())
            ->whereHas('route', fn ($query) => $query
                ->where('status_rute', 'aktif')
                ->whereHas('originCity', fn ($cityQuery) => $cityQuery->where('nama_kota', 'Purwokerto'))
                ->whereHas('destinationCity', fn ($cityQuery) => $cityQuery->whereIn('provinsi', ['Central Java', 'Jawa Tengah'])))
            ->groupBy('id_route')
            ->orderByDesc('schedule_count')
            ->get()
            ->filter(fn (Schedule $schedule) => $schedule->route !== null);

        return [
            'datasets' => [
                [
                    'label' => 'Jadwal',
                    'data' => $routes->map(fn (Schedule $schedule) => (int) $schedule->schedule_count)->values()->all(),
                    'backgroundColor' => '#3474D5',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $routes->map(fn (Schedule $schedule) => $schedule->route->nama_rute)->values()->all(),
        ];
    }
}
