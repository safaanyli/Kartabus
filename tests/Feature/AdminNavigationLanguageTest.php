<?php

use App\Filament\Pages\Dashboard as KartabusDashboard;
use App\Filament\Resources\Buses\BusResource;
use App\Filament\Resources\Buses\Pages\CreateBus;
use App\Filament\Resources\Buses\Pages\EditBus;
use App\Filament\Resources\Buses\Pages\ListBuses;
use App\Filament\Resources\Buses\Pages\ViewBus;
use App\Filament\Resources\BusSeats\BusSeatResource;
use App\Filament\Resources\BusSeats\Pages\CreateBusSeat;
use App\Filament\Resources\BusSeats\Pages\EditBusSeat;
use App\Filament\Resources\BusSeats\Pages\ListBusSeats;
use App\Filament\Resources\BusSeats\Pages\ViewBusSeat;
use App\Filament\Resources\Cities\CityResource;
use App\Filament\Resources\Cities\Pages\CreateCity;
use App\Filament\Resources\Cities\Pages\EditCity;
use App\Filament\Resources\Cities\Pages\ListCities;
use App\Filament\Resources\Cities\Pages\ViewCity;
use App\Filament\Resources\Routes\Pages\CreateRoute;
use App\Filament\Resources\Routes\Pages\EditRoute;
use App\Filament\Resources\Routes\Pages\ListRoutes;
use App\Filament\Resources\Routes\Pages\ViewRoute;
use App\Filament\Resources\Routes\RouteResource;
use App\Filament\Resources\Schedules\Pages\CreateSchedule;
use App\Filament\Resources\Schedules\Pages\EditSchedule;
use App\Filament\Resources\Schedules\Pages\ListSchedules;
use App\Filament\Resources\Schedules\Pages\ViewSchedule;
use App\Filament\Resources\Schedules\ScheduleResource;
use BladeUI\Icons\Factory;

test('admin sidebar uses the required Indonesian labels and order', function () {
    $resources = [
        BusResource::class,
        BusSeatResource::class,
        CityResource::class,
        RouteResource::class,
        ScheduleResource::class,
    ];

    expect(array_map(
        static fn (string $resource): string => (string) $resource::getNavigationLabel(),
        $resources,
    ))->toBe([
        'Data Bus',
        'Data Kursi',
        'Data Kota',
        'Data Rute',
        'Data Jadwal',
    ]);

    expect(array_map(
        static fn (string $resource): ?int => $resource::getNavigationSort(),
        $resources,
    ))->toBe([1, 2, 3, 4, 5]);

    expect((string) KartabusDashboard::getNavigationLabel())->toBe('Dashboard')
        ->and(KartabusDashboard::getNavigationSort())->toBe(-2);
});

test('all resource pages use Indonesian titles and breadcrumbs', function () {
    $pages = [
        ListBuses::class => ['Data Bus', 'Data Bus'],
        CreateBus::class => ['Tambah Bus', 'Tambah Bus'],
        EditBus::class => ['Edit Bus', 'Edit Bus'],
        ViewBus::class => ['Detail Bus', 'Detail Bus'],
        ListBusSeats::class => ['Data Kursi', 'Data Kursi'],
        CreateBusSeat::class => ['Tambah Kursi', 'Tambah Kursi'],
        EditBusSeat::class => ['Edit Kursi', 'Edit Kursi'],
        ViewBusSeat::class => ['Detail Kursi', 'Detail Kursi'],
        ListCities::class => ['Data Kota', 'Data Kota'],
        CreateCity::class => ['Tambah Kota', 'Tambah Kota'],
        EditCity::class => ['Edit Kota', 'Edit Kota'],
        ViewCity::class => ['Detail Kota', 'Detail Kota'],
        ListRoutes::class => ['Data Rute', 'Data Rute'],
        CreateRoute::class => ['Tambah Rute', 'Tambah Rute'],
        EditRoute::class => ['Edit Rute', 'Edit Rute'],
        ViewRoute::class => ['Detail Rute', 'Detail Rute'],
        ListSchedules::class => ['Data Jadwal', 'Data Jadwal'],
        CreateSchedule::class => ['Tambah Jadwal', 'Tambah Jadwal'],
        EditSchedule::class => ['Edit Jadwal', 'Edit Jadwal'],
        ViewSchedule::class => ['Detail Jadwal', 'Detail Jadwal'],
    ];

    foreach ($pages as $page => [$title, $breadcrumb]) {
        $defaults = (new ReflectionClass($page))->getDefaultProperties();

        expect($defaults['title'])->toBe($title)
            ->and($defaults['breadcrumb'])->toBe($breadcrumb);
    }
});

test('all custom admin navigation icons can be rendered', function () {
    foreach (['icon-bus', 'icon-seat', 'icon-map-pin', 'icon-route'] as $icon) {
        expect(app(Factory::class)->svg($icon)->toHtml())->toContain('<svg');
    }
});
