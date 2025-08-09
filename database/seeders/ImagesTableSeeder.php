<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImagesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('images')->insert([
            [
                'car_id' => 1,
                'image_path' => 'cars/camry1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'car_id' => 1,
                'image_path' => 'cars/camry2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'car_id' => 2,
                'image_path' => 'cars/accord1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // أضف المزيد حسب الحاجة
        ]);
    }
}
