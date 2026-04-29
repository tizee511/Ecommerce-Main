<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductVariantItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات افتراضية للمتغيرات
        DB::table('product_variant_items')->delete();
        DB::table('product_variant_items')->insert([
            
            [
                'product_variant_id' => 1, // افترض أن الـ id للمتغير "اللون" هو 1
                'name' => 'أسود',
                'price' => 0.0,
                'is_default' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_variant_id' => 1,
                'name' => 'أبيض',
                'price' => 0.0,
                'is_default' => false,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_variant_id' => 2, // افترض أن الـ id للمتغير "المعالج" هو 2
                'name' => 'Intel i5',
                'price' => 50.0,
                'is_default' => false,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_variant_id' => 2,
                'name' => 'Intel i7',
                'price' => 100.0,
                'is_default' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_variant_id' => 3, // افترض أن الـ id للمتغير "المقاس" هو 3
                'name' => '40',
                'price' => 0.0,
                'is_default' => true,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_variant_id' => 3,
                'name' => '42',
                'price' => 0.0,
                'is_default' => false,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_variant_id' => 3,
                'name' => '44',
                'price' => 0.0,
                'is_default' => false,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}




