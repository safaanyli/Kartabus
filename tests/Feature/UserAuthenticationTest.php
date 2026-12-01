<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

it('authenticates and logs out an admin using the ERD password column', function () {
    $role = Role::query()->create(['nama_role' => 'Admin']);
    $admin = User::factory()->create([
        'nama' => 'Admin Autentikasi',
        'email' => 'admin-auth@example.test',
        'id_role' => $role->id_role,
        'password_hash' => 'known-test-password',
    ]);

    expect($admin->getKeyName())->toBe('id_user')
        ->and($admin->getAuthPasswordName())->toBe('password_hash')
        ->and($admin->getFilamentName())->toBe('Admin Autentikasi')
        ->and(Auth::attempt([
            'email' => 'admin-auth@example.test',
            'password' => 'known-test-password',
        ]))->toBeTrue();

    $this->assertAuthenticatedAs($admin);
    expect(Auth::user()->getAuthIdentifier())->toBe($admin->id_user);
    $this->get('/admin')->assertSuccessful();

    Auth::logout();

    $this->assertGuest();
});

it('requires a valid role and prevents deleting a role that is in use', function () {
    $role = Role::query()->create(['nama_role' => 'Passenger']);
    User::factory()->create(['id_role' => $role->id_role]);

    expect(fn () => DB::table('users')->insert([
        'nama' => 'Tanpa Role',
        'email' => 'no-role@example.test',
        'password_hash' => 'unused',
        'id_role' => null,
        'status_aktif' => true,
    ]))->toThrow(QueryException::class);

    expect(fn () => $role->delete())->toThrow(QueryException::class);
});
