<?php

use App\Filament\Pages\Dashboard;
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

test('login branding displays only the KARTABUS wordmark', function () {
    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('KARTABUS')
        ->assertDontSee('Admin Panel');
});

test('admin root renders the custom dashboard and registers its Filament theme', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('resources/css/filament/admin/theme.css')
        ->assertSee('Selamat datang, Admin')
        ->assertSee('Menu Utama');
});

test('dashboard displays statistics and upcoming route fares from database records', function () {
    $bus = Bus::query()->create([
        'nama_bus' => 'KARTABUS Executive',
        'nomor_polisi' => 'B 1234 KT',
        'kelas_bus' => 'Executive',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);

    BusSeat::query()->create([
        'id_bus' => $bus->id_bus,
        'nomor_kursi' => 'A1',
        'tipe_kursi' => 'Regular',
        'status_aktif' => true,
    ]);

    $origin = City::query()->create([
        'nama_kota' => 'Purwokerto',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Central Java',
    ]);

    $destination = City::query()->create([
        'nama_kota' => 'Cilacap',
        'jenis_wilayah' => 'Kabupaten',
        'provinsi' => 'Central Java',
    ]);

    $route = Route::query()->create([
        'id_kota_asal' => $origin->id_city,
        'id_kota_tujuan' => $destination->id_city,
        'nama_rute' => 'Purwokerto - Cilacap',
        'status_rute' => 'aktif',
    ]);

    Schedule::query()->create([
        'id_bus' => $bus->id_bus,
        'id_route' => $route->id_route,
        'tanggal_berangkat' => now()->addDay()->toDateString(),
        'jam_berangkat' => '08:30:00',
        'estimasi_tiba' => '10:00:00',
        'harga' => '150000.00',
        'status_jadwal' => 'aktif',
    ]);

    $outOfArea = City::query()->create([
        'nama_kota' => 'Jakarta',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'DKI Jakarta',
    ]);

    $outOfAreaRoute = Route::query()->create([
        'id_kota_asal' => $origin->id_city,
        'id_kota_tujuan' => $outOfArea->id_city,
        'nama_rute' => 'Purwokerto - Jakarta',
        'status_rute' => 'aktif',
    ]);

    Schedule::query()->create([
        'id_bus' => $bus->id_bus,
        'id_route' => $outOfAreaRoute->id_route,
        'tanggal_berangkat' => now()->addDay()->toDateString(),
        'jam_berangkat' => '11:00:00',
        'estimasi_tiba' => '18:00:00',
        'harga' => '500000.00',
        'status_jadwal' => 'aktif',
    ]);

    Livewire::test(Dashboard::class)
        ->assertSee('Selamat datang, Admin')
        ->assertSee('Total Bus')
        ->assertSee('Wilayah layanan Jawa Tengah')
        ->assertSee('KARTABUS Executive')
        ->assertSee('Purwokerto')
        ->assertSee('Cilacap')
        ->assertSee('Mulai dari Rp 150.000')
        ->assertDontSee('Purwokerto - Jakarta')
        ->assertDontSee('Rp 500.000');
});

test('dashboard shows informative empty states when schedules and routes are absent', function () {
    Livewire::test(Dashboard::class)
        ->assertSee('Belum ada jadwal keberangkatan mendatang.')
        ->assertSee('Belum ada aktivitas admin tercatat.')
        ->assertSee('Belum ada data pemesanan.')
        ->assertSee('Belum ada rute aktif dengan jadwal mendatang.');
});
