<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Testing\Fakes\Fake;
use Faker\Factory;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء مثيل Faker
        $faker =Factory::create();

        // حذف البيانات القديمة إذا وجدت
        DB::table('sliders')->truncate();

        // إضافة بيانات وهمية
        for ($i = 1; $i <= 5; $i++) {
            DB::table('sliders')->insert([
                'banner' => $faker->imageUrl(800, 400, 'business', true), // صورة عشوائية
                'type' => $faker->randomElement(['عرض خاص', 'تخفيضات', 'عرض محدود']),
                'title' => $faker->sentence(6), // عنوان عشوائي
                'starting_price' => $faker->numberBetween(100, 1000), // سعر عشوائي
                'btn_url' => $faker->url, // رابط عشوائي
                'serial' => $i, // تسلسل
                'status' => $faker->boolean, // حالة عشوائية (true/false)
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
