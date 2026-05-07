<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // إضافة بيانات الجامعات مع باقي الحقول
        University::create([
            'name' => 'جامعة حضرموت',
            'logo' => 'hadrmout-logo.png', // تأكد من أن هذا الشعار موجود في مجلد التخزين
            'location' => 'حضرموت',
            'latitude' => 15.5, // تأكد من إدخال إحداثيات دقيقة
            'longitude' => 49.3, // نفس الشيء بالنسبة للإحداثيات
            'website' => 'https://www.hmu.edu.ye', // مثال على الموقع الإلكتروني
            'description' => 'جامعة حضرموت هي جامعة حكومية تقع في حضرموت.',
            'faculties' => 'كلية العلوم، كلية الهندسة، كلية الطب',
            'specialties' => 'الهندسة، الطب، العلوم',
            'whatsapp' => '+967-123456789',
            'facebook' => 'https://www.facebook.com/HadramoutUniversity',
            'instagram' => 'https://www.instagram.com/hmu_official',
            'type' => 'حكومية', // إضافة نوع الجامعة
        ]);

        University::create([
            'name' => 'جامعة سيئون',
            'logo' => 'seyyoun-logo.png', // تأكد من أن هذا الشعار موجود في مجلد التخزين
            'location' => 'سيئون',
            'latitude' => 15.7, // تأكد من إدخال إحداثيات دقيقة
            'longitude' => 48.8,
            'website' => 'https://www.seyun.edu.ye',
            'description' => 'جامعة سيئون هي جامعة حكومية تقع في مدينة سيئون.',
            'faculties' => 'كلية الآداب، كلية القانون، كلية العلوم',
            'specialties' => 'القانون، الأدب، العلوم الاجتماعية',
            'whatsapp' => '+967-987654321',
            'facebook' => 'https://www.facebook.com/SeiyunUniversity',
            'instagram' => 'https://www.instagram.com/seyun_university',
            'type' => 'حكومية', // إضافة نوع الجامعة
        ]);
    }
}
