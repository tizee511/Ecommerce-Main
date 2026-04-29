<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralSettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات افتراضية للإعدادات العامة
        DB::table('general_settings')->insert([
            'site_name' => 'متجر لياقتي',
            'layout' => 'تصميم 1',
            'contact_email' => 'hamzanasr2003.com',
            'contact_phone' => '774204379',
            'contact_address' => 'الرياض، السعودية',
            'map' => 'https://www.google.com/maps/embed?pb=...', // رابط خريطة Google Maps
            'currency_name' => 'ريال سعودي',
            'currency_icon' => 'ر.س',
            'time_zone' => 'Asia/Riyadh',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
