<?php

use App\Filament\Resources\BusSeats\Pages\CreateBusSeat;
use App\Filament\Resources\BusSeats\Pages\EditBusSeat;
use App\Filament\Resources\BusSeats\Pages\ListBusSeats;
use App\Filament\Services\BookingStatusService;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Role;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createBusForSeatTest(string $name): Bus
{
    return Bus::query()->create([
        'nama_bus' => $name,
        'nomor_polisi' => strtoupper(str_replace(' ', '-', $name)).'-TEST',
        'kelas_bus' => 'Ekonomi',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);
}

function createScheduleForSeatPlanTest(Bus $bus, string $routeName, string $departureTime): Schedule
{
    $origin = City::query()->create([
        'nama_kota' => $routeName.' Asal',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Barat',
    ]);
    $destination = City::query()->create([
        'nama_kota' => $routeName.' Tujuan',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Barat',
    ]);
    $route = Route::query()->create([
        'id_kota_asal' => $origin->id_city,
        'id_kota_tujuan' => $destination->id_city,
        'nama_rute' => $routeName,
        'status_rute' => 'aktif',
    ]);

    return Schedule::query()->create([
        'id_bus' => $bus->id_bus,
        'id_route' => $route->id_route,
        'tanggal_berangkat' => now()->addDay()->toDateString(),
        'jam_berangkat' => $departureTime,
        'estimasi_tiba' => '12:00:00',
        'harga' => '100000.00',
        'status_jadwal' => 'aktif',
    ]);
}

function createSeatPlanBookingForTest(Schedule $schedule, BusSeat $seat, string $status, string $code): Booking
{
    $booking = Booking::query()->create([
        'id_user' => User::factory()->create()->getKey(),
        'id_schedule' => $schedule->id_schedule,
        'kode_booking' => $code,
        'tanggal_pemesanan' => now(),
        'total_harga' => '100000.00',
        'status_booking' => $status,
    ]);

    BookingDetail::query()->create([
        'id_booking' => $booking->id_booking,
        'id_seat' => $seat->id_seat,
        'harga_satuan' => '100000.00',
    ]);

    return $booking;
}

test('denah kursi reflects the selected schedule and excludes cancelled bookings', function () {
    $bus = createBusForSeatTest('Bus Denah');
    $firstSchedule = createScheduleForSeatPlanTest($bus, 'Rute Pertama', '08:00:00');
    $secondSchedule = createScheduleForSeatPlanTest($bus, 'Rute Kedua', '09:00:00');
    $bookedSeat = BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);
    $otherScheduleSeat = BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1B',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);
    $inactiveSeat = BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1C',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => false,
    ]);
    $cancelledSeat = BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1D',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);
    createSeatPlanBookingForTest($firstSchedule, $bookedSeat, 'menunggu', 'SEAT-PLAN-BOOKING-1');
    createSeatPlanBookingForTest($secondSchedule, $otherScheduleSeat, 'dikonfirmasi', 'SEAT-PLAN-BOOKING-2');
    createSeatPlanBookingForTest($firstSchedule, $cancelledSeat, 'dibatalkan', 'SEAT-PLAN-BOOKING-3');

    $component = Livewire::test(ListBusSeats::class)
        ->set('selectedBusId', $bus->id_bus)
        ->set('selectedScheduleId', $firstSchedule->id_schedule)
        ->assertSeeHtml('aria-label="Kursi 1A: Sudah Dipesan"')
        ->assertSeeHtml('aria-label="Kursi 1B: Tersedia"')
        ->assertSeeHtml('aria-label="Kursi 1C: Tidak Aktif"')
        ->assertSeeHtml('aria-label="Kursi 1D: Tersedia"')
        ->assertSee('Ketersediaan Jadwal');

    $component
        ->set('selectedScheduleId', $secondSchedule->id_schedule)
        ->assertSeeHtml('aria-label="Kursi 1A: Tersedia"')
        ->assertSeeHtml('aria-label="Kursi 1B: Sudah Dipesan"')
        ->assertSeeHtml('aria-label="Kursi 1D: Tersedia"')
        ->assertDontSeeHtml('aria-label="Kursi 1C: Tersedia"');
});

