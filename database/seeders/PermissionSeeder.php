<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('permissions', []) as $group) {
            foreach ($group['permissions'] as $permission) {
                Permission::updateOrCreate(
                    ['key' => $permission['key']],
                    [
                        'label' => $permission['label'],
                        'group' => $group['group'],
                    ]
                );
            }
        }
    }
}
