<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WishlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        DB::table('wishlists')->insert([
            [
                'product_id' => 1, // افترض أن الـ id للمنتج "هاتف سامسونج جالاكسي" هو 1
                'user_id' => 1, // افترض أن الـ id للمستخدم هو 1
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 2, // افترض أن الـ id للمنتج "كمبيوتر ديل لابتوب" هو 2
                'user_id' => 2, // افترض أن الـ id للمستخدم هو 2
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_id' => 3, // افترض أن الـ id للمنتج "حذاء نايك رياضي" هو 3
                'user_id' => 3, // افترض أن الـ id للمستخدم هو 3
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}





// <?php

// namespace Database\Seeders;

// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;

// class WishlistSeeder extends Seeder
// {
//     public function run()
//     {
//         DB::table('wishlists')->insert([
//             [
//                 'product_id' => 1, // افترض أن الـ id للمنتج "هاتف سامسونج جالاكسي" هو 1
//                 'user_id' => 1, // افترض أن الـ id للمستخدم هو 1
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ],
//             [
//                 'product_id' => 2, // افترض أن الـ id للمنتج "كمبيوتر ديل لابتوب" هو 2
//                 'user_id' => 2, // افترض أن الـ id للمستخدم هو 2
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ],
//             [
//                 'product_id' => 3, // افترض أن الـ id للمنتج "حذاء نايك رياضي" هو 3
//                 'user_id' => 3, // افترض أن الـ id للمستخدم هو 3
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ],
//         ]);
//     }
// }
