<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    protected $fillable = [
        'user_id',
        'api_key',
        'name',
        'status',
        'requests_count',
        'last_used_at',
    ];

    protected $casts = [
        'requests_count' => 'integer',
        'last_used_at' => 'datetime',
    ];

    protected $hidden = [
        'api_key',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generate()
    {
        return Str::random(64);
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function recordUsage()
    {
        $this->increment('requests_count');
        $this->update(['last_used_at' => now()]);
    }

    public function revoke()
    {
        $this->update(['status' => 'revoked']);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}