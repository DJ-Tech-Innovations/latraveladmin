<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $managePackages = Permission::findOrCreate('manage packages');
        $manageContent = Permission::findOrCreate('manage content');
        $manageUsers = Permission::findOrCreate('manage users');
        $viewBookings = Permission::findOrCreate('view bookings');
        $updateBookings = Permission::findOrCreate('update bookings');

        Role::findOrCreate('admin')->syncPermissions([
            $managePackages,
            $manageContent,
            $manageUsers,
            $viewBookings,
            $updateBookings,
        ]);

        Role::findOrCreate('staff')->syncPermissions([
            $viewBookings,
            $updateBookings,
        ]);
    }
}
