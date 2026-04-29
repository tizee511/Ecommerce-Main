<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlashSaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('flash_sales')->delete();
        DB::table('flash_sales')->insert([
            [
                'id' => 1,
                'end_date' => '2025-12-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'end_date' => '2025-11-30',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'end_date' => '2025-10-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}






