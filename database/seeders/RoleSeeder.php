<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::updateOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Admin',
                'description' => 'Akses penuh ke seluruh fitur sistem.',
            ]
        );

        $superAdmin->permissions()->sync(Permission::query()->pluck('id'));

        $staff = Role::updateOrCreate(
            ['slug' => 'staff'],
            [
                'name' => 'Staff',
                'description' => 'Akses operasional inventori dasar.',
            ]
        );

        $staffKeys = [
            'dashboard.view',
            'products.view',
            'products.create',
            'products.update',
            'products.export',
            'categories.view',
            'stocks.view',
            'stocks.create',
            'stocks.export',
        ];

        $staff->permissions()->sync(
            Permission::query()->whereIn('key', $staffKeys)->pluck('id')
        );
    }
}
