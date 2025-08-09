<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CarsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('cars')->insert([
            [
                'name' => 'Toyota Camry',
                'bin_num' => 'BIN123456789',
                'mileage' => 35000,
                'damage' => 'No damage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Honda Accord',
                'bin_num' => 'BIN987654321',
                'mileage' => 50000,
                'damage' => 'Minor scratch on rear bumper',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ford Mustang',
                'bin_num' => 'BIN112233445',
                'mileage' => 15000,
                'damage' => 'Front left door dent',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
