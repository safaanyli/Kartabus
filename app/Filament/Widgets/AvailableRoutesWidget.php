<?php

namespace App\Filament\Widgets;

use App\Models\Route;
use Filament\Widgets\Widget;

class AvailableRoutesWidget extends Widget
{
    protected string $view = 'filament.widgets.available-routes';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $routes = Route::query()
            ->with([
                'originCity:id_city,nama_kota',
                'destinationCity:id_city,nama_kota',
                'schedules' => fn ($query) => $query
                    ->where('status_jadwal', 'aktif')
                    ->whereDate('tanggal_berangkat', '>=', now()->toDateString())
                    ->orderBy('tanggal_berangkat')
                    ->orderBy('jam_berangkat'),
            ])
            ->where('status_rute', 'aktif')
            ->whereHas('schedules', fn ($query) => $query
                ->where('status_jadwal', 'aktif')
                ->whereDate('tanggal_berangkat', '>=', now()->toDateString()))
            ->get()
            ->map(function (Route $route) {
                $schedule = $route->schedules
                    ->sortBy(fn ($item) => $item->tanggal_berangkat->format('Y-m-d').' '.$item->jam_berangkat)
                    ->first();

                return [
                    'origin' => $route->originCity?->nama_kota ?? '-',
                    'destination' => $route->destinationCity?->nama_kota ?? '-',
                    'fare' => $route->schedules->min('harga'),
                    'departureDate' => $schedule?->tanggal_berangkat,
                    'departureTime' => $schedule?->jam_berangkat,
                ];
            })
            ->values();

        return ['routes' => $routes];
    }
}
