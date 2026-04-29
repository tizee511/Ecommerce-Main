<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaypalSettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // بيانات إعدادات PayPal التي تريد إضافتها
        $paypalSettings = [
            [
                'status' => true, // تفعيل الإعدادات
                'mode' => false, // الوضع التجريبي (false) أو الوضع الحقيقي (true)
                'country_name' => 'United States', // اسم البلد
                'currency_name' => 'US Dollar', // اسم العملة
                'currency_rate' => 1.0, // سعر العملة بالنسبة للدولار
                'client_id' => 'your_paypal_client_id_here', // معرف عميل PayPal
                'secret_key' => 'your_paypal_secret_key_here', // المفتاح السري لـ PayPal
                'created_at' => now(), // تاريخ الإنشاء
                'updated_at' => now(), // تاريخ التحديث
            ],
            // يمكنك إضافة المزيد من السجلات هنا
        ];

        // إدخال البيانات في الجدول paypal_settings
        DB::table('paypal_settings')->insert($paypalSettings);
    }
}
