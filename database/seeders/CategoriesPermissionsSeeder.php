<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class CategoriesPermissionsSeeder extends Seeder
{
    public function run()
    {
        // مسح الكاش
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // صلاحيات categories
        $categoryActions = ['list', 'create', 'edit', 'delete'];

        // إنشاء صلاحيات categories
        foreach ($categoryActions as $action) {
            Permission::firstOrCreate([
                'name' => "categories-{$action}",
                'guard_name' => 'web'
            ]);
        }
    }
}