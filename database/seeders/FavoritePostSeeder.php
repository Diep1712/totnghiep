<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FavoritePostSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('favorite_posts')->insert([
            [
                'post_id' => 1,
                'user_id' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'post_id' => 1,
                'user_id' => 2,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'post_id' => 2,
                'user_id' => 1,
                'status' => 0, // đã bỏ thích
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
