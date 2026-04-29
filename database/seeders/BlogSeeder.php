<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'user_id' => 1,
                'category_id' => 1,
                'image' => 'blog_image_1.jpg',
                'title' => 'أفضل طرق تحسين محركات البحث 2025',
                'slug' => 'seo-tips-2025',
                'description' => 'تعرف على أفضل استراتيجيات تحسين محركات البحث لعام 2025 لزيادة زيارات موقعك.',
                'seo_title' => 'تحسين محركات البحث 2025',
                'seo_description' => 'أفضل النصائح لتحسين محركات البحث لعام 2025.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'category_id' => 2,
                'image' => 'blog_image_2.jpg',
                'title' => '10 أدوات لتحليل البيانات يجب أن تعرفها',
                'slug' => 'data-analysis-tools',
                'description' => 'اكتشف أفضل أدوات تحليل البيانات التي ستساعدك في اتخاذ قرارات مستنيرة.',
                'seo_title' => 'أدوات تحليل البيانات',
                'seo_description' => 'أفضل 10 أدوات لتحليل البيانات.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'category_id' => 3,
                'image' => 'blog_image_3.jpg',
                'title' => 'كيف تبدأ مشروعك التجاري بنجاح',
                'slug' => 'start-business-successfully',
                'description' => 'دليل شامل لبدء مشروعك التجاري بخطوات عملية ونصائح من الخبراء.',
                'seo_title' => 'بدء مشروع تجاري',
                'seo_description' => 'خطوات لبدء مشروعك التجاري بنجاح.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 4,
                'category_id' => 4,
                'image' => 'blog_image_4.jpg',
                'title' => 'أحدث صيحات الموضة الشتوية 2025',
                'slug' => 'winter-fashion-2025',
                'description' => 'تعرف على أحدث صيحات الموضة الشتوية لعام 2025 وكيفية تنسيقها.',
                'seo_title' => 'موضة شتاء 2025',
                'seo_description' => 'أحدث صيحات الموضة الشتوية.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 5,
                'category_id' => 5,
                'image' => 'blog_image_5.jpg',
                'title' => 'أفضل وجهات السفر في 2025',
                'slug' => 'travel-destinations-2025',
                'description' => 'استكشف أفضل الوجهات السياحية التي يجب زيارتها في عام 2025.',
                'seo_title' => 'وجهات السفر 2025',
                'seo_description' => 'أفضل الوجهات السياحية لعام 2025.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'category_id' => 1,
                'image' => 'blog_image_6.jpg',
                'title' => 'نصائح لتحسين صحتك البدنية',
                'slug' => 'health-tips',
                'description' => 'تعرف على النصائح الأساسية لتحسين صحتك البدنية والحفاظ على لياقتك.',
                'seo_title' => 'تحسين الصحة البدنية',
                'seo_description' => 'نصائح لتحسين صحتك ولياقتك.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'category_id' => 2,
                'image' => 'blog_image_7.jpg',
                'title' => 'دليل المبتدئين للاستثمار في الأسهم',
                'slug' => 'stock-investment-guide',
                'description' => 'تعلم كيفية بدء الاستثمار في سوق الأسهم بخطوات بسيطة.',
                'seo_title' => 'الاستثمار في الأسهم',
                'seo_description' => 'دليل المبتدئين للاستثمار.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'category_id' => 3,
                'image' => 'blog_image_8.jpg',
                'title' => 'كيفية إدارة وقتك بكفاءة',
                'slug' => 'time-management-tips',
                'description' => 'استراتيجيات فعالة لإدارة الوقت وزيادة الإنتاجية.',
                'seo_title' => 'إدارة الوقت',
                'seo_description' => 'نصائح لإدارة وقتك بكفاءة.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 4,
                'category_id' => 4,
                'image' => 'blog_image_9.jpg',
                'title' => 'أفضل تقنيات التصوير الفوتوغرافي',
                'slug' => 'photography-techniques',
                'description' => 'تعرف على أفضل تقنيات التصوير الفوتوغرافي لتحسين مهاراتك.',
                'seo_title' => 'تقنيات التصوير',
                'seo_description' => 'أفضل تقنيات التصوير الفوتوغرافي.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 5,
                'category_id' => 5,
                'image' => 'blog_image_10.jpg',
                'title' => 'فوائد القراءة يوميًا',
                'slug' => 'daily-reading-benefits',
                'description' => 'اكتشف فوائد القراءة اليومية لتحسين معرفتك ومهاراتك.',
                'seo_title' => 'فوائد القراءة',
                'seo_description' => 'لماذا يجب أن تقرأ يوميًا.',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('blogs')->insert($blogs);
    }
}



