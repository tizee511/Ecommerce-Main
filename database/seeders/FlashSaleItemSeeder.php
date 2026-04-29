<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlashSaleItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('flash_sale_items')->delete();
        DB::table('flash_sale_items')->insert([
            [
                'flash_sale_id' => 1, // افترض أن الـ id للعرض السريع الأول هو 1
                'product_id' => 1, // افترض أن الـ id للمنتج "هاتف سامسونج جالاكسي" هو 1
                'show_at_home' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'flash_sale_id' => 1,
                'product_id' => 2, // افترض أن الـ id للمنتج "كمبيوتر ديل لابتوب" هو 2
                'show_at_home' => false,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'flash_sale_id' => 2, // افترض أن الـ id للعرض السريع الثاني هو 2
                'product_id' => 3, // افترض أن الـ id للمنتج "حذاء نايك رياضي" هو 3
                'show_at_home' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}