test('changing the bus updates its schedule and seat plan', function () {
    $firstBus = createBusForSeatTest('Bus A Denah');
    $secondBus = createBusForSeatTest('Bus B Denah');
    createScheduleForSeatPlanTest($firstBus, 'Rute Bus A', '08:00:00');
    $secondSchedule = createScheduleForSeatPlanTest($secondBus, 'Rute Bus B', '09:00:00');
    BusSeat::query()->create([
        'id_bus' => $secondBus->id_bus,
        'nomor_kursi' => '2A',
        'tipe_kursi' => 'Bisnis',
        'status_aktif' => true,
    ]);

    Livewire::test(ListBusSeats::class)
        ->assertSet('selectedBusId', $firstBus->id_bus)
        ->assertSee('Rute Bus A')
        ->set('selectedBusId', $secondBus->id_bus)
        ->assertSet('selectedScheduleId', $secondSchedule->id_schedule)
        ->assertDontSee('Rute Bus A')
        ->assertSee('Rute Bus B')
        ->assertSee('Bus B Denah')
        ->assertSeeHtml('aria-label="Kursi 2A: Tersedia"');
});

test('all forty bus seats are displayed in the selected schedule plan', function () {
    $bus = createBusForSeatTest('Bus Empat Puluh Kursi');
    $schedule = createScheduleForSeatPlanTest($bus, 'Rute Empat Puluh', '08:00:00');

    foreach (range(1, 10) as $rowNumber) {
        foreach (['A', 'B', 'C', 'D'] as $seatLetter) {
            BusSeat::query()->create([
                'id_bus' => $bus->id_bus,
                'nomor_kursi' => $rowNumber.$seatLetter,
                'tipe_kursi' => 'Ekonomi',
                'status_aktif' => true,
            ]);
        }
    }

    $component = Livewire::test(ListBusSeats::class)
        ->set('selectedBusId', $bus->id_bus)
        ->set('selectedScheduleId', $schedule->id_schedule);

    foreach (range(1, 10) as $rowNumber) {
        foreach (['A', 'B', 'C', 'D'] as $seatLetter) {
            $component->assertSeeHtml('aria-label="Kursi '.$rowNumber.$seatLetter.': Tersedia"');
        }
    }
});

test('a bus without schedules shows a clear empty state in the seat plan', function () {
    $bus = createBusForSeatTest('Bus Tanpa Jadwal');
    BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);

    Livewire::test(ListBusSeats::class)
        ->assertSee('Belum ada jadwal untuk bus ini')
        ->assertSee('Belum ada jadwal keberangkatan untuk bus ini.');
});

test('cancelling a booking makes its seat available in the selected schedule plan', function () {
    $bus = createBusForSeatTest('Bus Pembatalan');
    $schedule = createScheduleForSeatPlanTest($bus, 'Rute Pembatalan', '08:00:00');
    $seat = BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);
    $booking = createSeatPlanBookingForTest($schedule, $seat, 'menunggu', 'SEAT-PLAN-CANCELLED');
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);

    Livewire::test(ListBusSeats::class)
        ->set('selectedBusId', $bus->id_bus)
        ->set('selectedScheduleId', $schedule->id_schedule)
        ->assertSeeHtml('aria-label="Kursi 1A: Sudah Dipesan"');

    app(BookingStatusService::class)->cancel($booking, $admin);

    Livewire::test(ListBusSeats::class)
        ->set('selectedBusId', $bus->id_bus)
        ->set('selectedScheduleId', $schedule->id_schedule)
        ->assertSeeHtml('aria-label="Kursi 1A: Tersedia"');
});

