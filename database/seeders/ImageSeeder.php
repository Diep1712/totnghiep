<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ImageSeeder extends Seeder
{
    public function run(): void
    {
        $images = [];
        $now = Carbon::now();

        for ($postId = 1; $postId <= 9; $postId++) {
            for ($i = 1; $i <= 4; $i++) {
                $imageNumber = ($postId - 1) * 4 + $i;

                $images[] = [
                    'imageable_id'   => $postId,
                    'imageable_type' => 'App\Models\Post',
                    'image_url'      => 'storage/posts/' . $imageNumber, // không có đuôi .jpg
                    'status'         => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];
            }
        }

        DB::table('images')->insert($images);
    }
}
