<?php

use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\seed;

beforeEach(function () {
    seed(RolesAndPermissionsSeeder::class);
});

it('lets admins access packages management', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    actingAs($admin)->get('/packages')->assertOk();
});

it('renders the package create and edit pages for admins', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $package = Package::factory()->create();

    actingAs($admin)->get('/packages/create')->assertOk();
    actingAs($admin)->get('/packages/'.$package->id.'/edit')->assertOk();
});

it('blocks staff from packages management', function () {
    $staff = User::factory()->create();
    $staff->assignRole('staff');

    actingAs($staff)->get('/packages')->assertForbidden();
});

it('lets staff view bookings', function () {
    $staff = User::factory()->create();
    $staff->assignRole('staff');
    $booking = Booking::factory()->create();

    actingAs($staff)->get('/bookings')->assertOk();
    actingAs($staff)->get('/bookings/'.$booking->id)->assertOk();
});

it('blocks guests from the admin panel', function () {
    $booking = Booking::factory()->create();

    expect(test()->get('/packages')->isRedirect())->toBeTrue()
        ->and(test()->get('/bookings/'.$booking->id)->isRedirect())->toBeTrue();
});
