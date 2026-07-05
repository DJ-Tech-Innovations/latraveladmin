<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('roles page requires manage users permission', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('roles.index'))
        ->assertForbidden();
});

test('admin can view roles list', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)
        ->get(route('roles.index'))
        ->assertOk()
        ->assertSee('admin')
        ->assertSee('staff');
});

test('admin can create a new role', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    \Livewire\Livewire::test('pages::roles.index')
        ->call('openCreate')
        ->set('roleName', 'editor')
        ->set('selectedPermissions', ['manage packages'])
        ->call('save')
        ->assertHasNoErrors();

    $role = Role::findByName('editor');
    expect($role->hasPermissionTo('manage packages'))->toBeTrue();
});

test('admin can edit a role permissions', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $staffRole = Role::findByName('staff');

    \Livewire\Livewire::test('pages::roles.index')
        ->call('openEdit', $staffRole->id)
        ->set('selectedPermissions', ['view bookings', 'update bookings', 'manage packages'])
        ->call('save')
        ->assertHasNoErrors();

    expect($staffRole->fresh()->hasPermissionTo('manage packages'))->toBeTrue();
});

test('system roles cannot be deleted', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $adminRole = Role::findByName('admin');

    \Livewire\Livewire::test('pages::roles.index')
        ->call('deleteRole', $adminRole->id);

    expect(Role::where('name', 'admin')->exists())->toBeTrue();
});

test('custom roles can be deleted', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);

    $role = Role::create(['name' => 'temp-role', 'guard_name' => 'web']);

    \Livewire\Livewire::test('pages::roles.index')
        ->call('deleteRole', $role->id);

    expect(Role::where('name', 'temp-role')->exists())->toBeFalse();
});
