<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إضافة بيانات وهمية للجدول sub_categories
        DB::table('sub_categories')->delete();
        DB::table('sub_categories')->insert([
            [
                'category_id' => 1, // افترض أن الـ id لفئة "إلكترونيات" هو 1
                'name' => 'هواتف',
                'slug' => 'phones',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 1, // افترض أن الـ id لفئة "إلكترونيات" هو 1
                'name' => 'أجهزة كمبيوتر',
                'slug' => 'computers',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2, // افترض أن الـ id لفئة "ملابس" هو 2
                'name' => 'ملابس رجالية',
                'slug' => 'mens-clothing',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 2, // افترض أن الـ id لفئة "ملابس" هو 2
                'name' => 'ملابس نسائية',
                'slug' => 'womens-clothing',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_id' => 3, // افترض أن الـ id لفئة "أحذية" هو 3
                'name' => 'أحذية رياضية',
                'slug' => 'sports-shoes',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}





