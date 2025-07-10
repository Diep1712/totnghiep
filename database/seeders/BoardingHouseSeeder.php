<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BoardingHouseSeeder extends Seeder
{
    public function run(): void
    {
        // Đảm bảo user_id = 1 và address_id = 1 đã tồn tại
        DB::table('boarding_houses')->insert([
            [
                'address_id' => 1,
                'description' => 'Nhà trọ sạch sẽ, đầy đủ tiện nghi',
                'electricity_price' => 3500,
                'water_price' => 10000,
                'other_price' => 200000,
                'name' => 'Nhà trọ Hoa Mai',
                'user_id' => 1,
                'max_rent' => 3000000,
                'min_rent' => 2000000,
                'max_area' => 25,
                'min_area' => 15,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'address_id' => 2,
                'description' => 'Nhà trọ khu sinh viên, gần trường đại học',
                'electricity_price' => 4000,
                'water_price' => 8000,
                'other_price' => 150000,
                'name' => 'Nhà trọ Đại Học Quốc Gia',
                'user_id' => 1,
                'max_rent' => 2500000,
                'min_rent' => 1500000,
                'max_area' => 20,
                'min_area' => 12,
                'status' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
