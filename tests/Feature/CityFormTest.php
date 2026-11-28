<?php

use App\Filament\Resources\Cities\Pages\CreateCity;
use App\Filament\Resources\Cities\Pages\EditCity;
use App\Filament\Resources\Routes\Pages\CreateRoute;
use App\Models\City;
use App\Models\Route;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('province is read-only and always saved as Jawa Tengah', function () {
    Livewire::test(CreateCity::class)
        ->assertFormSet(['provinsi' => 'Jawa Tengah'])
        ->assertFormFieldExists('provinsi', fn (TextInput $field): bool => $field->isReadOnly())
        ->fillForm([
            'nama_kota' => 'Province Test City',
            'jenis_wilayah' => 'Kota',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(City::query()->where('nama_kota', 'Province Test City')->value('provinsi'))->toBe('Jawa Tengah');
});

test('region type select has Indonesian labels and keeps the supported values', function () {
    $options = [
        'Kota' => 'Kota',
        'Kabupaten' => 'Kabupaten',
        'Kawasan Perkotaan' => 'Kawasan Perkotaan',
    ];

    Livewire::test(CreateCity::class)
        ->assertFormFieldExists('jenis_wilayah', fn (Select $field): bool => $field->getOptions() === $options && ! $field->isNative())
        ->fillForm([
            'nama_kota' => 'Urban Area Test',
            'jenis_wilayah' => 'Kawasan Perkotaan',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(City::query()->where('nama_kota', 'Urban Area Test')->value('jenis_wilayah'))->toBe('Kawasan Perkotaan');
});

test('an existing Kawasan Perkotaan city remains editable and province cannot be changed', function () {
    $city = City::query()->create([
        'nama_kota' => 'Existing Urban Area',
        'jenis_wilayah' => 'Kawasan Perkotaan',
        'provinsi' => 'Jawa Tengah',
    ]);

    Livewire::test(EditCity::class, ['record' => $city->getRouteKey()])
        ->assertFormSet([
            'provinsi' => 'Jawa Tengah',
            'jenis_wilayah' => 'Kawasan Perkotaan',
        ])
        ->fillForm([
            'provinsi' => 'Jawa Barat',
            'jenis_wilayah' => 'Kawasan Perkotaan',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($city->refresh()->provinsi)->toBe('Jawa Tengah')
        ->and($city->jenis_wilayah)->toBe('Kawasan Perkotaan');
});

test('route destination selection continues to recognize Jawa Tengah cities', function () {
    $origin = City::query()->create([
        'nama_kota' => 'Purwokerto',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);

    $destination = City::query()->create([
        'nama_kota' => 'Central Java Route Destination',
        'jenis_wilayah' => 'Kawasan Perkotaan',
        'provinsi' => 'Jawa Tengah',
    ]);

    Livewire::test(CreateRoute::class)
        ->fillForm([
            'id_kota_asal' => $origin->id_city,
            'id_kota_tujuan' => $destination->id_city,
            'nama_rute' => 'Purwokerto - Central Java Route Destination',
            'status_rute' => 'aktif',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Route::query()->firstOrFail()->destinationCity->provinsi)->toBe('Jawa Tengah');
});
