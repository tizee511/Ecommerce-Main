<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('users')->delete();
        DB::table('users')->insert([
            [
                'name' => 'أحمد علي',
                'email' => 'ahmed@example.com',
                'password' => Hash::make('12345678'),
                'image' => 'ahmed.jpg',
            ],
            [
                'name' => 'فاطمة حسين',
                'email' => 'fatima@example.com',
                'password' => Hash::make('12345678'),
                'image' => 'fatima.jpg',
            ],
            [
                'name' => 'محمد سالم',
                'email' => 'mohamed@example.com',
                'password' => Hash::make('12345678'),
                'image' => 'mohamed.jpg',
            ],
        ]);
    }
}



