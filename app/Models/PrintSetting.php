<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrintSetting extends Model
{
    protected $fillable = [
        'user_id',
        'cards_per_page',
        'columns',
        'rows',
        'front_template',
        'front_background_image',
        'back_template',
        'back_background_image',
        'has_back',
        'flip_long_edge',
        'username_x',
        'username_y',
        'username_font_size',
        'username_font_color',
        'username_font_family',
        'password_x',
        'password_y',
        'password_font_size',
        'password_font_color',
        'password_font_family',
        'enable_qr',
        'qr_size',
        'qr_ip',
        'qr_x',
        'qr_y',
        'qr_on_back',
        'random_length',
        'min_username_length',
        'remove_line_code',
    ];

    protected $casts = [
        'cards_per_page' => 'integer',
        'columns' => 'integer',
        'rows' => 'integer',
        'has_back' => 'boolean',
        'flip_long_edge' => 'boolean',
        'username_x' => 'integer',
        'username_y' => 'integer',
        'username_font_size' => 'integer',
        'password_x' => 'integer',
        'password_y' => 'integer',
        'password_font_size' => 'integer',
        'enable_qr' => 'boolean',
        'qr_size' => 'integer',
        'qr_x' => 'integer',
        'qr_y' => 'integer',
        'qr_on_back' => 'boolean',
        'random_length' => 'integer',
        'min_username_length' => 'integer',
        'remove_line_code' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getDefaultSettings()
    {
        return [
            'cards_per_page' => 50,
            'columns' => 5,
            'rows' => 10,
            'front_template' => 'blank',
            'username_x' => 50,
            'username_y' => 50,
            'username_font_size' => 11,
            'username_font_color' => '#000000',
            'username_font_family' => 'Arial',
            'password_x' => 50,
            'password_y' => 100,
            'password_font_size' => 11,
            'password_font_color' => '#000000',
            'password_font_family' => 'Arial',
            'enable_qr' => false,
            'qr_size' => 30,
            'qr_x' => 150,
            'qr_y' => 50,
            'qr_on_back' => false,
            'random_length' => 5,
            'min_username_length' => 5,
            'has_back' => false,
            'flip_long_edge' => false,
            'remove_line_code' => false,
        ];
    }

    // خيارات الشبكة المتاحة
    public static function getGridOptions()
    {
        return [
            '6x15' => ['cards' => 90, 'cols' => 6, 'rows' => 15],
            '6x13' => ['cards' => 78, 'cols' => 6, 'rows' => 13],
            '6x11' => ['cards' => 66, 'cols' => 6, 'rows' => 11],
            '6x10' => ['cards' => 60, 'cols' => 6, 'rows' => 10],
            '5x12' => ['cards' => 60, 'cols' => 5, 'rows' => 12],
            '5x11' => ['cards' => 55, 'cols' => 5, 'rows' => 11],
            '5x10' => ['cards' => 50, 'cols' => 5, 'rows' => 10, 'recommended' => true],
            '5x9' => ['cards' => 45, 'cols' => 5, 'rows' => 9],
            '4x11' => ['cards' => 44, 'cols' => 4, 'rows' => 11],
            '4x10' => ['cards' => 40, 'cols' => 4, 'rows' => 10],
            '4x9' => ['cards' => 36, 'cols' => 4, 'rows' => 9],
            '4x8' => ['cards' => 32, 'cols' => 4, 'rows' => 8],
            '3x11' => ['cards' => 33, 'cols' => 3, 'rows' => 11],
            '3x10' => ['cards' => 30, 'cols' => 3, 'rows' => 10],
            '3x9' => ['cards' => 27, 'cols' => 3, 'rows' => 9],
        ];
    }

    // القوالب المتاحة
    public static function getTemplates()
    {
        return [
            'blank' => 'خلفية بيضاء',
            'alnoor' => 'النور نت',
            'ghassan' => 'غسان نت',
            'ghassan2' => 'غسان نت 2',
            'alnoor2' => 'النور نت 2',
            'orange' => 'القالب البرتقالي',
            'hamada1' => 'حمادة نت 1',
            'hamada_orange' => 'حمادة نت برتقالي',
            'alnoor_vip' => 'النور vip',
            'alnoor_30d' => 'alnoor 30d',
            'hamada_2h' => 'hamada 2h',
            'alnoor_10h' => 'alnoor 10h',
            'alnoor_2h' => 'alnoor 2h',
            'ghassan_test' => 'غسان test',
        ];
    }
}