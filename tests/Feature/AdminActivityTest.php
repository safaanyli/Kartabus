<?php

use App\Filament\Resources\AdminActivities\Pages\ManageAdminActivities;
use App\Models\AdminActivity;
use App\Models\Bus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('records safe before and after values for admin changes', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $passengerRole = Role::query()->create(['nama_role' => 'Penumpang']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);
    $passenger = User::factory()->create(['id_role' => $passengerRole->id_role]);

    $this->actingAs($admin);

    $passenger->forceFill([
        'nama' => 'Nama Baru',
        'password_hash' => 'audit-secret',
        'status_aktif' => false,
    ])->save();

    $activity = AdminActivity::query()
        ->where('subject_type', 'User')
        ->where('subject_id', $passenger->getKey())
        ->where('action', 'updated')
        ->firstOrFail();

    expect($activity->changes)->toBe([
        'before' => ['status_aktif' => true],
        'after' => ['status_aktif' => false],
    ])
        ->and($activity->actor->is($admin))->toBeTrue()
        ->and(json_encode($activity->changes))
        ->not->toContain('password')
        ->not->toContain('audit-secret')
        ->not->toContain('Nama Baru');
});

it('does not create admin activity when a change has no authenticated admin actor', function () {
    Bus::query()->create([
        'nama_bus' => 'Bus Tanpa Aktor',
        'nomor_polisi' => 'B 1000 KT',
        'kelas_bus' => 'Executive',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);

    expect(AdminActivity::query()->count())->toBe(0);
});

it('presents the audit trail as read-only activity records', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $admin = User::factory()->create(['id_role' => $adminRole->id_role]);
    $bus = Bus::query()->create([
        'nama_bus' => 'Bus Audit',
        'nomor_polisi' => 'B 2000 KT',
        'kelas_bus' => 'Executive',
        'kapasitas' => 40,
        'status_bus' => 'aktif',
    ]);

    $this->actingAs($admin);
    $bus->update(['status_bus' => 'perawatan']);
    $activity = AdminActivity::query()->where('action', 'updated')->firstOrFail();

    Livewire::test(ManageAdminActivities::class)
        ->assertCanSeeTableRecords([$activity])
        ->assertTableRecordActionsExistInOrder(['view']);
});
