<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShippingRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات افتراضية لا انواع الشحن  
        DB::table('shipping_rules')->delete();
        DB::table('shipping_rules')->insert([
            [
                'name' => 'الشحن السريع',
                'type' => 'express',
                'min_cost' => 0.0,
                'cost' => 50.0,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'الشحن العادي',
                'type' => 'standard',
                'min_cost' => 0.0,
                'cost' => 20.0,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'الشحن المجاني',
                'type' => 'free',
                'min_cost' => 200.0,
                'cost' => 0.0,
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}



