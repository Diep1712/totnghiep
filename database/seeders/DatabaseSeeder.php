<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
      $this->call([
        ProvinceSeeder::class,         // provinces: cha của districts
        DistrictSeeder::class,         // districts: FK -> provinces
        WardSeeder::class,             // wards: FK -> districts
        AddressSeeder::class,          // addresses: FK -> wards, districts, provinces

        UserSeeder::class,             // users: cha của nhiều bảng

        BoardingHouseSeeder::class,    // boarding_houses: FK -> addresses, users

        RoomSeeder::class,             // rooms: FK -> boarding_houses
        RoomUserSeeder::class,         // room_users: FK -> rooms, users

        PostSeeder::class,             // posts: FK -> boarding_houses, users
        FavoritePostSeeder::class,     // favorite_posts: FK -> posts, users

        ImageSeeder::class             // images: dùng polymorphic: post, user, room...
    ]);
    }
}