test('seat search filters and reset still work after adding schedule availability', function () {
    $firstBus = createBusForSeatTest('Bus Filter Satu');
    $secondBus = createBusForSeatTest('Bus Filter Dua');
    $firstBusSeat = BusSeat::query()->create([
        'id_bus' => $firstBus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);
    $inactiveSeat = BusSeat::query()->create([
        'id_bus' => $firstBus->id_bus,
        'nomor_kursi' => '2A',
        'tipe_kursi' => 'Bisnis',
        'status_aktif' => false,
    ]);
    $secondBusSeat = BusSeat::query()->create([
        'id_bus' => $secondBus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Bisnis',
        'status_aktif' => true,
    ]);

    $table = Livewire::test(ListBusSeats::class)
        ->assertCanSeeTableRecords([$firstBusSeat, $inactiveSeat, $secondBusSeat]);

    $table->searchTable('Bus Filter Satu')
        ->assertCanSeeTableRecords([$firstBusSeat, $inactiveSeat])
        ->assertCanNotSeeTableRecords([$secondBusSeat]);

    $table->searchTable('')
        ->filterTable('id_bus', $firstBus->id_bus)
        ->filterTable('tipe_kursi', 'Bisnis')
        ->filterTable('status_aktif', '0')
        ->assertCanSeeTableRecords([$inactiveSeat])
        ->assertCanNotSeeTableRecords([$firstBusSeat, $secondBusSeat]);

    $table->searchTable('2A')
        ->call('resetTableFiltersAndSearch')
        ->assertSet('tableSearch', '')
        ->assertCanSeeTableRecords([$firstBusSeat, $inactiveSeat, $secondBusSeat]);
});

test('nomor kursi tidak boleh duplikat pada bus yang sama', function () {
    $bus = createBusForSeatTest('Bus Satu');

    BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);

    Livewire::test(CreateBusSeat::class)
        ->fillForm([
            'id_bus' => $bus->id_bus,
            'nomor_kursi' => '1A',
            'tipe_kursi' => 'Ekonomi',
            'status_aktif' => true,
        ])
        ->call('create')
        ->assertHasFormErrors(['nomor_kursi' => 'unique']);
});

test('nomor kursi yang sama boleh digunakan pada bus berbeda dan status disimpan sebagai boolean', function () {
    $busSatu = createBusForSeatTest('Bus Satu');
    $busDua = createBusForSeatTest('Bus Dua');

    BusSeat::query()->create([
        'id_bus' => $busSatu->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);

    Livewire::test(CreateBusSeat::class)
        ->fillForm([
            'id_bus' => $busDua->id_bus,
            'nomor_kursi' => '1A',
            'tipe_kursi' => 'Ekonomi',
            'status_aktif' => false,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $seat = BusSeat::query()
        ->where('id_bus', $busDua->id_bus)
        ->where('nomor_kursi', '1A')
        ->firstOrFail();

    expect($seat->status_aktif)->toBeFalse();

    Livewire::test(CreateBusSeat::class)
        ->fillForm([
            'id_bus' => $busDua->id_bus,
            'nomor_kursi' => '1B',
            'tipe_kursi' => 'Ekonomi',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $defaultActiveSeat = BusSeat::query()
        ->where('id_bus', $busDua->id_bus)
        ->where('nomor_kursi', '1B')
        ->firstOrFail();

    expect($defaultActiveSeat->status_aktif)->toBeTrue();
});

test('edit mengabaikan kursi itu sendiri tetapi menolak duplikat setelah ganti bus', function () {
    $busSatu = createBusForSeatTest('Bus Satu');
    $busDua = createBusForSeatTest('Bus Dua');

    $seat = BusSeat::query()->create([
        'id_bus' => $busSatu->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);

    BusSeat::query()->create([
        'id_bus' => $busDua->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Ekonomi',
        'status_aktif' => true,
    ]);

    Livewire::test(EditBusSeat::class, ['record' => $seat->getRouteKey()])
        ->fillForm([
            'id_bus' => $busSatu->id_bus,
            'nomor_kursi' => '1A',
            'tipe_kursi' => 'Ekonomi',
            'status_aktif' => true,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    Livewire::test(EditBusSeat::class, ['record' => $seat->getRouteKey()])
        ->fillForm([
            'id_bus' => $busDua->id_bus,
            'nomor_kursi' => '1A',
            'tipe_kursi' => 'Ekonomi',
            'status_aktif' => true,
        ])
        ->call('save')
        ->assertHasFormErrors(['nomor_kursi' => 'unique']);
});
