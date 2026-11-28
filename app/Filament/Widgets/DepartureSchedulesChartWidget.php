<?php

namespace App\Filament\Widgets;

use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Filament\Widgets\LineChartWidget;

class DepartureSchedulesChartWidget extends LineChartWidget
{
    protected ?string $heading = 'Jadwal Keberangkatan';

    protected ?string $description = 'Jumlah keberangkatan per hari';

    protected ?string $emptyStateHeading = 'Belum ada data jadwal';

    protected ?string $emptyStateDescription = 'Jadwal aktif akan ditampilkan di sini.';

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
        $today = CarbonImmutable::today();
        $dates = collect(range(0, 6))->map(fn (int $offset) => $today->addDays($offset));

        $counts = Schedule::query()
            ->where('status_jadwal', 'aktif')
            ->whereHas('route', fn ($query) => $query
                ->whereHas('originCity', fn ($cityQuery) => $cityQuery->where('nama_kota', 'Purwokerto'))
                ->whereHas('destinationCity', fn ($cityQuery) => $cityQuery->whereIn('provinsi', ['Central Java', 'Jawa Tengah'])))
            ->whereBetween('tanggal_berangkat', [
                $today->toDateString(),
                $today->addDays(6)->toDateString(),
            ])
            ->get(['tanggal_berangkat'])
            ->countBy(fn (Schedule $schedule) => $schedule->tanggal_berangkat->toDateString());

        return [
            'datasets' => [
                [
                    'label' => 'Keberangkatan',
                    'data' => $dates->map(fn (CarbonImmutable $date) => (int) ($counts[$date->toDateString()] ?? 0))->values()->all(),
                    'borderColor' => '#3474D5',
                    'backgroundColor' => 'rgba(52, 116, 213, 0.12)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $dates->map(fn (CarbonImmutable $date) => $date->format('D, d M'))->values()->all(),
        ];
    }
}
