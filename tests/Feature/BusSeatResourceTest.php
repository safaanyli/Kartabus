<?php

use App\Filament\Resources\BusSeats\Pages\CreateBusSeat;
use App\Filament\Resources\BusSeats\Pages\EditBusSeat;
use App\Models\Bus;
use App\Models\BusSeat;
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
