<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('room_users')->insert([
            [
                'room_id' => 1,
                'user_id' => 1,
                'status' => 1, // Đang thuê
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'room_id' => 1,
                'user_id' => 2,
                'status' => 1, // Đang thuê chung phòng
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'room_id' => 2,
                'user_id' => 3,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
