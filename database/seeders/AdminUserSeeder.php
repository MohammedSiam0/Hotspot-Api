<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // تحقق إذا المستخدم موجود بالفعل
        $adminEmail = 'mohammedsiam159@gmail.com';
        if (!User::where('email', $adminEmail)->exists()) {

            User::create([
                'name' => 'Mohammed Siam',          // الاسم
                'email' => $adminEmail,             // الايميل
                'password' => Hash::make('12345678'), // الباسورد مشفر
                'role' => 'admin',                  // صلاحية الادمن
                'plan' => 'pro',                // خطة افتراضية
                'cards_limit' => 1000,              // حد البطاقات (غير محدود للادمن بس ممكن نعطي رقم كبير)
                'cards_used' => 0,                  // عدد البطاقات المستخدمة
                'is_active' => true,                // مفعل
            ]);

            $this->command->info('Admin user created: '.$adminEmail);
        } else {
            $this->command->info('Admin user already exists.');
        }
    }
}
