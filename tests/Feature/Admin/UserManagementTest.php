<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

function adminUser(): User
{
    $user = User::factory()->create();
    $user->assignRole('admin');

    return $user;
}

test('users index requires manage users permission', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertForbidden();
});

test('admin can view users list', function () {
    $admin = adminUser();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee($admin->email);
});

test('admin can view create user page', function () {
    $this->actingAs(adminUser())
        ->get(route('users.create'))
        ->assertOk();
});

test('admin can create a user', function () {
    $this->actingAs(adminUser());

    \Livewire\Livewire::test('pages::users.create')
        ->set('name', 'New Staff')
        ->set('email', 'newstaff@example.com')
        ->set('password', 'Password1!')
        ->set('roles', ['staff'])
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('users.index'));

    $this->assertDatabaseHas('users', ['email' => 'newstaff@example.com']);
    $created = User::where('email', 'newstaff@example.com')->first();
    expect($created->hasRole('staff'))->toBeTrue();
});

test('create user validates unique email', function () {
    $existing = User::factory()->create(['email' => 'taken@example.com']);
    $this->actingAs(adminUser());

    \Livewire\Livewire::test('pages::users.create')
        ->set('name', 'Someone')
        ->set('email', 'taken@example.com')
        ->set('password', 'Password1!')
        ->call('save')
        ->assertHasErrors(['email']);
});

test('admin can edit a user', function () {
    $target = User::factory()->create(['name' => 'Original Name']);
    $this->actingAs(adminUser());

    \Livewire\Livewire::test('pages::users.edit', ['user' => $target])
        ->set('name', 'Updated Name')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('users.index'));

    expect($target->fresh()->name)->toBe('Updated Name');
});

test('edit user does not require password', function () {
    $target = User::factory()->create();
    $oldHash = $target->password;
    $this->actingAs(adminUser());

    \Livewire\Livewire::test('pages::users.edit', ['user' => $target])
        ->set('name', $target->name)
        ->set('email', $target->email)
        ->set('password', '')
        ->call('save')
        ->assertHasNoErrors();

    expect($target->fresh()->password)->toBe($oldHash);
});

test('admin cannot delete their own account', function () {
    $admin = adminUser();
    $this->actingAs($admin);

    \Livewire\Livewire::test('pages::users.index')
        ->call('deleteUser', $admin->id);

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('admin can delete another user', function () {
    $target = User::factory()->create();
    $this->actingAs(adminUser());

    \Livewire\Livewire::test('pages::users.index')
        ->call('deleteUser', $target->id);

    $this->assertDatabaseMissing('users', ['id' => $target->id]);
});
