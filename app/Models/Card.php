<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'user_id',
        'batch_id',
        'original_username',
        'original_password',
        'random_username',
        'random_password',
        'status',
        'used_at',
        'used_by',
    ];

    protected $casts = [
        'used_at' => 'datetime',
    ];

    // العلاقات
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    // Scopes
    public function scopeUnused($query)
    {
        return $query->where('status', 'unused');
    }

    public function scopeUsed($query)
    {
        return $query->where('status', 'used');
    }

    public function scopeByRandomCredentials($query, $username, $password)
    {
        return $query->where('random_username', $username)
                     ->where('random_password', $password);
    }

    // Helper Methods
    public function markAsUsed($usedBy = null)
    {
        $this->update([
            'status' => 'used',
            'used_at' => now(),
            'used_by' => $usedBy,
        ]);
    }

    public function isUsed()
    {
        return $this->status === 'used';
    }

    public function getOriginalCredentials()
    {
        return [
            'username' => $this->original_username,
            'password' => $this->original_password,
        ];
    }
public static function generateRandomCredentials($length = 5): array
{
    do {
        $username = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, $length);
    } while (self::where('random_username', $username)->exists());

    $password = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, $length);

    return [
        'random_username' => $username,
        'random_password' => $password,
    ];
}

    }

