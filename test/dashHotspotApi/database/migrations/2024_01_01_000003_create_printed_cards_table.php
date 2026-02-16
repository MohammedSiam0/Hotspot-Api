<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('printed_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_id')->constrained()->onDelete('cascade');
            $table->string('generated_username')->unique();
            $table->string('generated_password');
            $table->string('random_suffix');
            $table->integer('digits_count');
            $table->boolean('is_used')->default(false);
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
            
            $table->index('generated_username');
        });
    }

    public function down()
    {
        Schema::dropIfExists('printed_cards');
    }
};
