<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'Phạm Thanh Nhàn',
                'password' => Hash::make('password123'),
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john@example.com',
                'phone' => '0912345678',
                'gender' => 'male',
                'birthday' => '1990-05-01',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'Nghiêm Tiến Điệp',
                'password' => Hash::make('password456'),
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane@example.com',
                'phone' => '0987654321',
                'gender' => 'female',
                'birthday' => '1992-08-15',
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
