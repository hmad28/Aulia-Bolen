<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori snack
        $snackCategory = DB::table('categories')->where('category_name', 'Snack')->first();

        $products = [
            [
                'product_img' => 'insertpichere.jpg',
                'product_name' => 'Produk 1',
                'product_price' => 25000,
                'category_id' => $snackCategory->id,
                'product_description' => 'Bolen isi coklat premium dengan kulit renyah.',
                'product_composition' => 'Tepung, mentega, coklat, telur, gula',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_img' => 'insertpichere.jpg',
                'product_name' => 'Produk 2',
                'product_price' => 28000,
                'category_id' => $snackCategory->id,
                'product_description' => 'Bolen isi keju dengan cita rasa gurih dan legit.',
                'product_composition' => 'Tepung, mentega, keju, telur, gula',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_img' => 'insertpichere.jpg',
                'product_name' => 'Produk 1',
                'product_price' => 25000,
                'category_id' => $snackCategory->id,
                'product_description' => 'Bolen isi coklat premium dengan kulit renyah.',
                'product_composition' => 'Tepung, mentega, coklat, telur, gula',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_img' => 'insertpichere.jpg',
                'product_name' => 'Produk 2',
                'product_price' => 28000,
                'category_id' => $snackCategory->id,
                'product_description' => 'Bolen isi keju dengan cita rasa gurih dan legit.',
                'product_composition' => 'Tepung, mentega, keju, telur, gula',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
