<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('background_image');
            $table->integer('username_x')->default(50);
            $table->integer('username_y')->default(50);
            $table->integer('username_font_size')->default(20);
            $table->string('username_color')->default('#000000');
            $table->integer('password_x')->default(50);
            $table->integer('password_y')->default(100);
            $table->integer('password_font_size')->default(20);
            $table->string('password_color')->default('#000000');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('templates');
    }
};
