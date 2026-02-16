<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\ApiKey;
use App\Models\Card;
use App\Models\Batch;
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'plan',
        'cards_limit', 'cards_used', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'cards_limit' => 'integer',
        'cards_used' => 'integer',
        'is_active' => 'boolean',
    ];
 
    // العلاقات
    public function batches() { return $this->hasMany(Batch::class); }
    public function cards() { return $this->hasMany(Card::class); }
    public function printSettings() { return $this->hasOne(PrintSetting::class); }
    public function apiKeys() { return $this->hasMany(ApiKey::class); }
  public function services()
{
    return $this->belongsToMany(Service::class)
        ->withPivot(['starts_at', 'ends_at', 'is_active'])
        ->withTimestamps();
}
  public function activeService()
{
    return $this->services()
        ->wherePivot('is_active', true)
        ->where(function ($q) {
            $q->whereNull('ends_at')
              ->orWhere('ends_at', '>=', now());
        })
        ->first();
}
public function getCardsLimit()
{
    $service = $this->activeService();
    return $service ? $service->cards_limit : 0;
}
    public function isAdmin() { return $this->role === 'admin'; }
    public function isUser() { return $this->role === 'user'; }

 public function canCreateCards($count)
{
    $limit = $this->getCardsLimit();
    $used = $this->cards()->count();

    return ($used + $count) <= $limit;
}

    public function getRemainingCards(): ?int
    {
        if ($this->isAdmin()) return null;
        return max(0, $this->cards_limit - $this->cards_used);
    }

    public function incrementCardsUsed(int $count = 1): void
    {
        if (!$this->isAdmin()) {
            $this->increment('cards_used', $count);
            if ($this->cards_used > $this->cards_limit) {
                $this->cards_used = $this->cards_limit;
                $this->save();
            }
        }
    }

    public function decrementCardsUsed(int $count = 1): void
    {
        if (!$this->isAdmin()) {
            $this->decrement('cards_used', $count);
            if ($this->cards_used < 0) {
                $this->cards_used = 0;
                $this->save();
            }
        }
        
    }

    public function hasActiveService() { return $this->activeServices()->exists(); }
    
}
