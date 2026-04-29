<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
   
        User::factory()->create([
            'name' => 'م . نشوان  حاتم ',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);


        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            SubCategorySeeder::class,
            BrandSeeder::class,
            GeneralSettingsTableSeeder::class,
            PaypalSettingsTableSeeder::class,
            FooterSettingSeeder::class,
            AboutsTableSeeder::class,
            TermsAndConditionsTableSeeder::class,
            ProductSeeder::class,
            CouponSeeder::class,
            ProductVariantSeeder::class,
            ProductVariantItemSeeder::class,
            ShippingRuleSeeder::class,
            HomePageSettingSeeder::class,
            BlogCategorySeeder::class,
            WishlistSeeder::class,
            FlashSaleSeeder::class,
            FlashSaleItemSeeder::class,
            BlogSeeder::class,
        ]);
    }
}
