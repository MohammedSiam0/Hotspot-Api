<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم الخدمة
            $table->text('description')->nullable();
            $table->integer('cards_limit'); // حد البطاقات
            $table->decimal('price', 8, 2)->default(0); // السعر الشهري
            $table->boolean('is_active')->default(true);
            $table->boolean('is_default')->default(false);
$table->boolean('is_active')->default(true);
$table->integer('cards_limit')->default(0);

            $table->timestamps();
        });
        
        // خدمة افتراضية
        DB::table('services')->insert([
            [
                'name' => 'Free Plan',
                'description' => 'خطة مجانية للتجربة',
                'cards_limit' => 100,
                'price' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Basic Plan',
                'description' => 'خطة أساسية',
                'cards_limit' => 1000,
                'price' => 10,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pro Plan',
                'description' => 'خطة احترافية',
                'cards_limit' => 10000,
                'price' => 50,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
};
