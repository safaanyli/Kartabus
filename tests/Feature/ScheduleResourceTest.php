<?php

use App\Filament\Resources\Schedules\Pages\CreateSchedule;
use App\Filament\Resources\Schedules\Pages\EditSchedule;
use App\Filament\Resources\Schedules\Pages\ListSchedules;
use App\Filament\Resources\Schedules\Pages\ViewSchedule;
use App\Models\Bus;
use App\Models\City;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createScheduleTestFixtures(string $suffix = 'A'): array
{
    $bus = Bus::query()->create([
        'nama_bus' => "Test Bus {$suffix}",
        'nomor_polisi' => "TEST-{$suffix}",
        'kelas_bus' => 'Executive',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);

    $originCity = City::query()->create([
        'nama_kota' => "Origin {$suffix}",
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Central Java',
    ]);

    $destinationCity = City::query()->create([
        'nama_kota' => "Destination {$suffix}",
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Central Java',
    ]);

    $route = Route::query()->create([
        'id_kota_asal' => $originCity->id_city,
        'id_kota_tujuan' => $destinationCity->id_city,
        'nama_rute' => "Test Route {$suffix}",
        'status_rute' => 'aktif',
    ]);

    return compact('bus', 'route');
}

test('schedule form saves its bus and route relationships and keeps enum values', function () {
    ['bus' => $bus, 'route' => $route] = createScheduleTestFixtures();

    Livewire::test(CreateSchedule::class)
        ->fillForm([
            'id_bus' => $bus->id_bus,
            'id_route' => $route->id_route,
            'tanggal_berangkat' => '2026-12-01',
            'jam_berangkat' => '10:00:00',
            'estimasi_tiba' => '09:00:00',
            'harga' => '125000.75',
            'status_jadwal' => 'dibatalkan',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $schedule = Schedule::query()->firstOrFail();

    expect($schedule->bus->nama_bus)->toBe($bus->nama_bus)
        ->and($schedule->route->nama_rute)->toBe($route->nama_rute)
        ->and($schedule->status_jadwal)->toBe('dibatalkan')
        ->and($schedule->harga)->toBe('125000.75');

    Livewire::test(ListSchedules::class)
        ->assertSee($bus->nama_bus)
        ->assertSee($route->nama_rute)
        ->assertSee('Rp')
        ->assertSee('Dibatalkan');

    Livewire::test(ViewSchedule::class, ['record' => $schedule->getRouteKey()])
        ->assertSee($bus->nama_bus)
        ->assertSee($route->nama_rute)
        ->assertSee('Harga Tiket')
        ->assertSee('Rp');
});

test('schedule form rejects a negative ticket price', function () {
    ['bus' => $bus, 'route' => $route] = createScheduleTestFixtures();

    Livewire::test(CreateSchedule::class)
        ->fillForm([
            'id_bus' => $bus->id_bus,
            'id_route' => $route->id_route,
            'tanggal_berangkat' => '2026-12-01',
            'jam_berangkat' => '10:00:00',
            'estimasi_tiba' => '09:00:00',
            'harga' => '-1',
            'status_jadwal' => 'aktif',
        ])
        ->call('create')
        ->assertHasFormErrors(['harga' => 'min']);
});

test('editing a schedule preserves and updates relationship selections', function () {
    ['bus' => $originalBus, 'route' => $originalRoute] = createScheduleTestFixtures('A');
    ['bus' => $newBus, 'route' => $newRoute] = createScheduleTestFixtures('B');

    $schedule = Schedule::query()->create([
        'id_bus' => $originalBus->id_bus,
        'id_route' => $originalRoute->id_route,
        'tanggal_berangkat' => '2026-12-01',
        'jam_berangkat' => '10:00:00',
        'estimasi_tiba' => '09:00:00',
        'harga' => '125000.00',
        'status_jadwal' => 'aktif',
    ]);

    Livewire::test(EditSchedule::class, ['record' => $schedule->getRouteKey()])
        ->fillForm([
            'id_bus' => $newBus->id_bus,
            'id_route' => $newRoute->id_route,
            'tanggal_berangkat' => '2026-12-02',
            'jam_berangkat' => '11:00:00',
            'estimasi_tiba' => '10:00:00',
            'harga' => '135000.50',
            'status_jadwal' => 'berangkat',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $schedule->refresh();

    expect($schedule->id_bus)->toBe($newBus->id_bus)
        ->and($schedule->id_route)->toBe($newRoute->id_route)
        ->and($schedule->status_jadwal)->toBe('berangkat');
});
