<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات افتراضية للكوبونات
        DB::table('coupons')->delete();
        DB::table('coupons')->insert([
            [
                'name' => 'خصم نهاية العام',
                'code' => 'ENDYEAR2025',
                'quantity' => 100,
                'max_use' => 10,
                'start_date' => '2025-12-01',
                'end_date' => '2025-12-31',
                'discount_type' => 'percent',
                'discount' => 20.0,
                'status' => true,
                'total_used' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'خصم رمضان',
                'code' => 'RAMADAN2025',
                'quantity' => 200,
                'max_use' => 5,
                'start_date' => '2025-04-01',
                'end_date' => '2025-04-30',
                'discount_type' => 'amount',
                'discount' => 50.0,
                'status' => true,
                'total_used' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'خصم الجمعة السوداء',
                'code' => 'BLACKFRIDAY2025',
                'quantity' => 150,
                'max_use' => 20,
                'start_date' => '2025-11-20',
                'end_date' => '2025-11-27',
                'discount_type' => 'percent',
                'discount' => 30.0,
                'status' => true,
                'total_used' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}



