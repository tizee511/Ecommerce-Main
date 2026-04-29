<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductVariantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات افتراضية للمنتجات
        DB::table('product_variants')->delete();
        DB::table('product_variants')->insert([
            [
                'product_id' => 1, // افترض أن الـ id للمنتج "هاتف سامسونج جالاكسي" هو 1
                'name' => 'اللون',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 2, // افترض أن الـ id للمنتج "كمبيوتر ديل لابتوب" هو 2
                'name' => 'المعالج',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 3, // افترض أن الـ id للمنتج "حذاء نايك رياضي" هو 3
                'name' => 'المقاس',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}




