<?php

use App\Models\User;
use Database\Seeders\CmsSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\seed;

beforeEach(function () {
    seed([RolesAndPermissionsSeeder::class, CmsSeeder::class]);
});

it('renders every cms page for admins', function (string $path) {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    actingAs($admin)->get($path)->assertOk();
})->with(['/cms/site', '/cms/home', '/cms/about', '/cms/contact', '/cms/packages-page', '/cms/inclusions']);

it('blocks staff from cms pages', function () {
    $staff = User::factory()->create();
    $staff->assignRole('staff');

    actingAs($staff)->get('/cms/site')->assertForbidden();
    actingAs($staff)->get('/cms/home')->assertForbidden();
});
