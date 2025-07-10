<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WardSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('wards')->insert([
            // --- TP.HCM ---
            // Quận 1 (district_id=1)
            ['district_id' => 1, 'name' => 'Phường Bến Nghé',       'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 1, 'name' => 'Phường Bến Thành',     'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 1, 'name' => 'Phường Cầu Ông Lãnh',  'created_at' => now(), 'updated_at' => now()],

            // Quận 5 (district_id=2)
            ['district_id' => 2, 'name' => 'Phường 1',             'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 2, 'name' => 'Phường 2',             'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 2, 'name' => 'Phường 3',             'created_at' => now(), 'updated_at' => now()],

            // Thủ Đức (district_id=3)
            ['district_id' => 3, 'name' => 'Phường Linh Trung',    'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 3, 'name' => 'Phường Linh Tây',      'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 3, 'name' => 'Phường Linh Đông',     'created_at' => now(), 'updated_at' => now()],

            // Quận Bình Thạnh (district_id=11)
            ['district_id' => 11, 'name' => 'Phường 1',            'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 11, 'name' => 'Phường 2',            'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 11, 'name' => 'Phường 3',            'created_at' => now(), 'updated_at' => now()],

            // --- Hà Nội ---
            // Ba Đình (district_id=??? – tương ứng Hà Nội)
            ['district_id' => 4, 'name' => 'Phường Phúc Xá',      'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 4, 'name' => 'Phường Trúc Bạch',    'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 4, 'name' => 'Phường Vĩnh Phúc',    'created_at' => now(), 'updated_at' => now()],

            // Hoàn Kiếm (district_id=5)
            ['district_id' => 5, 'name' => 'Phường Hàng Bạc',     'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 5, 'name' => 'Phường Hàng Mã',      'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 5, 'name' => 'Phường Lý Thái Tổ',   'created_at' => now(), 'updated_at' => now()],

            // Đống Đa (district_id=6)
            ['district_id' => 6, 'name' => 'Phường Trung Phụng',  'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 6, 'name' => 'Phường Nam Đồng',     'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 6, 'name' => 'Phường Khâm Thiên',   'created_at' => now(), 'updated_at' => now()],

            // Cầu Giấy (district_id=7)
            ['district_id' => 7, 'name' => 'Phường Dịch Vọng',    'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 7, 'name' => 'Phường Mai Dịch',      'created_at' => now(), 'updated_at' => now()],
            ['district_id' => 7, 'name' => 'Phường Nghĩa Đô',      'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
