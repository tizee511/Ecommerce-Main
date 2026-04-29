<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('footer_settings', function (Blueprint $table) {
            $table->id();
                        // معلومات أساسية
            $table->text('logo')->nullable(); // شعار التذييل
            $table->string('phone')->nullable(); // رقم الهاتف
            $table->string('email')->nullable(); // البريد الإلكتروني
            $table->text('address')->nullable(); // العنوان
            $table->string('copyright')->nullable(); // حقوق النشر

            // روابط وسائل التواصل الاجتماعي (يمكن تخزينها كـ JSON)
            $table->json('social_links')->nullable(); // روابط وسائل التواصل الاجتماعي

            // روابط الأقسام (يمكن تخزينها كـ JSON)
            $table->json('useful_links')->nullable(); // روابط مفيدة (Useful Links)

            // عناوين الأقسام
            $table->string('useful_links_title')->nullable(); // عنوان قسم الروابط المفيدة
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_settings');
    }
};
