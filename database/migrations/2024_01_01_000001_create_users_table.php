<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // Role: admin أو user
            $table->enum('role', ['admin', 'user'])->default('user');
            
            // خطة الاشتراك (للـ Users فقط)
            $table->enum('plan', ['free', 'basic', 'pro', 'enterprise'])->default('free');
            $table->integer('cards_limit')->default(100);
            $table->integer('cards_used')->default(0);
            
            // حالة الحساب
            $table->boolean('is_active')->default(true);
            
            $table->rememberToken();
            $table->timestamps();
        });
        
        // إنشاء Admin افتراضي
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@hotspot.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'plan' => 'enterprise',
            'cards_limit' => 999999,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};
