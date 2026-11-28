<?php

namespace App\Filament\Widgets;

use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Route;
use App\Models\Schedule;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KartabusStatsWidget extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function getColumns(): int|array|null
    {
        return [
            'default' => 1,
            'sm' => 2,
            'lg' => 5,
        ];
    }

    protected function getStats(): array
    {
        $upcomingScheduleCount = Schedule::query()
            ->where('status_jadwal', 'aktif')
            ->whereDate('tanggal_berangkat', '>=', now()->toDateString())
            ->count();

        return [
            Stat::make('Total Bus', Bus::query()->count())
                ->description(Bus::query()->where('status_bus', 'aktif')->count().' bus aktif')
                ->descriptionIcon(Heroicon::OutlinedTruck)
                ->color('primary'),
            Stat::make('Total Kursi', BusSeat::query()->count())
                ->description(BusSeat::query()->where('status_aktif', true)->count().' kursi aktif')
                ->descriptionIcon(Heroicon::OutlinedSquares2x2)
                ->color('info'),
            Stat::make('Total Kota', City::query()->count())
                ->description('Wilayah layanan Jawa Tengah')
                ->descriptionIcon(Heroicon::OutlinedMapPin)
                ->color('warning'),
            Stat::make('Total Rute', Route::query()->count())
                ->description(Route::query()->where('status_rute', 'aktif')->count().' rute aktif')
                ->descriptionIcon(Heroicon::OutlinedMap)
                ->color('success'),
            Stat::make('Total Jadwal', Schedule::query()->count())
                ->description($upcomingScheduleCount.' jadwal mendatang')
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->color('danger'),
        ];
    }
}
