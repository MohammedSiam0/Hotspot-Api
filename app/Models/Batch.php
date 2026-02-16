<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = [
        'user_id',
        'batch_name',
        'file_name',
        'cards_count',
        'file_path',
    ];

    protected $casts = [
        'cards_count' => 'integer',
    ];

    // العلاقات
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    // Helper Methods
    public function getUnusedCardsCount()
    {
        return $this->cards()->where('status', 'unused')->count();
    }

    public function getUsedCardsCount()
    {
        return $this->cards()->where('status', 'used')->count();
    }
}