<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 4; $i++) {
            Slider::create([
                'image' => null, // taruh default image di public/storage/default
                'text' => null,
                'button_text' => null,
                'button_link' => null,
            ]);
        }
    }
}
