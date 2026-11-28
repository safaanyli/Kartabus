<?php

use App\Filament\Resources\Buses\Pages\ListBuses;
use App\Filament\Resources\BusSeats\Pages\ListBusSeats;
use App\Filament\Resources\Cities\Pages\ListCities;
use App\Filament\Resources\Routes\Pages\ListRoutes;
use App\Filament\Resources\Schedules\Pages\ListSchedules;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Route;
use App\Models\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function assertAdminTablePaginationThresholds(string $page, callable $createRecords, callable $deleteRecord): void
{
    $component = Livewire::test($page);

    expect($component->instance()->getTable()->isPaginated())->toBeFalse();
    $component->assertDontSee('fi-pagination');

    $createRecords(8);

    $component = Livewire::test($page);

    expect($component->instance()->getTable()->isPaginated())->toBeFalse();
    $component->assertDontSee('fi-pagination');

    $createRecords(1);

    $component = Livewire::test($page);
    $table = $component->instance()->getTable();

    expect($table->isPaginated())->toBeTrue()
        ->and($table->getDefaultPaginationPageOption())->toBe(8)
        ->and($table->getPaginationPageOptions())->toBe([8, 16, 25, 50])
        ->and($component->instance()->getTableRecordsPerPage())->toBe(8);

    $component
        ->assertSee('fi-pagination')
        ->assertSee('fi-pagination-records-per-page-select')
        ->assertSee('value="8"', false);

    $deleteRecord();

    $component = Livewire::test($page);

    expect($component->instance()->getTable()->isPaginated())->toBeFalse();
    $component->assertDontSee('fi-pagination');
}

function createPaginationTestBus(): Bus
{
    return Bus::query()->create([
        'nama_bus' => 'Pagination Test Bus',
        'nomor_polisi' => 'PAGINATION-TEST-BUS',
        'kelas_bus' => 'Ekonomi',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);
}

function createPaginationTestCity(string $name): City
{
    return City::query()->create([
        'nama_kota' => $name,
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);
}

test('buses show pagination only above eight records and adapt when records are removed', function () {
    $next = 1;
    $createRecords = function (int $count) use (&$next): void {
        for ($index = 0; $index < $count; $index++) {
            Bus::query()->create([
                'nama_bus' => "Pagination Bus {$next}",
                'nomor_polisi' => "PAGINATION-BUS-{$next}",
                'kelas_bus' => 'Ekonomi',
                'kapasitas' => 40,
                'status_bus' => 'aktif',
            ]);

            $next++;
        }
    };

    assertAdminTablePaginationThresholds(
        ListBuses::class,
        $createRecords,
        fn () => Bus::query()->firstOrFail()->delete(),
    );
});

test('seats show pagination only above eight records and adapt when records are removed', function () {
    $bus = createPaginationTestBus();
    $next = 1;
    $createRecords = function (int $count) use (&$next, $bus): void {
        for ($index = 0; $index < $count; $index++) {
            BusSeat::query()->create([
                'id_bus' => $bus->id_bus,
                'nomor_kursi' => (string) $next,
                'tipe_kursi' => 'Ekonomi',
                'status_aktif' => true,
            ]);

            $next++;
        }
    };

    assertAdminTablePaginationThresholds(
        ListBusSeats::class,
        $createRecords,
        fn () => BusSeat::query()->firstOrFail()->delete(),
    );
});

test('cities show pagination only above eight records and adapt when records are removed', function () {
    $next = 1;
    $createRecords = function (int $count) use (&$next): void {
        for ($index = 0; $index < $count; $index++) {
            createPaginationTestCity("Pagination City {$next}");
            $next++;
        }
    };

    assertAdminTablePaginationThresholds(
        ListCities::class,
        $createRecords,
        fn () => City::query()->firstOrFail()->delete(),
    );
});

test('routes show pagination only above eight records and adapt when records are removed', function () {
    $originCity = createPaginationTestCity('Pagination Origin');
    $destinationCity = createPaginationTestCity('Pagination Destination');
    $next = 1;
    $createRecords = function (int $count) use (&$next, $originCity, $destinationCity): void {
        for ($index = 0; $index < $count; $index++) {
            Route::query()->create([
                'id_kota_asal' => $originCity->id_city,
                'id_kota_tujuan' => $destinationCity->id_city,
                'nama_rute' => "Pagination Route {$next}",
                'status_rute' => 'aktif',
            ]);

            $next++;
        }
    };

    assertAdminTablePaginationThresholds(
        ListRoutes::class,
        $createRecords,
        fn () => Route::query()->firstOrFail()->delete(),
    );
});

test('schedules show pagination only above eight records and adapt when records are removed', function () {
    $bus = createPaginationTestBus();
    $originCity = createPaginationTestCity('Pagination Schedule Origin');
    $destinationCity = createPaginationTestCity('Pagination Schedule Destination');
    $route = Route::query()->create([
        'id_kota_asal' => $originCity->id_city,
        'id_kota_tujuan' => $destinationCity->id_city,
        'nama_rute' => 'Pagination Schedule Route',
        'status_rute' => 'aktif',
    ]);
    $next = 1;
    $createRecords = function (int $count) use (&$next, $bus, $route): void {
        for ($index = 0; $index < $count; $index++) {
            Schedule::query()->create([
                'id_bus' => $bus->id_bus,
                'id_route' => $route->id_route,
                'tanggal_berangkat' => '2026-12-01',
                'jam_berangkat' => '10:00:00',
                'estimasi_tiba' => '12:00:00',
                'harga' => '100000.00',
                'status_jadwal' => 'aktif',
            ]);
        }
    };

    assertAdminTablePaginationThresholds(
        ListSchedules::class,
        $createRecords,
        fn () => Schedule::query()->firstOrFail()->delete(),
    );
});
