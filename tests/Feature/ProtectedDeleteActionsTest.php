<?php

use App\Filament\Resources\Buses\Pages\ListBuses;
use App\Filament\Resources\BusSeats\Pages\ListBusSeats;
use App\Filament\Resources\Cities\Pages\ListCities;
use App\Filament\Resources\Routes\Pages\ListRoutes;
use App\Filament\Resources\Schedules\Pages\ListSchedules;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Role;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createProtectedDeleteTestBus(string $suffix = 'A'): Bus
{
    return Bus::query()->create([
        'nama_bus' => "Delete Test Bus {$suffix}",
        'nomor_polisi' => "DELETE-{$suffix}",
        'kelas_bus' => 'Executive',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);
}

function createProtectedDeleteTestGraph(): array
{
    $bus = createProtectedDeleteTestBus();

    $seat = BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Regular',
        'status_aktif' => true,
    ]);

    $originCity = City::query()->create([
        'nama_kota' => 'Delete Test Origin',
        'jenis_wilayah' => 'City',
        'provinsi' => 'Central Java',
    ]);

    $destinationCity = City::query()->create([
        'nama_kota' => 'Delete Test Destination',
        'jenis_wilayah' => 'City',
        'provinsi' => 'Central Java',
    ]);

    $route = Route::query()->create([
        'id_kota_asal' => $originCity->id_city,
        'id_kota_tujuan' => $destinationCity->id_city,
        'nama_rute' => 'Delete Test Route',
        'status_rute' => 'aktif',
    ]);

    $schedule = Schedule::query()->create([
        'id_bus' => $bus->id_bus,
        'id_route' => $route->id_route,
        'tanggal_berangkat' => '2026-12-01',
        'jam_berangkat' => '10:00:00',
        'estimasi_tiba' => '12:00:00',
        'harga' => '100000.00',
        'status_jadwal' => 'aktif',
    ]);

    $role = Role::query()->create(['nama_role' => 'Delete Test Passenger']);

    $user = User::query()->create([
        'nama' => 'Delete Test Passenger',
        'email' => 'delete-test-passenger@example.test',
        'password_hash' => 'password',
        'id_role' => $role->id_role,
    ]);

    $booking = Booking::query()->create([
        'id_user' => $user->getKey(),
        'id_schedule' => $schedule->id_schedule,
        'kode_booking' => 'DELETE-TEST-BOOKING',
        'tanggal_pemesanan' => '2026-11-25 10:00:00',
        'total_harga' => '100000.00',
        'status_booking' => 'menunggu',
    ]);

    $bookingDetail = BookingDetail::query()->create([
        'id_booking' => $booking->id_booking,
        'id_seat' => $seat->id_seat,
        'harga_satuan' => '100000.00',
    ]);

    return compact('bus', 'seat', 'originCity', 'route', 'schedule', 'booking', 'bookingDetail');
}

test('resource tables preserve their configured row action order and bus delete confirmation is localized', function () {
    Livewire::test(ListBuses::class)
        ->assertTableRecordActionsExistInOrder(['view', 'edit', 'delete']);

    foreach ([ListBusSeats::class, ListCities::class, ListRoutes::class, ListSchedules::class] as $page) {
        Livewire::test($page)
            ->assertTableRecordActionsExistInOrder(['view', 'edit', 'delete']);
    }

    Livewire::test(ListBuses::class)
        ->assertTableActionExists('delete', fn (DeleteAction $action): bool => $action->isConfirmationRequired()
            && $action->getModalHeading() === 'Hapus Bus'
            && $action->getModalDescription() === 'Apakah Anda yakin ingin menghapus bus ini? Tindakan ini tidak dapat dibatalkan.'
            && $action->getModalSubmitActionLabel() === 'Hapus Bus'
            && $action->getModalCancelActionLabel() === 'Batal');
});

test('a safe bus remains after cancelling and is deleted when the confirmation action is submitted', function () {
    $bus = createProtectedDeleteTestBus();

    Livewire::test(ListBuses::class)
        ->mountTableAction('delete', $bus)
        ->unmountTableAction();

    expect(Bus::query()->whereKey($bus->id_bus)->exists())->toBeTrue();

    Livewire::test(ListBuses::class)
        ->callTableAction('delete', $bus);

    expect(Bus::query()->whereKey($bus->id_bus)->exists())->toBeFalse();
});

test('records with dependent history have disabled Delete actions', function () {
    ['bus' => $bus, 'seat' => $seat, 'originCity' => $city, 'route' => $route, 'schedule' => $schedule] = createProtectedDeleteTestGraph();

    Livewire::test(ListBuses::class)
        ->assertTableActionDisabled('delete', $bus);

    Livewire::test(ListBusSeats::class)
        ->assertTableActionDisabled('delete', $seat);

    Livewire::test(ListCities::class)
        ->assertTableActionDisabled('delete', $city);

    Livewire::test(ListRoutes::class)
        ->assertTableActionDisabled('delete', $route);

    Livewire::test(ListSchedules::class)
        ->assertTableActionDisabled('delete', $schedule);

    expect(Bus::query()->whereKey($bus->id_bus)->exists())->toBeTrue()
        ->and(BusSeat::query()->whereKey($seat->id_seat)->exists())->toBeTrue()
        ->and(City::query()->whereKey($city->id_city)->exists())->toBeTrue()
        ->and(Route::query()->whereKey($route->id_route)->exists())->toBeTrue()
        ->and(Schedule::query()->whereKey($schedule->id_schedule)->exists())->toBeTrue();
});

test('the delete action rechecks references before deleting a record', function () {
    $bus = createProtectedDeleteTestBus();

    $action = Livewire::test(ListBuses::class)
        ->mountTableAction('delete', $bus);

    BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Regular',
        'status_aktif' => true,
    ]);

    $action->callMountedTableAction();

    expect(Bus::query()->whereKey($bus->id_bus)->exists())->toBeTrue();
});
