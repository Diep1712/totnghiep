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

        $totalImages = 100;
        $imagesPerPost = 4;
        $totalPosts = (int) ceil($totalImages / $imagesPerPost);

        $imageNumber = 1;

        for ($postId = 1; $postId <= $totalPosts; $postId++) {
            for ($i = 1; $i <= $imagesPerPost; $i++) {
                if ($imageNumber > $totalImages) {
                    break; // tránh vượt quá 100 ảnh
                }

                $images[] = [
                    'imageable_id'   => $postId,
                    'imageable_type' => 'App\Models\Post',
                    'image_url'      => 'storage/posts/' . $imageNumber . '.jpg',
                    'status'         => 1,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ];

                $imageNumber++;
            }
        }

        DB::table('images')->insert($images);
    }
}
