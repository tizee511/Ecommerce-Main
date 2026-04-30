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
            'contact_email' => 'Eng.Nashwanqiad@gmail.com',
            'contact_phone' => '783492285',
            'contact_address' => 'اليمن - صنعاء - شارع الزبيري',
            'map' => 'https://www.google.com/maps/embed?pb=...', // رابط خريطة Google Maps
            'currency_name' => 'ريال يمني',
            'currency_icon' => 'ر.ي',
            'time_zone' => 'Asia/Sana\'a',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
