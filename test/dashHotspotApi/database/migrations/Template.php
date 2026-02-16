<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'background_image',
        'username_x',
        'username_y',
        'username_font_size',
        'username_color',
        'password_x',
        'password_y',
        'password_font_size',
        'password_color'
    ];
}
