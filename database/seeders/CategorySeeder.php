<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = [
            ['category_name' => 'Snack', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Minuman', 'created_at' => now(), 'updated_at' => now()],
            ['category_name' => 'Roti', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('category')->insert($category);
    }
}
