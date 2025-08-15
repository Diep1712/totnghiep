<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $posts = [];

        for ($i = 1; $i <= 25; $i++) {
            $posts[] = [
                'boarding_house_id' => ($i % 2 == 0) ? 9 : 10,
                'title'             => 'Bài viết số ' . $i,
                'image_url'         => (string)$i,
                'address'           => 'Số ' . rand(1, 100) . ' Đường ABC, Quận XYZ, Hà Nội',
                'electricity_price' => rand(3000, 5000),
                'water_price'       => rand(8000, 15000),
                'other_price'       => rand(100000, 300000),
                'name'              => 'Nhà trọ số ' . $i,
                'user_id'           => ($i % 2) + 1,
                'max_rent'          => rand(2500000, 5000000),
                'min_rent'          => rand(1500000, 2500000),
                'max_area'          => rand(20, 35),
                'min_area'          => rand(15, 25),
                'type'              => rand(1, 2), // 1: bán, 2: thuê
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ];
        }

        DB::table('posts')->insert($posts);
    }
}
