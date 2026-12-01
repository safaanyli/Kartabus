<?php

use App\Filament\Pages\Reports;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\City;
use App\Models\Role;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createReportTestBooking(): array
{
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $passengerRole = Role::query()->create(['nama_role' => 'Penumpang']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);
    $passenger = User::factory()->create(['id_role' => $passengerRole->id_role]);
    $bus = Bus::query()->create([
        'nama_bus' => 'Bus Laporan',
        'nomor_polisi' => 'B 3000 KT',
        'kelas_bus' => 'Executive',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);
    $origin = City::query()->create([
        'nama_kota' => 'Asal Laporan',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);
    $destination = City::query()->create([
        'nama_kota' => 'Tujuan Laporan',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);
    $route = Route::query()->create([
        'id_kota_asal' => $origin->id_city,
        'id_kota_tujuan' => $destination->id_city,
        'nama_rute' => '=1+1',
        'status_rute' => 'aktif',
    ]);
    $schedule = Schedule::query()->create([
        'id_bus' => $bus->id_bus,
        'id_route' => $route->id_route,
        'tanggal_berangkat' => '2030-01-02',
        'jam_berangkat' => '08:00:00',
        'estimasi_tiba' => '10:00:00',
        'harga' => '150000.00',
        'status_jadwal' => 'aktif',
    ]);
    $booking = Booking::query()->create([
        'id_user' => $passenger->getKey(),
        'id_schedule' => $schedule->id_schedule,
        'kode_booking' => 'REPORT-001',
        'tanggal_pemesanan' => '2030-01-01 10:00:00',
        'total_harga' => '150000.00',
        'status_booking' => 'menunggu',
    ]);

    return compact('admin', 'booking');
}

it('shows an honest empty state when no bookings exist', function () {
    Livewire::test(Reports::class)
        ->assertSee('Total Pemesanan')
        ->assertSee('Rp 0')
        ->assertSee('Tidak ada pemesanan pada periode ini.');
});

it('validates report date ranges before applying filters', function () {
    Livewire::test(Reports::class)
        ->set('dateFrom', '2030-02-02')
        ->set('dateTo', '2030-02-01')
        ->call('applyFilters')
        ->assertHasErrors(['dateTo' => 'after_or_equal']);
});

it('exports filtered database records with spreadsheet formula values neutralized', function () {
    $this->travelTo('2030-01-01 10:00:00');
    $graph = createReportTestBooking();
    $this->actingAs($graph['admin']);

    Livewire::test(Reports::class)
        ->set('dateFrom', '2030-01-01')
        ->set('dateTo', '2030-01-31')
        ->set('routeId', (string) $graph['booking']->schedule->id_route)
        ->call('applyFilters')
        ->assertSee('REPORT-001')
        ->call('exportCsv')
        ->assertFileDownloaded(
            content: "\"Kode Pemesanan\",\"Tanggal Pemesanan\",Rute,Bus,Keberangkatan,Total,Status\nREPORT-001,\"2030-01-01 10:00:00\",'=1+1,\"Bus Laporan\",2030-01-02,150000.00,menunggu\n",
            contentType: 'text/csv; charset=UTF-8',
        );
});
