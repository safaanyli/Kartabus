<?php

use App\Models\Bus;
use App\Models\BusSeat;
use Database\Seeders\BusSeatSeeder;
use Database\Seeders\BusSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('adds only missing buses and seats without overwriting existing data and is repeatable', function () {
    $seedPlate = BusSeeder::BUS_CATALOG[0]['nomor_polisi'];
    $existingBus = Bus::query()->create([
        'nama_bus' => 'Bus lama',
        'nomor_polisi' => $seedPlate,
        'kelas_bus' => 'Bisnis',
        'kapasitas' => 4,
        'fasilitas' => 'Fasilitas lama',
        'status_bus' => 'perawatan',
    ]);

    foreach (range(1, 8) as $index) {
        Bus::query()->create([
            'nama_bus' => "Bus lama {$index}",
            'nomor_polisi' => sprintf('X %04d ZZ', $index),
            'kelas_bus' => 'Ekonomi',
            'kapasitas' => 4,
            'fasilitas' => null,
            'status_bus' => 'aktif',
        ]);
    }

    $existingSeat = $existingBus->busSeats()->create([
        'nomor_kursi' => '1A',
        'tipe_kursi' => 'Bisnis',
        'status_aktif' => false,
    ]);

    (new BusSeeder)->run();
    (new BusSeatSeeder)->run();

    expect(Bus::query()->count())->toBe(10)
        ->and(Bus::query()->sum('kapasitas'))->toBe(76)
        ->and(BusSeat::query()->count())->toBe(76);

    $existingBus->refresh();
    $existingSeat->refresh();

    expect($existingBus->nama_bus)->toBe('Bus lama')
        ->and($existingBus->kelas_bus)->toBe('Bisnis')
        ->and($existingBus->kapasitas)->toBe(4)
        ->and($existingBus->fasilitas)->toBe('Fasilitas lama')
        ->and($existingBus->status_bus)->toBe('perawatan')
        ->and($existingSeat->tipe_kursi)->toBe('Bisnis')
        ->and($existingSeat->status_aktif)->toBeFalse()
        ->and($existingBus->busSeats()->count())->toBe(4);

    foreach (Bus::query()->with('busSeats.bus')->get() as $bus) {
        expect($bus->busSeats)->toHaveCount((int) $bus->kapasitas);

        foreach ($bus->busSeats as $seat) {
            expect($seat->bus->is($bus))->toBeTrue()
                ->and($seat->nomor_kursi)->toMatch('/^\d+[A-D]$/')
                ->and($seat->tipe_kursi)->toBeIn(['Ekonomi', 'Bisnis', 'Executive']);
        }
    }

    (new BusSeeder)->run();
    (new BusSeatSeeder)->run();

    expect(Bus::query()->count())->toBe(10)
        ->and(BusSeat::query()->count())->toBe(76)
        ->and(DB::table('bus_seats')
            ->select('id_bus', 'nomor_kursi')
            ->groupBy('id_bus', 'nomor_kursi')
            ->havingRaw('COUNT(*) > 1')
            ->count())->toBe(0);
});

it('refuses to add seats when existing seats exceed capacity', function () {
    $bus = Bus::query()->create([
        'nama_bus' => 'Bus overkapasitas',
        'nomor_polisi' => 'X 9999 ZZ',
        'kelas_bus' => 'Ekonomi',
        'kapasitas' => 1,
        'fasilitas' => null,
        'status_bus' => 'aktif',
    ]);

    $bus->busSeats()->createMany([
        ['nomor_kursi' => '1A', 'tipe_kursi' => 'Ekonomi', 'status_aktif' => true],
        ['nomor_kursi' => '1B', 'tipe_kursi' => 'Ekonomi', 'status_aktif' => true],
    ]);

    expect(fn () => (new BusSeatSeeder)->run())
        ->toThrow(RuntimeException::class, 'more seats than its capacity');

    expect(BusSeat::query()->count())->toBe(2);
});
