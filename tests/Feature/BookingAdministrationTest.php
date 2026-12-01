<?php

use App\Filament\Resources\Bookings\Pages\ManageBookings;
use App\Filament\Services\BookingStatusService;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createBookingManagementGraph(): array
{
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $passengerRole = Role::query()->create(['nama_role' => 'Penumpang']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);
    $passenger = User::factory()->create(['id_role' => $passengerRole->id_role]);

    $bus = Bus::query()->create([
        'nama_bus' => 'Bus Transaksi',
        'nomor_polisi' => 'B 9012 KT',
        'kelas_bus' => 'Executive',
        'kapasitas' => 1,
        'status_bus' => 'aktif',
    ]);
    $seat = BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Regular',
        'status_aktif' => true,
    ]);

    $origin = City::query()->create([
        'nama_kota' => 'Kota Asal',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);
    $destination = City::query()->create([
        'nama_kota' => 'Kota Tujuan',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);
    $route = Route::query()->create([
        'id_kota_asal' => $origin->id_city,
        'id_kota_tujuan' => $destination->id_city,
        'nama_rute' => 'Kota Asal - Kota Tujuan',
        'status_rute' => 'aktif',
    ]);
    $schedule = Schedule::query()->create([
        'id_bus' => $bus->id_bus,
        'id_route' => $route->id_route,
        'tanggal_berangkat' => now()->addDay()->toDateString(),
        'jam_berangkat' => '08:00:00',
        'estimasi_tiba' => '10:00:00',
        'harga' => '100000.00',
        'status_jadwal' => 'aktif',
    ]);
    $booking = Booking::query()->create([
        'id_user' => $passenger->getKey(),
        'id_schedule' => $schedule->id_schedule,
        'kode_booking' => 'BOOKING-ADMIN-001',
        'tanggal_pemesanan' => now(),
        'total_harga' => '100000.00',
        'status_booking' => 'menunggu',
    ]);
    $detail = BookingDetail::query()->create([
        'id_booking' => $booking->id_booking,
        'id_seat' => $seat->id_seat,
        'harga_satuan' => '100000.00',
    ]);

    return compact('admin', 'passenger', 'bus', 'seat', 'route', 'schedule', 'booking', 'detail');
}

it('confirms a pending booking only after the full payment and valid seat allocation are recorded', function () {
    $this->travelTo('2030-01-01 10:00:00');
    $graph = createBookingManagementGraph();

    Payment::query()->create([
        'id_booking' => $graph['booking']->id_booking,
        'metode_pembayaran' => 'transfer',
        'jumlah_bayar' => '100000.00',
        'status_pembayaran' => 'tercatat',
        'waktu_bayar' => now(),
    ]);

    $this->actingAs($graph['admin']);

    app(BookingStatusService::class)->confirm($graph['booking'], $graph['admin']);

    expect($graph['booking']->fresh()->status_booking)->toBe('dikonfirmasi')
        ->and($graph['booking']->user->is($graph['passenger']))->toBeTrue()
        ->and(BookingDetail::query()->whereKey($graph['detail']->id_detail)->exists())->toBeTrue()
        ->and(DB::table('booking_seat_reservations')
            ->where('id_schedule', $graph['schedule']->id_schedule)
            ->where('id_seat', $graph['seat']->id_seat)
            ->where('id_booking', $graph['booking']->id_booking)
            ->exists())->toBeTrue();
});

it('keeps a booking pending when the recorded payment is below its total', function () {
    $this->travelTo('2030-01-01 10:00:00');
    $graph = createBookingManagementGraph();

    Payment::query()->create([
        'id_booking' => $graph['booking']->id_booking,
        'metode_pembayaran' => 'transfer',
        'jumlah_bayar' => '50000.00',
        'status_pembayaran' => 'tercatat',
        'waktu_bayar' => now(),
    ]);

    $this->actingAs($graph['admin']);

    expect(fn () => app(BookingStatusService::class)->confirm($graph['booking'], $graph['admin']))
        ->toThrow(DomainException::class);

    expect($graph['booking']->fresh()->status_booking)->toBe('menunggu');
});

it('does not confirm a seat already reserved by another non-cancelled booking', function () {
    $this->travelTo('2030-01-01 10:00:00');
    $graph = createBookingManagementGraph();
    $otherBooking = Booking::query()->create([
        'id_user' => $graph['passenger']->getKey(),
        'id_schedule' => $graph['schedule']->id_schedule,
        'kode_booking' => 'BOOKING-ADMIN-002',
        'tanggal_pemesanan' => now(),
        'total_harga' => '100000.00',
        'status_booking' => 'dikonfirmasi',
    ]);
    BookingDetail::query()->create([
        'id_booking' => $otherBooking->id_booking,
        'id_seat' => $graph['seat']->id_seat,
        'harga_satuan' => '100000.00',
    ]);

    $this->actingAs($graph['admin']);

    expect(fn () => app(BookingStatusService::class)->confirm($graph['booking'], $graph['admin']))
        ->toThrow(DomainException::class);

    expect($graph['booking']->fresh()->status_booking)->toBe('menunggu');
});

it('does not cancel a booking after a payment timestamp has been recorded', function () {
    $graph = createBookingManagementGraph();

    Payment::query()->create([
        'id_booking' => $graph['booking']->id_booking,
        'metode_pembayaran' => 'transfer',
        'jumlah_bayar' => '50000.00',
        'status_pembayaran' => 'tercatat',
        'waktu_bayar' => now(),
    ]);

    $this->actingAs($graph['admin']);

    expect(fn () => app(BookingStatusService::class)->cancel($graph['booking'], $graph['admin']))
        ->toThrow(DomainException::class);

    expect($graph['booking']->fresh()->status_booking)->toBe('menunggu');
});

it('releases pending seat reservations when an unpaid booking is cancelled', function () {
    $graph = createBookingManagementGraph();

    DB::table('booking_seat_reservations')->insert([
        'id_schedule' => $graph['schedule']->id_schedule,
        'id_seat' => $graph['seat']->id_seat,
        'id_booking' => $graph['booking']->id_booking,
    ]);

    $this->actingAs($graph['admin']);

    app(BookingStatusService::class)->cancel($graph['booking'], $graph['admin']);

    expect(DB::table('booking_seat_reservations')
        ->where('id_booking', $graph['booking']->id_booking)
        ->exists())->toBeFalse();
});

it('enforces a unique reservation for each seat on a schedule', function () {
    $graph = createBookingManagementGraph();
    $otherBooking = Booking::query()->create([
        'id_user' => $graph['passenger']->getKey(),
        'id_schedule' => $graph['schedule']->id_schedule,
        'kode_booking' => 'BOOKING-ADMIN-003',
        'tanggal_pemesanan' => now(),
        'total_harga' => '100000.00',
        'status_booking' => 'menunggu',
    ]);

    DB::table('booking_seat_reservations')->insert([
        'id_schedule' => $graph['schedule']->id_schedule,
        'id_seat' => $graph['seat']->id_seat,
        'id_booking' => $graph['booking']->id_booking,
    ]);

    expect(fn () => DB::table('booking_seat_reservations')->insert([
        'id_schedule' => $graph['schedule']->id_schedule,
        'id_seat' => $graph['seat']->id_seat,
        'id_booking' => $otherBooking->id_booking,
    ]))->toThrow(QueryException::class);
});

it('searches, filters, and resets the booking table without changing records', function () {
    $graph = createBookingManagementGraph();
    $cancelledBooking = Booking::query()->create([
        'id_user' => $graph['passenger']->getKey(),
        'id_schedule' => $graph['schedule']->id_schedule,
        'kode_booking' => 'BOOKING-ADMIN-CANCELLED',
        'tanggal_pemesanan' => now(),
        'total_harga' => '100000.00',
        'status_booking' => 'dibatalkan',
    ]);

    $this->actingAs($graph['admin']);

    $table = Livewire::test(ManageBookings::class)
        ->assertTableColumnExists('kode_booking')
        ->assertTableColumnExists('status_booking')
        ->assertTableActionExists('view')
        ->assertTableActionExists('confirm')
        ->assertTableActionExists('cancel')
        ->assertCanSeeTableRecords([$graph['booking'], $cancelledBooking])
        ->searchTable('BOOKING-ADMIN-001')
        ->filterTable('status_booking', 'menunggu')
        ->assertCanSeeTableRecords([$graph['booking']])
        ->assertCanNotSeeTableRecords([$cancelledBooking]);

    $table->call('resetTableFiltersAndSearch')
        ->assertSet('tableSearch', '')
        ->assertCanSeeTableRecords([$graph['booking'], $cancelledBooking]);

    expect(Booking::query()->count())->toBe(2);
});
