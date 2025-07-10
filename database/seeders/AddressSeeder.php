<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('addresses')->insert([
            [
                'house_number' => '12',
                'street_name' => 'Phố Huế',
                'full_address' => '12 Phố Huế, Phường Ngô Thì Nhậm, Quận Hai Bà Trưng, Hà Nội',
                'wards_id' => 10,       // Đảm bảo tồn tại
                'district_id' => 1,     // Hai Bà Trưng
                'province_id' => 2,     // 2 = Hà Nội (ví dụ)
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'house_number' => '38B',
                'street_name' => 'Giảng Võ',
                'full_address' => '38B Giảng Võ, Phường Cát Linh, Quận Đống Đa, Hà Nội',
                'wards_id' => 11,
                'district_id' => 2,     // Đống Đa
                'province_id' => 2,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'house_number' => '90',
                'street_name' => 'Nguyễn Chí Thanh',
                'full_address' => '90 Nguyễn Chí Thanh, Phường Láng Thượng, Quận Đống Đa, Hà Nội',
                'wards_id' => 12,
                'district_id' => 2,
                'province_id' => 2,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
