<?php

use App\Filament\Resources\Cities\CityResource;
use App\Filament\Resources\Cities\Pages\CreateCity;
use App\Filament\Resources\Cities\Pages\EditCity;
use App\Filament\Resources\Cities\Pages\ListCities;
use App\Filament\Resources\Cities\Pages\ViewCity;
use App\Filament\Resources\Routes\Pages\CreateRoute;
use App\Models\City;
use App\Models\Role;
use App\Models\Route;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('city edit keeps the old region type and province fixed as Jawa Tengah', function () {
    $city = City::query()->create([
        'nama_kota' => 'Existing Urban Area',
        'jenis_wilayah' => 'Kawasan Perkotaan',
        'provinsi' => 'Jawa Tengah',
    ]);

    Livewire::test(EditCity::class, ['record' => $city->getRouteKey()])
        ->assertFormFieldDoesNotExist('jenis_wilayah')
        ->assertFormFieldExists('provinsi', fn (TextInput $field): bool => $field->isReadOnly())
        ->assertFormSet(['provinsi' => 'Jawa Tengah'])
        ->fillForm([
            'nama_kota' => 'Updated City Name',
            'provinsi' => 'Jawa Barat',
        ])
        ->set('data.jenis_wilayah', 'Kabupaten')
        ->call('save')
        ->assertHasNoFormErrors();

    expect($city->refresh()->nama_kota)->toBe('Updated City Name')
        ->and($city->jenis_wilayah)->toBe('Kawasan Perkotaan')
        ->and($city->provinsi)->toBe('Jawa Tengah');
});

test('city table omits region type while preserving city search and sorting', function () {
    $purwokerto = City::query()->create([
        'nama_kota' => 'Purwokerto',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);
    $semarang = City::query()->create([
        'nama_kota' => 'Semarang',
        'jenis_wilayah' => 'Kota',
        'provinsi' => 'Jawa Tengah',
    ]);

    $table = Livewire::test(ListCities::class)
        ->assertCanSeeTableRecords([$purwokerto, $semarang])
        ->assertTableColumnDoesNotExist('jenis_wilayah')
        ->assertTableColumnExists('nama_kota', fn (TextColumn $column): bool => $column->isSearchable() && $column->isSortable())
        ->assertTableColumnExists('provinsi', fn (TextColumn $column): bool => $column->isSearchable() && $column->isSortable())
        ->searchTable('Purwokerto')
        ->assertCanSeeTableRecords([$purwokerto])
        ->assertCanNotSeeTableRecords([$semarang]);

    expect($table->instance()->getTable()->getFilter('jenis_wilayah'))->toBeNull();
});

test('city detail omits region type', function () {
    $city = City::query()->create([
        'nama_kota' => 'Detail Test City',
        'jenis_wilayah' => 'Kabupaten',
        'provinsi' => 'Jawa Tengah',
    ]);

    Livewire::test(ViewCity::class, ['record' => $city->getRouteKey()])
        ->assertSchemaComponentDoesNotExist('jenis_wilayah', 'infolist')
        ->assertDontSee('Jenis Wilayah')
        ->assertSee('Nama Kota')
        ->assertSee('Provinsi');
});

test('city creation button is visible but disabled and direct access redirects with an explanation', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);
    $tooltip = 'Penambahan kota sementara dinonaktifkan sampai kebijakan Jenis Wilayah disepakati.';

    expect(CityResource::canCreate())->toBeFalse();

    Livewire::test(ListCities::class)
        ->assertActionExists('create', fn (Action $action): bool => $action->isDisabled() && $action->getTooltip() === $tooltip)
        ->assertActionDisabled('create')
        ->assertSee('Penambahan kota dinonaktifkan sementara hingga kebijakan Jenis Wilayah disepakati.')
        ->callAction('create', [
            'nama_kota' => 'Kota Tidak Boleh Dibuat',
            'jenis_wilayah' => 'Kota',
            'provinsi' => 'Jawa Tengah',
        ]);

    expect(City::query()->where('nama_kota', 'Kota Tidak Boleh Dibuat')->exists())->toBeFalse();

    $this->actingAs($admin)
        ->get(CreateCity::getUrl())
        ->assertRedirect(ListCities::getUrl());

    Notification::assertNotified('Penambahan Kota Dinonaktifkan');
});

test('route destination selection continues to work with available cities', function () {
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
        ->assertFormFieldDoesNotExist('id_kota_asal')
        ->fillForm([
            'id_kota_tujuan' => $destination->id_city,
            'nama_rute' => 'Purwokerto - Central Java Route Destination',
            'status_rute' => 'aktif',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $route = Route::query()->firstOrFail();

    expect($route->id_kota_asal)->toBe($origin->id_city)
        ->and($route->destinationCity->provinsi)->toBe('Jawa Tengah');
});
