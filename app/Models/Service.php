<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'cards_limit',
        'price',
        'is_active',
    ];

    protected $casts = [
        'cards_limit' => 'integer',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

public function users()
{
    return $this->belongsToMany(User::class)
        ->withPivot(['starts_at', 'ends_at', 'is_active'])
        ->withTimestamps();
}


    public function activeUsers()
    {
        return $this->users()->wherePivot('status', 'active');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
