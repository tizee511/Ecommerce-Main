<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إضافة بيانات وهمية للجدول brands
        DB::table('brands')->delete();
        DB::table('brands')->insert([
            [
                'logo' => 'brand1_logo.jpg',
                'name' => 'سامسونج',
                'slug' => 'samsung',
                'is_featured' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'logo' => 'brand2_logo.jpg',
                'name' => 'آبل',
                'slug' => 'apple',
                'is_featured' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'logo' => 'brand3_logo.jpg',
                'name' => 'نايك',
                'slug' => 'nike',
                'is_featured' => false,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'logo' => 'brand4_logo.jpg',
                'name' => 'أديداس',
                'slug' => 'adidas',
                'is_featured' => false,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'logo' => 'brand5_logo.jpg',
                'name' => 'سوني',
                'slug' => 'sony',
                'is_featured' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}





