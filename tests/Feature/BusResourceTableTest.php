<?php

use App\Filament\Resources\Buses\Pages\ListBuses;
use App\Models\Bus;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createBusForTableTest(string $name, string $plate, string $class, string $status): Bus
{
    return Bus::query()->create([
        'nama_bus' => $name,
        'nomor_polisi' => $plate,
        'kelas_bus' => $class,
        'kapasitas' => 40,
        'status_bus' => $status,
    ]);
}

test('bus table exposes the reference columns, filters, and modal actions', function () {
    Livewire::test(ListBuses::class)
        ->assertTableColumnExists('id_bus')
        ->assertTableColumnExists('nama_bus')
        ->assertTableColumnExists('nomor_polisi')
        ->assertTableColumnExists('kelas_bus')
        ->assertTableColumnExists('kapasitas')
        ->assertTableColumnExists('status_bus')
        ->assertTableFilterExists('kelas_bus', fn (SelectFilter $filter): bool => $filter->getOptions() === [
            'Ekonomi' => 'Ekonomi',
            'Bisnis' => 'Bisnis',
            'Executive' => 'Executive',
        ])
        ->assertTableFilterExists('status_bus', fn (SelectFilter $filter): bool => $filter->getOptions() === [
            'aktif' => 'Aktif',
            'perawatan' => 'Perawatan',
            'nonaktif' => 'Nonaktif',
        ])
        ->assertActionExists('create', fn (CreateAction $action): bool => $action->hasModal() === true
            && $action->getModalHeading() === 'Tambah Bus'
            && $action->getModalSubmitActionLabel() === 'Simpan')
        ->assertTableActionExists('view', fn (ViewAction $action): bool => $action->hasModal() === true
            && $action->getModalHeading() === 'Detail Bus')
        ->assertTableActionExists('edit', fn (EditAction $action): bool => $action->hasModal() === true
            && $action->getModalHeading() === 'Edit Bus'
            && $action->getModalSubmitActionLabel() === 'Simpan');
});

test('bus search and filters use database records and Reset clears both', function () {
    $economy = createBusForTableTest('Bus Ekonomi', 'R 1111 AA', 'Ekonomi', 'aktif');
    $maintenance = createBusForTableTest('Bus Bisnis', 'R 2222 BB', 'Bisnis', 'perawatan');
    $inactive = createBusForTableTest('Bus Cadangan', 'R 3333 CC', 'Executive', 'nonaktif');

    $table = Livewire::test(ListBuses::class)
        ->assertCanSeeTableRecords([$economy, $maintenance, $inactive]);

    expect($table->instance()->getTable()->getFiltersResetAction()->isDisabled())->toBeTrue();

    $table->searchTable('R 1111 AA')
        ->assertCanSeeTableRecords([$economy])
        ->assertCanNotSeeTableRecords([$maintenance, $inactive]);

    $table->searchTable('')
        ->filterTable('kelas_bus', 'Bisnis')
        ->filterTable('status_bus', 'perawatan')
        ->assertCanSeeTableRecords([$maintenance])
        ->assertCanNotSeeTableRecords([$economy, $inactive]);

    $table->searchTable('R 2222 BB')
        ->set('paginators.page', 2);

    expect($table->instance()->getTable()->getFiltersResetAction()->isDisabled())->toBeFalse();

    $table->call('resetTableFiltersAndSearch')
        ->assertSet('tableSearch', '')
        ->assertSet('paginators.page', 1)
        ->assertCanSeeTableRecords([$economy, $maintenance, $inactive]);

    expect($table->instance()->getTable()->getFiltersResetAction()->isDisabled())->toBeTrue();
});
