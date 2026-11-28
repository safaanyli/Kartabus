<?php

use App\Filament\Resources\Buses\Pages\CreateBus;
use App\Filament\Resources\Buses\Pages\EditBus;
use App\Filament\Resources\BusSeats\Pages\CreateBusSeat;
use App\Models\Bus;
use App\Models\BusSeat;
use Filament\Forms\Components\Select;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createBusForClassSelectTest(): Bus
{
    return Bus::query()->create([
        'nama_bus' => 'Class Select Test Bus',
        'nomor_polisi' => 'CLASS-SELECT-TEST',
        'kelas_bus' => 'Ekonomi',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);
}

test('bus class select displays English labels while storing the existing database values', function () {
    $options = [
        'Ekonomi' => 'Ekonomi',
        'Bisnis' => 'Bisnis',
        'Executive' => 'Executive',
    ];

    Livewire::test(CreateBus::class)
        ->assertFormFieldExists('kelas_bus', fn (Select $field): bool => $field->getOptions() === $options && ! $field->isNative())
        ->fillForm([
            'nama_bus' => 'Class Select Test Bus',
            'nomor_polisi' => 'CLASS-SELECT-TEST',
            'kelas_bus' => 'Ekonomi',
            'kapasitas' => 40,
            'status_bus' => 'aktif',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Bus::query()->where('nomor_polisi', 'CLASS-SELECT-TEST')->value('kelas_bus'))->toBe('Ekonomi');
});

test('an existing Economy bus can be loaded and saved from the selected Ekonomi option', function () {
    $bus = createBusForClassSelectTest();

    Livewire::test(EditBus::class, ['record' => $bus->getRouteKey()])
        ->assertFormSet(['kelas_bus' => 'Ekonomi'])
        ->fillForm(['kelas_bus' => 'Ekonomi'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($bus->refresh()->kelas_bus)->toBe('Ekonomi');
});

test('seat type select displays Indonesian labels and stores the existing value', function () {
    $bus = createBusForClassSelectTest();
    $options = [
        'Ekonomi' => 'Ekonomi',
        'Bisnis' => 'Bisnis',
        'Executive' => 'Executive',
    ];

    Livewire::test(CreateBusSeat::class)
        ->assertFormFieldExists('tipe_kursi', fn (Select $field): bool => $field->getOptions() === $options && ! $field->isNative())
        ->fillForm([
            'id_bus' => $bus->id_bus,
            'nomor_kursi' => '1A',
            'tipe_kursi' => 'Bisnis',
            'status_aktif' => true,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(BusSeat::query()->where('nomor_kursi', '1A')->value('tipe_kursi'))->toBe('Bisnis');
});
