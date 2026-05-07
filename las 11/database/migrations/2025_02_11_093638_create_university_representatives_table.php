<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('university_representatives', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('is_active')->default(false);
            $table->boolean('is_rejected')->default(false); // مدموج

            // تم تعديل اسم الحقل مباشرة إلى document_path
            $table->string('document_path')->nullable();

            $table->timestamps();

            // ربط الممثل بجامعة (nullable)
            $table->foreignId('university_id')->nullable()->constrained()->onDelete('cascade');
            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('university_representatives');
    }
    
};