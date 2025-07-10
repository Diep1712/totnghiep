<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('districts')->insert([
            // ===== Hà Nội (province_id = 1) =====
            ['province_id' => 1, 'name' => 'Ba Đình', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Hoàn Kiếm', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Tây Hồ', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Long Biên', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Cầu Giấy', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Đống Đa', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Hai Bà Trưng', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Hoàng Mai', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Thanh Xuân', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Sóc Sơn', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Đông Anh', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Gia Lâm', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Nam Từ Liêm', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Thanh Trì', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Bắc Từ Liêm', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Hà Đông', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Sơn Tây', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Ba Vì', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Phúc Thọ', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Đan Phượng', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Hoài Đức', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Quốc Oai', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Thạch Thất', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Chương Mỹ', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Thanh Oai', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Thường Tín', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Phú Xuyên', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Ứng Hòa', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 1, 'name' => 'Mỹ Đức', 'created_at' => now(), 'updated_at' => now()],

            // ===== TP. Hồ Chí Minh (province_id = 2) =====
            ['province_id' => 2, 'name' => 'Quận 1', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 3', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 4', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 5', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 6', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 7', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 8', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 10', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 11', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận 12', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận Bình Tân', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận Bình Thạnh', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận Gò Vấp', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận Phú Nhuận', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận Tân Bình', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Quận Tân Phú', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'TP. Thủ Đức', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Huyện Bình Chánh', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Huyện Cần Giờ', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Huyện Củ Chi', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Huyện Hóc Môn', 'created_at' => now(), 'updated_at' => now()],
            ['province_id' => 2, 'name' => 'Huyện Nhà Bè', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
