<?php

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Services\UserAdministrationService;
use App\Models\AdminActivity;
use App\Models\Role;
use App\Models\User;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('lets an admin change a passenger status and records only the status change', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $passengerRole = Role::query()->create(['nama_role' => 'Penumpang']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);
    $passenger = User::factory()->create(['id_role' => $passengerRole->id_role]);

    expect($admin->status_aktif)->toBeTrue()
        ->and($admin->role?->nama_role)->toBe('Admin')
        ->and($admin->isActiveAdmin())->toBeTrue();

    $this->actingAs($admin);

    $newStatus = app(UserAdministrationService::class)->toggleStatus($passenger, $admin);
    $activity = AdminActivity::query()->where('subject_type', 'User')->where('subject_id', $passenger->getKey())->firstOrFail();

    expect($newStatus)->toBeFalse()
        ->and($passenger->fresh()->status_aktif)->toBeFalse()
        ->and($activity->changes)->toBe([
            'before' => ['status_aktif' => true],
            'after' => ['status_aktif' => false],
        ])
        ->and(json_encode($activity->changes))->not->toContain('password');
});

it('prevents an admin from changing their own account status', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);

    expect(fn () => app(UserAdministrationService::class)->toggleStatus($admin, $admin))
        ->toThrow(DomainException::class);

    expect($admin->fresh()->status_aktif)->toBeTrue();
});

it('lists real users and resets combined search and status filters', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $passengerRole = Role::query()->create(['nama_role' => 'Penumpang']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);
    $passenger = User::factory()->create([
        'nama' => 'Penumpang Contoh',
        'email' => 'passenger@example.test',
        'id_role' => $passengerRole->id_role,
        'status_aktif' => false,
    ]);

    $this->actingAs($admin);

    $table = Livewire::test(ManageUsers::class)
        ->assertTableColumnExists('nama')
        ->assertTableColumnExists('role.nama_role')
        ->assertCanSeeTableRecords([$admin, $passenger])
        ->assertTableActionDisabled('toggleStatus', $admin)
        ->searchTable('passenger@example.test')
        ->filterTable('status_aktif', '0')
        ->assertCanSeeTableRecords([$passenger])
        ->assertCanNotSeeTableRecords([$admin]);

    $table->call('resetTableFiltersAndSearch')
        ->assertSet('tableSearch', '')
        ->assertSet('paginators.page', 1)
        ->assertCanSeeTableRecords([$admin, $passenger]);
});
