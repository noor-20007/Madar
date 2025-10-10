<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkItemCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('work_item_categories')->insert([
            ['name' => 'Activity'],
            ['name' => 'Materials'],
            ['name' => 'Machine and Tools'],
            ['name' => 'Menpower'],
            ['name' => 'Other'],
        ]);
    }
}
