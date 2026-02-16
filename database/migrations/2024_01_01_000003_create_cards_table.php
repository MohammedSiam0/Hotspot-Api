<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('batch_id')->nullable()->constrained()->onDelete('cascade');
            
            // البيانات الأصلية
            $table->string('original_username');
            $table->string('original_password');
            
            // البيانات العشوائية - مفهرسة للسرعة
            $table->string('random_username', 20)->unique();
$table->string('random_password', 20);

            
            // حالة البطاقة
            $table->enum('status', ['unused', 'used', 'expired'])->default('unused');
            $table->timestamp('used_at')->nullable();
            $table->string('used_by')->nullable(); // IP أو معلومات إضافية
            
            $table->timestamps();
            
            // Indexes للأداء
            $table->index(['user_id', 'status']);
            $table->index(['random_username', 'random_password']);
            $table->index('batch_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cards');
    }
};
