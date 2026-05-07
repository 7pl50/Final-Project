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
        Schema::create('universities', function (Blueprint $table) {
            $table->id(); // ID خاص بالجامعة
            $table->string('name')->unique(); // اسم الجامعة
            $table->string('type'); // نوع الجامعة
            $table->string('location'); // الموقع
            $table->decimal('latitude', 10, 8); // خط العرض
            $table->decimal('longitude', 11, 8); // خط الطول
            $table->text('description'); // وصف الجامعة
            $table->string('whatsapp')->nullable(); // رقم الواتساب
            $table->string('facebook')->nullable(); // رابط الفيسبوك
            $table->string('instagram')->nullable(); // رابط الانستغرام
            $table->string('logo')->nullable(); // الشعار
            $table->string('website')->nullable(); // الموقع الإلكتروني
            $table->timestamps(); // الطوابع الزمنية (تاريخ الإنشاء والتحديث)

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
}; 