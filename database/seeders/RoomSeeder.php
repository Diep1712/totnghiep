<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('rooms')->insert([
            [
                'area' => 18.5,
                'price' => 1800000,
                'name' => 'Phòng 101',
                'capacity' => 2,
                'description' => 'Phòng có cửa sổ thoáng, máy lạnh, nhà vệ sinh riêng.',
                'boarding_house_id' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'area' => 22.0,
                'price' => 2500000,
                'name' => 'Phòng 201',
                'capacity' => 3,
                'description' => 'Phòng rộng, có ban công, gần cầu thang.',
                'boarding_house_id' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'area' => 15.0,
                'price' => 1400000,
                'name' => 'Phòng A1',
                'capacity' => 1,
                'description' => 'Phòng nhỏ gọn, phù hợp sinh viên hoặc người đi làm.',
                'boarding_house_id' => 2,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
