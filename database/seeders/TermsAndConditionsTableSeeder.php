<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class TermsAndConditionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('terms_and_conditions')->delete();
        // بيانات افتراضية للشروط والأحكام
        DB::table('terms_and_conditions')->insert([
            'content' => '
                ## الشروط والأحكام

                ### 1. القبول
                باستخدامك لهذا الموقع، فإنك توافق على الالتزام بالشروط والأحكام المذكورة أدناه.

                ### 2. التغييرات
                نحتفظ بالحق في تعديل أو تحديث هذه الشروط في أي وقت. سيتم نشر التغييرات على هذه الصفحة.

                ### 3. استخدام الموقع
                يجب أن يكون استخدامك لهذا الموقع متوافقًا مع القوانين واللوائح المعمول بها.

                ### 4. حقوق الملكية الفكرية
                جميع المحتويات على هذا الموقع محمية بموجب حقوق الملكية الفكرية.

                ### 5. المسؤولية
                نحن غير مسؤولين عن أي ضرر قد ينتج عن استخدامك للموقع.

                ### 6. سياسة الخصوصية
                نلتزم بحماية خصوصيتك. يرجى مراجعة سياسة الخصوصية الخاصة بنا لمزيد من التفاصيل.

                ### 7. الاتصال بنا
                إذا كان لديك أي استفسارات بخصوص هذه الشروط، يرجى الاتصال بنا عبر [معلومات الاتصال].
            ',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}





