<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إضافة بيانات وهمية للجدول categories
        DB::table('categories')->delete();
        DB::table('categories')->insert([
            [
                'name' => 'إلكترونيات',
                'image' => 'uploads/media_67a3bc4dd6285.jpg',
                'slug' => 'electronics',
                'icon' => 'fa-tv',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ملابس',
                'image' => 'uploads/media_67a37b2b4cd4d.png',
                'slug' => 'clothing',
                'icon' => 'fa-tshirt',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'أحذية',
                'image' => 'uploads/media_67a37aaa86d92.jpg',
                'slug' => 'shoes',
                'icon' => 'fa-shoe-prints',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'أدوات منزلية',
                'image' => 'uploads/media_67a3bae8d7d7b.jpg',
                'slug' => 'home-appliances',
                'icon' => 'fa-blender',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'كتب',
                'image' => 'uploads/media_67a3bf08244dd.jpg',
                'slug' => 'books',
                'icon' => 'fa-book',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
       
    }
}


