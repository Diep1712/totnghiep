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

        $posts = [
            [
                'boarding_house_id' => 9,
                'title'             => 'Phòng trọ giá rẻ gần đại học Bách Khoa',
                'image_url'         => 'storage/posts/1',
                'address'           => '15 Tạ Quang Bửu, Hai Bà Trưng, Hà Nội',
                'electricity_price' => 3500,
                'water_price'       => 10000,
                'other_price'       => 200000,
                'name'              => 'Nhà trọ số 1',
                'user_id'           => 1,
                'max_rent'          => 3500000,
                'min_rent'          => 2000000,
                'max_area'          => 25,
                'min_area'          => 18,
                'type'              => 1,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'boarding_house_id' => 10,
                'title'             => 'Phòng full nội thất quận Long Biên',
                'image_url'         => 'storage/posts/5',
                'address'           => '125 Nguyễn Văn Cừ, Long Biên, Hà Nội',
                'electricity_price' => 4000,
                'water_price'       => 12000,
                'other_price'       => 250000,
                'name'              => 'Nhà trọ số 2',
                'user_id'           => 1,
                'max_rent'          => 4000000,
                'min_rent'          => 2200000,
                'max_area'          => 30,
                'min_area'          => 15,
                'type'              => 2,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'boarding_house_id' => 10,
                'title'             => 'Phòng đẹp, có ban công, view hồ Tây',
                'image_url'         => 'storage/posts/9',
                'address'           => 'Ngõ 123 Lạc Long Quân, Tây Hồ, Hà Nội',
                'electricity_price' => 4000,
                'water_price'       => 12000,
                'other_price'       => 150000,
                'name'              => 'Nhà trọ số 3',
                'user_id'           => 2,
                'max_rent'          => 5000000,
                'min_rent'          => 3000000,
                'max_area'          => 28,
                'min_area'          => 20,
                'type'              => 1,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'boarding_house_id' => 10,
                'title'             => 'Phòng giá sinh viên gần trường Mỏ Địa Chất',
                'image_url'         => 'storage/posts/13',
                'address'           => 'Số 9 Trần Phú, Cầu Giấy, Hà Nội',
                'electricity_price' => 3500,
                'water_price'       => 10000,
                'other_price'       => 100000,
                'name'              => 'Nhà trọ số 4',
                'user_id'           => 2,
                'max_rent'          => 2800000,
                'min_rent'          => 1700000,
                'max_area'          => 22,
                'min_area'          => 16,
                'type'              => 2,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]
        ];

        DB::table('posts')->insert($posts);
    }
}
