<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('print_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // إعدادات الشبكة (Grid)
            $table->integer('cards_per_page')->default(50); // عدد البطاقات في الصفحة
            $table->integer('columns')->default(5); // عدد الأعمدة
            $table->integer('rows')->default(10); // عدد الصفوف
            
            // القالب الأمامي
            $table->string('front_template')->default('blank'); // اسم القالب
            $table->string('front_background_image')->nullable(); // صورة مخصصة
            
            // القالب الخلفي (اختياري)
            $table->string('back_template')->nullable();
            $table->string('back_background_image')->nullable();
            $table->boolean('has_back')->default(false); // وجه خلفي
            $table->boolean('flip_long_edge')->default(false); // قلب حافة طويلة
            
            // إحداثيات Username
            $table->integer('username_x')->default(50);
            $table->integer('username_y')->default(50);
            $table->integer('username_font_size')->default(11);
            $table->string('username_font_color')->default('#000000');
            $table->string('username_font_family')->default('Arial');
            
            // إحداثيات Password
            $table->integer('password_x')->default(50);
            $table->integer('password_y')->default(100);
            $table->integer('password_font_size')->default(11);
            $table->string('password_font_color')->default('#000000');
            $table->string('password_font_family')->default('Arial');
            
            // إعدادات QR Code
            $table->boolean('enable_qr')->default(false);
            $table->integer('qr_size')->default(30); // بالملم
            $table->string('qr_ip')->nullable(); // عنوان IP للـ QR
            $table->integer('qr_x')->default(150);
            $table->integer('qr_y')->default(50);
            $table->boolean('qr_on_back')->default(false); // QR على الظهر
            
            // إعدادات الأرقام العشوائية
            $table->integer('random_length')->default(5);
            $table->integer('min_username_length')->default(5);
            
            // خيارات إضافية
            $table->boolean('remove_line_code')->default(false); // حذف Line Code من Username
            
            $table->timestamps();
            
            $table->unique('user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('print_settings');
    }
};
