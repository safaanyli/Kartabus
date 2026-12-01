<?php

use App\Filament\Resources\Routes\Pages\CreateRoute;
use App\Filament\Resources\Routes\Pages\EditRoute;
use App\Models\City;
use App\Models\Route;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createRouteFormTestCity(string $name): City
{
    return City::query()->create([
        'nama_kota' => $name,
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);
}

test('route creation ignores a tampered origin and keeps destination selectable', function () {
    $origin = createRouteFormTestCity('Purwokerto');
    $otherCity = createRouteFormTestCity('Kota Asal Lain');
    $destination = createRouteFormTestCity('Kota Tujuan');

    Livewire::test(CreateRoute::class)
        ->assertFormFieldDoesNotExist('id_kota_asal')
        ->assertSee('Purwokerto')
        ->assertSee('Semua perjalanan KARTABUS berangkat dari Purwokerto.')
        ->assertFormFieldExists('kota_asal_info', fn (TextInput $field): bool => $field->isReadOnly() && ! $field->isDehydrated())
        ->assertFormFieldExists('id_kota_tujuan', fn (Select $field): bool => $field->isRequired())
        ->fillForm([
            'id_kota_tujuan' => $destination->id_city,
            'nama_rute' => 'Purwokerto - Kota Tujuan',
            'status_rute' => 'aktif',
        ])
        ->set('data.id_kota_asal', $otherCity->id_city)
        ->call('create')
        ->assertHasNoFormErrors();

    $route = Route::query()->firstOrFail();

    expect($route->id_kota_asal)->toBe($origin->id_city)
        ->and($route->id_kota_tujuan)->toBe($destination->id_city)
        ->and($route->nama_rute)->toBe('Purwokerto - Kota Tujuan')
        ->and($route->status_rute)->toBe('aktif');
});

test('route creation rejects Purwokerto as the destination', function () {
    $origin = createRouteFormTestCity('Purwokerto');

    Livewire::test(CreateRoute::class)
        ->fillForm([
            'id_kota_tujuan' => $origin->id_city,
            'nama_rute' => 'Purwokerto - Purwokerto',
            'status_rute' => 'aktif',
        ])
        ->call('create')
        ->assertHasFormErrors(['id_kota_tujuan']);

    expect(Route::query()->count())->toBe(0);
});

test('route creation rejects a destination city that does not exist', function () {
    createRouteFormTestCity('Purwokerto');

    Livewire::test(CreateRoute::class)
        ->fillForm([
            'id_kota_tujuan' => 999999,
            'nama_rute' => 'Purwokerto - Kota Tidak Ada',
            'status_rute' => 'aktif',
        ])
        ->call('create')
        ->assertHasFormErrors(['id_kota_tujuan']);

    expect(Route::query()->count())->toBe(0);
});

test('route editing always restores Purwokerto as the origin', function () {
    $origin = createRouteFormTestCity('Purwokerto');
    $otherCity = createRouteFormTestCity('Kota Asal Lama');
    $oldDestination = createRouteFormTestCity('Tujuan Lama');
    $newDestination = createRouteFormTestCity('Tujuan Baru');
    $route = Route::query()->create([
        'id_kota_asal' => $otherCity->id_city,
        'id_kota_tujuan' => $oldDestination->id_city,
        'nama_rute' => 'Rute Lama',
        'status_rute' => 'aktif',
    ]);

    Livewire::test(EditRoute::class, ['record' => $route->getRouteKey()])
        ->assertFormFieldDoesNotExist('id_kota_asal')
        ->assertFormSet(['kota_asal_info' => 'Purwokerto'])
        ->fillForm([
            'id_kota_tujuan' => $newDestination->id_city,
            'nama_rute' => 'Purwokerto - Tujuan Baru',
            'status_rute' => 'nonaktif',
        ])
        ->set('data.id_kota_asal', $otherCity->id_city)
        ->call('save')
        ->assertHasNoFormErrors();

    expect($route->refresh()->id_kota_asal)->toBe($origin->id_city)
        ->and($route->id_kota_tujuan)->toBe($newDestination->id_city)
        ->and($route->nama_rute)->toBe('Purwokerto - Tujuan Baru')
        ->and($route->status_rute)->toBe('nonaktif');
});

test('route editing reports a validation error when Purwokerto is missing', function () {
    $oldOrigin = createRouteFormTestCity('Kota Asal Lama');
    $destination = createRouteFormTestCity('Kota Tujuan');
    $route = Route::query()->create([
        'id_kota_asal' => $oldOrigin->id_city,
        'id_kota_tujuan' => $destination->id_city,
        'nama_rute' => 'Rute Lama',
        'status_rute' => 'aktif',
    ]);

    Livewire::test(EditRoute::class, ['record' => $route->getRouteKey()])
        ->fillForm([
            'id_kota_tujuan' => $destination->id_city,
            'nama_rute' => 'Rute Baru',
            'status_rute' => 'aktif',
        ])
        ->call('save')
        ->assertHasFormErrors(['kota_asal_info'])
        ->assertSee('Kota Purwokerto belum tersedia. Tambahkan data kota tersebut sebelum menyimpan rute.');

    expect($route->refresh()->id_kota_asal)->toBe($oldOrigin->id_city)
        ->and($route->nama_rute)->toBe('Rute Lama');
});

test('route creation reports a validation error when Purwokerto is missing', function () {
    $destination = createRouteFormTestCity('Kota Tujuan');

    Livewire::test(CreateRoute::class)
        ->fillForm([
            'id_kota_tujuan' => $destination->id_city,
            'nama_rute' => 'Rute Tanpa Kota Asal',
            'status_rute' => 'aktif',
        ])
        ->call('create')
        ->assertHasFormErrors(['kota_asal_info'])
        ->assertSee('Kota Purwokerto belum tersedia. Tambahkan data kota tersebut sebelum menyimpan rute.');

    expect(Route::query()->count())->toBe(0);
});
