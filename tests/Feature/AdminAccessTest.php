<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('denies panel access to passengers and inactive admin accounts', function () {
    $adminRole = Role::query()->create(['nama_role' => 'Admin']);
    $passengerRole = Role::query()->create(['nama_role' => 'Penumpang']);

    $passenger = User::factory()->create(['id_role' => $passengerRole->id_role]);
    $inactiveAdmin = User::factory()->create([
        'id_role' => $adminRole->id_role,
        'status_aktif' => false,
    ]);

    $this->actingAs($passenger)
        ->get('/admin')
        ->assertForbidden();

    $this->actingAs($inactiveAdmin)
        ->get('/admin')
        ->assertForbidden();
});
