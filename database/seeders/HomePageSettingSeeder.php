<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomePageSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات افتراضية للصفحة الرئيسية
        DB::table('home_page_settings')->delete();
        DB::table('home_page_settings')->insert([
            [
                'key' => 'banner_one',
                'value' => json_encode([
                    'status' => 1,
                    'banner_url' => 'https://example.com/banner1',
                    'banner_image' => 'banner1.jpg'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'popular_categories',
                'value' => json_encode([
                    'categories' => [1, 2, 3]
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'featured_products',
                'value' => json_encode([
                    'products' => [1, 2, 3, 4, 5, 6, 7]
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}


