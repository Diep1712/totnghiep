<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    public function run()
    {
        $provinces = [
            ['name' => 'Hà Nội'],
            ['name' => 'TP. Hồ Chí Minh'],
            ['name' => 'Đà Nẵng'],
            ['name' => 'Cần Thơ'],
            ['name' => 'Hải Phòng'],
            ['name' => 'Bình Dương'],
            ['name' => 'Đồng Nai'],
            ['name' => 'Nghệ An'],
            ['name' => 'Thanh Hóa'],
            ['name' => 'Thừa Thiên Huế'],
        ];

        Province::insert($provinces);
    }
}
